<a class="back-link" href="{{ route('transactions') }}">← Kembali ke riwayat</a>
<div class="page-heading"><div><span class="eyebrow">CATATAN KEUANGAN</span><h1>Detail Transaksi</h1><p>{{ $transaction->description ?? $transaction->name_category ?? 'Saldo awal' }}</p></div></div>
<div class="card transaction-detail">
    @if($errors->any())<div class="auth-error" role="alert">{{ $errors->first() }}</div>@endif
    <h2 class="{{ $transaction->type }}-text">{{ $transaction->type === 'expense' ? '−' : '+' }}Rp{{ number_format($transaction->amount, 2, ',', '.') }}</h2>
    <dl>
        <dt>Tipe</dt><dd>{{ $transaction->type === 'initial_balance' ? 'Saldo awal' : ucfirst($transaction->type) }}</dd>
        <dt>Pocket</dt><dd>{{ $transaction->name_pocket }}</dd>
        <dt>Kategori</dt><dd>{{ $transaction->name_category ?? 'Saldo awal' }}</dd>
        <dt>Tanggal</dt><dd>{{ date('d M Y, H:i', strtotime($transaction->transaction_date)) }}</dd>
        <dt>Deskripsi</dt><dd>{{ $transaction->description ?? '—' }}</dd>
    </dl>
    <div class="form-actions">
        <a class="btn btn-primary" href="{{ route('transaction-edit', $transaction->id_transaction) }}">Edit transaksi</a>
        <form method="POST" action="{{ route('transaction-delete', $transaction->id_transaction) }}" data-confirm-delete>
            @csrf
            @method('DELETE')
            <button class="btn btn-light action-danger" type="submit">Hapus transaksi</button>
        </form>
    </div>
</div>