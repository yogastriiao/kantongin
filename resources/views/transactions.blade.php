<div class="page-heading">
    <div><span class="eyebrow">CATATAN KEUANGAN</span><h1>Riwayat Transaksi</h1><p>Cari dan telusuri pemasukan serta pengeluaranmu.</p></div>
    <a class="btn btn-primary" href="{{ route('transaction-form') }}">＋ Add Transaction</a>
</div>
<div class="card history-card">
    @if($errors->any())<div class="auth-error" role="alert">{{ $errors->first() }}</div>@endif
    <form class="filters" method="GET" action="{{ route('transactions') }}">
        <label class="search-field"><span>⌕</span><input name="q" type="search" placeholder="Cari deskripsi atau kategori..." aria-label="Cari transaksi" value="{{ $filters['q'] ?? '' }}"></label>
        <label><span class="sr-only">Tipe transaksi</span><select name="type">
            <option value="">Semua tipe</option>
            @foreach(['income' => 'Income', 'expense' => 'Expense', 'initial_balance' => 'Saldo awal'] as $key => $label)
                <option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select></label>
        <label><span class="sr-only">Pocket</span><select name="pocket"><option value="">Semua pocket</option>
            @foreach($pockets as $pocket)<option value="{{ $pocket->id_pocket }}" @selected(($filters['pocket'] ?? '') === $pocket->id_pocket)>{{ $pocket->name_pocket }}</option>@endforeach
        </select></label>
        <label><span class="sr-only">Kategori</span><select name="category"><option value="">Semua kategori</option>
            @foreach($categories as $category)<option value="{{ $category->id_category }}" @selected(($filters['category'] ?? '') === $category->id_category)>{{ $category->name_category }}</option>@endforeach
        </select></label>
        <label><span class="sr-only">Urutkan</span><select name="sort">
            @foreach(['newest' => 'Terbaru', 'oldest' => 'Terlama', 'highest' => 'Nominal terbesar', 'lowest' => 'Nominal terkecil'] as $key => $label)
                <option value="{{ $key }}" @selected(($filters['sort'] ?? 'newest') === $key)>{{ $label }}</option>
            @endforeach
        </select></label>
        <label><span class="sr-only">Dari tanggal</span><input type="date" name="from" aria-label="Dari tanggal" value="{{ $filters['from'] ?? '' }}"></label>
        <label><span class="sr-only">Sampai tanggal</span><input type="date" name="to" aria-label="Sampai tanggal" value="{{ $filters['to'] ?? '' }}"></label>
        <button class="btn btn-primary" type="submit">Filter</button><a class="btn btn-light" href="{{ route('transactions') }}">Reset</a>
    </form>
    <div class="history-head"><strong>Transaksi</strong><span>{{ $transactions->total() }} transaksi</span></div>
    @forelse($transactions as $transaction)
        <a class="transaction-row history-row" href="{{ route('transaction-detail', $transaction->id_transaction) }}">
            <span class="transaction-icon {{ $transaction->type }}-tile">{{ $transaction->type === 'expense' ? '↗' : '↙' }}</span>
            <span class="transaction-info"><strong>{{ $transaction->description ?? $transaction->name_category ?? 'Saldo awal' }}</strong><small>{{ $transaction->name_category ?? 'Saldo awal' }} · {{ $transaction->name_pocket }}</small></span>
            <span class="transaction-date">{{ date('d M Y', strtotime($transaction->transaction_date)) }}</span>
            <strong class="transaction-amount {{ $transaction->type }}-text">{{ $transaction->type === 'expense' ? '−' : '+' }}Rp{{ number_format($transaction->amount, 2, ',', '.') }}</strong>
            <span class="row-menu">›</span>
        </a>
    @empty
        <p class="empty-inline">Tidak ada transaksi yang cocok dengan filter.</p>
    @endforelse
    @if($transactions->hasPages())
        <div class="history-pagination">
            @if($transactions->previousPageUrl())<a class="btn btn-light" href="{{ $transactions->previousPageUrl() }}">← Sebelumnya</a>@endif
            <span>Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}</span>
            @if($transactions->nextPageUrl())<a class="btn btn-light" href="{{ $transactions->nextPageUrl() }}">Berikutnya →</a>@endif
        </div>
    @endif
</div>