<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemoController
{
    public function show(Request $request)
    {
        $page = $request->route()->getName();
        $titles = [
            'home' => 'Home', 'pockets' => 'Pocket', 'pocket' => 'Detail Pocket',
            'transactions' => 'Riwayat Transaksi', 'transaction-form' => 'Tambah Transaksi',
            'categories' => 'Kategori', 'login' => 'Masuk', 'register' => 'Daftar',
        ];
        $authPage = in_array($page, ['login', 'register'], true);

        if ($authPage) {
            return view('layouts.app', compact('page', 'titles', 'authPage'));
        }

        $userId = $request->user()->id_user;
        $pockets = DB::table('pockets')
            ->join('v_pocket_balances', 'pockets.id_pocket', '=', 'v_pocket_balances.id_pocket')
            ->where('pockets.id_user', $userId)
            ->where('pockets.status', 'active')
            ->orderByDesc('pockets.is_main')
            ->select('pockets.*', 'v_pocket_balances.balance')
            ->get()
            ->map(fn ($pocket) => [
                'id' => $pocket->id_pocket,
                'name' => $pocket->name_pocket,
                'description' => $pocket->description,
                'color' => $pocket->color ?? 'mint',
                'icon' => match ($pocket->icon) {
                    'coffee' => '☕', 'star' => '✦', 'shield' => '✚', default => '◕',
                },
                'main' => (bool) $pocket->is_main,
                'balance' => $pocket->balance,
            ])->all();

        $transactions = DB::table('transactions as t')
            ->join('pockets as p', 'p.id_pocket', '=', 't.id_pocket')
            ->leftJoin('categories as c', 'c.id_category', '=', 't.id_category')
            ->where('t.id_user', $userId)
            ->whereNull('t.deleted_at')
            ->orderByDesc('t.transaction_date')
            ->select('t.*', 'p.name_pocket', 'c.name_category')
            ->get()
            ->map(fn ($transaction) => [
                'id' => $transaction->id_transaction,
                'name' => $transaction->description ?? $transaction->name_category ?? 'Saldo awal',
                'category' => $transaction->name_category ?? 'Saldo awal',
                'pocket' => $transaction->name_pocket,
                'pocket_id' => $transaction->id_pocket,
                'type' => $transaction->type,
                'amount' => $transaction->amount,
                'date' => $transaction->transaction_date,
                'icon' => $transaction->type === 'expense' ? '↗' : '↙',
            ])->all();

        $incomeCategories = DB::table('categories')->where('type', 'income')->pluck('name_category')->all();
        $expenseCategories = DB::table('categories')->where('type', 'expense')->pluck('name_category')->all();
        $selectedPocket = collect($pockets)->firstWhere('id', $request->route('id'));
        $mainPocket = collect($pockets)->firstWhere('main', true);
        $totalBalance = collect($pockets)->sum('balance');

        if ($page === 'pocket') {
            abort_if($selectedPocket === null, 404);
        }

        $month = now('Asia/Jakarta')->startOfMonth();
        $period = $month->format('Y-m');
        $currentTransactions = collect($transactions)->filter(fn ($item) => str_starts_with($item['date'], $period));
        $income = $currentTransactions->where('type', 'income')->sum('amount');
        $expense = $currentTransactions->where('type', 'expense')->sum('amount');
        $breakdown = $currentTransactions->where('type', 'expense')->groupBy('category')
            ->map(fn ($items) => $items->sum('amount'))->sortDesc();

        $chart = [];
        for ($offset = 5; $offset >= 0; $offset--) {
            $date = $month->copy()->subMonths($offset);
            $items = collect($transactions)->filter(fn ($item) => str_starts_with($item['date'], $date->format('Y-m')));
            $chart[] = [
                'label' => $date->locale('id')->translatedFormat('M'),
                'income' => $items->where('type', 'income')->sum('amount'),
                'expense' => $items->where('type', 'expense')->sum('amount'),
            ];
        }
        $chartMax = max(1, collect($chart)->max('income'), collect($chart)->max('expense'));

        return view('layouts.app', compact(
            'page', 'pockets', 'transactions', 'incomeCategories', 'expenseCategories',
            'titles', 'authPage', 'selectedPocket', 'mainPocket', 'totalBalance',
            'month', 'income', 'expense', 'breakdown', 'chart', 'chartMax'
        ));
    }
}