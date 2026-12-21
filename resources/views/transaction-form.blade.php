@php
    $editing = $transaction !== null;
    $opening = $editing && $transaction->type === 'initial_balance';
    $type = old('type', $transaction->type ?? 'expense');
    $selectedPocket = old('pocket', $transaction->id_pocket ?? request('pocket', $pockets->first()->id_pocket ?? null));
    $selectedCategory = old('category', $transaction->id_category ?? null);
@endphp
<a class="back-link" href="{{ route('transactions') }}">← Kembali ke riwayat</a>
<div class="page-heading">
    <div><span class="eyebrow">CATAT TRANSAKSI</span><h1>{{ $editing ? 'Edit Transaction' : 'Add Transaction' }}</h1><p>Catat pemasukan dan pengeluaran dalam pocket yang tepat.</p></div>
</div>
<div class="form-layout">
    <form class="card transaction-form live-form" method="POST" action="{{ $editing ? route('transaction-update', $transaction->id_transaction) : route('transaction-store') }}">
        @csrf
        @if($editing) @method('PATCH') @endif
        @if($errors->any())
            <div class="auth-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
        @endif
        @if($opening)
            <input type="hidden" name="type" value="initial_balance">
            <div class="info-note">Saldo awal pocket</div>
        @else
            <div class="type-switch" role="group" aria-label="Tipe transaksi">
                <label><input type="radio" name="type" value="expense" @checked($type === 'expense')><span>↗ Expense</span></label>
                <label><input type="radio" name="type" value="income" @checked($type === 'income')><span>↙ Income</span></label>
            </div>
        @endif
        <div class="form-section">
            <label>Jumlah transaksi <span class="required">*</span>
                <div class="amount-input"><span>Rp</span><input name="amount" type="number" min="0.01" step="0.01" required placeholder="0" value="{{ old('amount', $transaction->amount ?? '') }}"></div>
            </label>
            <div class="form-grid">
                <label>Pocket <span class="required">*</span>
                    <select name="pocket" required>
                        @foreach($pockets as $pocket)
                            <option value="{{ $pocket->id_pocket }}" @selected($selectedPocket === $pocket->id_pocket)>{{ $pocket->name_pocket }}</option>
                        @endforeach
                    </select>
                </label>
                @unless($opening)
                    <label>Kategori <span class="required">*</span>
                        <select name="category" id="category-select" data-categories="{{ $categories->toJson() }}" required>
                            <option value="">Pilih kategori</option>
                            @foreach($categories->where('type', $type) as $category)
                                <option value="{{ $category->id_category }}" @selected($selectedCategory === $category->id_category)>{{ $category->name_category }}</option>
                            @endforeach
                        </select>
                    </label>
                @endunless
            </div>
            <div class="form-grid">
                <label>Tanggal dan waktu <span class="required">*</span>
                    <input name="date" type="datetime-local" step="1" required value="{{ old('date', isset($transaction) ? date('Y-m-d\TH:i:s', strtotime($transaction->transaction_date)) : now('Asia/Jakarta')->format('Y-m-d\TH:i:s')) }}">
                </label>
                <label>Deskripsi <span class="optional">Opsional</span>
                    <input name="description" type="text" maxlength="500" placeholder="Contoh: Makan siang" value="{{ old('description', $transaction->description ?? '') }}">
                </label>
            </div>
        </div>
        <div class="form-actions"><a class="btn btn-light" href="{{ route('transactions') }}">Batal</a><button class="btn btn-primary" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan transaksi' }}</button></div>
    </form>
    <aside class="form-side">
        <div class="card"><span class="side-star">✦</span><h2>Satu catatan, gambaran lebih jelas.</h2><p>Transaksi akan memperbarui saldo dan ringkasan keuangan.</p></div>
        <div class="info-note"><span>ⓘ</span><p>Saldo tidak boleh negatif, termasuk berdasarkan urutan tanggal transaksi.</p></div>
    </aside>
</div>
