<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionController
{
    public function index(Request $request)
    {
        $userId = $request->user()->id_user;
        $query = $this->historyQuery($userId);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'pocket' => ['nullable', 'uuid'],
            'category' => ['nullable', 'uuid'],
            'type' => ['nullable', 'in:income,expense,initial_balance'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'sort' => ['nullable', 'in:newest,oldest,highest,lowest'],
        ]);

        foreach (['pocket' => 'id_pocket', 'category' => 'id_category', 'type' => 'type'] as $filter => $column) {
            if (!empty($filters[$filter])) {
                $query->where('t.'.$column, $filters[$filter]);
            }
        }
        if (!empty($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('t.description', 'like', '%'.$filters['q'].'%')
                    ->orWhere('c.name_category', 'like', '%'.$filters['q'].'%');
            });
        }
        if (!empty($filters['from'])) {
            $query->where('t.transaction_date', '>=', $filters['from'].' 00:00:00');
        }
        if (!empty($filters['to'])) {
            $query->where('t.transaction_date', '<=', $filters['to'].' 23:59:59');
        }

        [$column, $direction] = match ($filters['sort'] ?? 'newest') {
            'oldest' => ['t.transaction_date', 'asc'],
            'highest' => ['t.amount', 'desc'],
            'lowest' => ['t.amount', 'asc'],
            default => ['t.transaction_date', 'desc'],
        };
        $transactions = $query->orderBy($column, $direction)->orderBy('t.id_transaction')->paginate(15)->withQueryString();
        $pockets = DB::table('pockets')->where('id_user', $userId)->orderBy('name_pocket')->get();
        $categories = DB::table('categories')->orderBy('type')->orderBy('name_category')->get();

        return $this->page('transactions', 'Riwayat Transaksi', compact('transactions', 'pockets', 'categories', 'filters'));
    }

    public function create(Request $request)
    {
        return $this->form($request, null);
    }

    public function show(Request $request, string $id)
    {
        $transaction = $this->historyQuery($request->user()->id_user)->where('t.id_transaction', $id)->first();
        abort_if(!$transaction, 404);

        return $this->page('transaction-detail', 'Detail Transaksi', compact('transaction'));
    }

    public function edit(Request $request, string $id)
    {
        $transaction = $this->owned($request->user()->id_user, $id);

        return $this->form($request, $transaction);
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id_user;
        $data = $this->validateInput($request);
        $id = (string) Str::uuid();

        DB::transaction(function () use ($userId, $data, $id) {
            $this->lockUser($userId);
            $this->lockPocket($userId, $data['id_pocket']);
            $this->checkCategory($data);
            DB::table('transactions')->insert($data + ['id_transaction' => $id, 'id_user' => $userId]);
            $this->checkBalance($userId, $data['id_pocket']);
        }, 3);

        return redirect()->route('transaction-detail', $id)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function update(Request $request, string $id)
    {
        $userId = $request->user()->id_user;
        DB::transaction(function () use ($request, $userId, $id) {
            $this->lockUser($userId);
            $transaction = $this->owned($userId, $id);
            $opening = $transaction->type === 'initial_balance';
            $data = $this->validateInput($request, $opening);
            if ($opening && $data['id_pocket'] !== $transaction->id_pocket) {
                throw ValidationException::withMessages(['pocket' => 'Saldo awal tidak dapat dipindahkan ke pocket lain.']);
            }
            $pocketIds = array_unique([$transaction->id_pocket, $data['id_pocket']]);
            sort($pocketIds);
            foreach ($pocketIds as $pocketId) {
                $this->lockPocket($userId, $pocketId, $pocketId !== $transaction->id_pocket);
            }
            $this->checkCategory($data);
            DB::table('transactions')->where('id_user', $userId)->where('id_transaction', $id)->update($data);
            foreach ($pocketIds as $pocketId) {
                $this->checkBalance($userId, $pocketId);
            }
        }, 3);

        return redirect()->route('transaction-detail', $id)->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        $userId = $request->user()->id_user;
        DB::transaction(function () use ($userId, $id) {
            $this->lockUser($userId);
            $transaction = $this->owned($userId, $id);
            $this->lockPocket($userId, $transaction->id_pocket, false);
            DB::table('transactions')->where('id_user', $userId)->where('id_transaction', $id)
                ->update(['deleted_at' => now()]);
            $this->checkBalance($userId, $transaction->id_pocket);
        }, 3);

        return redirect()->route('transactions')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function form(Request $request, $transaction)
    {
        $pockets = DB::table('pockets')->where('id_user', $request->user()->id_user)
            ->where(function ($query) use ($transaction) {
                $query->where('status', 'active');
                if ($transaction) {
                    $query->orWhere('id_pocket', $transaction->id_pocket);
                }
            })->orderByDesc('is_main')->get();
        $categories = DB::table('categories')->orderBy('name_category')->get();

        return $this->page('transaction-form', $transaction ? 'Edit Transaksi' : 'Tambah Transaksi', compact('transaction', 'pockets', 'categories'));
    }

    private function page(string $page, string $title, array $data)
    {
        return view('layouts.app', $data + ['page' => $page, 'titles' => [$page => $title], 'authPage' => false]);
    }

    private function historyQuery(string $userId)
    {
        return DB::table('transactions as t')
            ->join('pockets as p', 'p.id_pocket', '=', 't.id_pocket')
            ->leftJoin('categories as c', 'c.id_category', '=', 't.id_category')
            ->where('t.id_user', $userId)->whereNull('t.deleted_at')
            ->select('t.*', 'p.name_pocket', 'c.name_category');
    }

    private function owned(string $userId, string $id)
    {
        $transaction = DB::table('transactions')->where('id_user', $userId)
            ->where('id_transaction', $id)->whereNull('deleted_at')->first();
        abort_if(!$transaction, 404);

        return $transaction;
    }

    private function validateInput(Request $request, bool $opening = false): array
    {
        $data = $request->validate([
            'type' => ['required', $opening ? 'in:initial_balance' : 'in:income,expense'],
            'amount' => ['required', 'regex:/^\d{1,16}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
            'pocket' => ['required', 'uuid'],
            'category' => [$opening ? 'nullable' : 'required', 'uuid'],
            'date' => ['required', 'date_format:Y-m-d\TH:i,Y-m-d\TH:i:s'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        return [
            'type' => $data['type'], 'amount' => $data['amount'], 'id_pocket' => $data['pocket'],
            'id_category' => $opening ? null : $data['category'],
            'transaction_date' => str_replace('T', ' ', $data['date']).(strlen($data['date']) === 16 ? ':00' : ''),
            'description' => $data['description'] ?? null,
        ];
    }

    private function lockUser(string $userId): void
    {
        DB::table('users')->where('id_user', $userId)->lockForUpdate()->first();
    }

    private function lockPocket(string $userId, string $pocketId, bool $active = true): void
    {
        $pocket = DB::table('pockets')->where('id_user', $userId)->where('id_pocket', $pocketId)->lockForUpdate()->first();
        if (!$pocket || ($active && $pocket->status !== 'active')) {
            throw ValidationException::withMessages(['pocket' => 'Pocket tidak tersedia.']);
        }
    }

    private function checkCategory(array $data): void
    {
        if ($data['type'] !== 'initial_balance' && !DB::table('categories')->where('id_category', $data['id_category'])->where('type', $data['type'])->exists()) {
            throw ValidationException::withMessages(['category' => 'Kategori harus sesuai dengan tipe transaksi.']);
        }
    }

    private function checkBalance(string $userId, string $pocketId): void
    {
        // MySQL menghitung DECIMAL secara tepat dan memeriksa saldo pada setiap urutan transaksi.
        $result = DB::selectOne(
            "SELECT MIN(running_balance) AS minimum_balance FROM (
                SELECT SUM(CASE WHEN type = 'expense' THEN -amount ELSE amount END) OVER (
                    ORDER BY transaction_date, CASE WHEN type = 'initial_balance' THEN 0 ELSE 1 END, created_at, id_transaction
                    ROWS UNBOUNDED PRECEDING
                ) AS running_balance
                FROM transactions WHERE id_user = ? AND id_pocket = ? AND deleted_at IS NULL
            ) AS ledger",
            [$userId, $pocketId]
        );
        if ($result->minimum_balance < 0) {
            throw ValidationException::withMessages(['amount' => 'Saldo pocket tidak cukup pada urutan tanggal transaksi.']);
        }
    }
}
