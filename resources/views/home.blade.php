<div class="page-heading">
    <div>
        <span class="eyebrow">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
        <h1>Selamat datang, {{ auth()->user()->name }} <span class="heading-spark">✳</span></h1>
        <p>Ini ringkasan keuanganmu. Tetap dekat dengan tujuanmu.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('transaction-form') }}">＋ Add Transaction</a>
</div>
<div class="period-row"><span>Ringkasan keuangan</span><span>{{ $month->locale('id')->translatedFormat('F Y') }}</span></div>
<section class="summary-grid">
    <article class="balance-card">
        <div class="balance-top"><span>Total Balance</span><span class="balance-symbol">◕</span></div>
        <strong>Rp{{ number_format($totalBalance, 2, ',', '.') }}</strong>
        <p>Saldo dari {{ count($pockets) }} pocket aktif</p><div class="balance-decoration"></div>
    </article>
    <article class="metric-card">
        <span class="metric-icon income-icon">↙</span><span>Total Income</span>
        <strong>Rp{{ number_format($income, 2, ',', '.') }}</strong><small>Bulan berjalan</small>
    </article>
    <article class="metric-card">
        <span class="metric-icon expense-icon">↗</span><span>Total Expense</span>
        <strong>Rp{{ number_format($expense, 2, ',', '.') }}</strong><small>Bulan berjalan</small>
    </article>
</section>
<div class="dashboard-grid">
    <section class="card cashflow-card">
        <div class="card-title-row">
            <div><span class="eyebrow">PERFORMA</span><h2>Cash Flow</h2></div>
            <span class="mini-badge">Net <strong>{{ $income >= $expense ? '+' : '−' }}Rp{{ number_format(abs($income - $expense), 2, ',', '.') }}</strong></span>
        </div>
        <div class="chart-legend"><span><i class="legend-income"></i> Income</span><span><i class="legend-expense"></i> Expense</span></div>
        <div class="bar-chart">
            <div class="chart-grid"><span>{{ number_format($chartMax, 2, ',', '.') }}</span><span>0</span></div>
            <div class="bar-groups">
                @foreach($chart as $item)
                    <div class="bar-group {{ $loop->last ? 'selected' : '' }}">
                        <div class="bar-pair">
                            <i class="bar income-bar" style="--height:{{ $item['income'] / $chartMax * 100 }}%" title="Income Rp{{ number_format($item['income'], 2, ',', '.') }}"></i>
                            <i class="bar expense-bar" style="--height:{{ $item['expense'] / $chartMax * 100 }}%" title="Expense Rp{{ number_format($item['expense'], 2, ',', '.') }}"></i>
                        </div>
                        <span>{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="card pocket-feature">
        <div class="card-title-row">
            <div><span class="eyebrow">POCKET UTAMA</span><h2>{{ $mainPocket['name'] ?? 'Belum ada pocket' }}</h2></div>
            <span class="icon-tile">{{ $mainPocket['icon'] ?? '◕' }}</span>
        </div>
        @if($mainPocket)
            <div class="pocket-feature-content"><span>Saldo tersedia</span><strong>Rp{{ number_format($mainPocket['balance'], 2, ',', '.') }}</strong><p>{{ $mainPocket['description'] }}</p></div>
            <a href="{{ route('pocket', $mainPocket['id']) }}" class="text-link">Lihat detail pocket ↗</a>
        @endif
        <div class="pocket-art"></div>
    </section>
    <section class="card breakdown-card">
        <div class="card-title-row"><div><span class="eyebrow">PENGELUARAN</span><h2>Per Kategori</h2></div></div>
        @if($expense > 0)
            @php
                $colors = ['#ffb57d', '#e7ca8a', '#80c9a6', '#b9b3e8', '#76b9d8', '#d895af', '#aebc86', '#91a3c7'];
                $segments = [];
                $start = 0;
                foreach ($breakdown->values() as $index => $amount) {
                    $end = $start + $amount / $expense * 100;
                    $segments[] = $colors[$index % count($colors)] . " {$start}% {$end}%";
                    $start = $end;
                }
            @endphp
            <div class="donut-layout">
                <div class="donut" style="background:conic-gradient({{ implode(',', $segments) }})"><div><small>Total Expense</small><strong>Rp{{ number_format($expense, 2, ',', '.') }}</strong></div></div>
                <ul class="breakdown-list">
                    @foreach($breakdown as $category => $amount)
                        <li><span><i class="dot" style="background:{{ $colors[$loop->index % count($colors)] }}"></i>{{ $category }}</span><strong>{{ round($amount / $expense * 100) }}%</strong></li>
                    @endforeach
                </ul>
            </div>
        @else
            <p class="empty-inline">Belum ada pengeluaran bulan ini.</p>
        @endif
    </section>
    <section class="card insight-card">
        <span class="insight-mark">✳</span><span class="eyebrow">INSIGHT BULAN INI</span>
        <h2>{{ $income == 0 && $expense == 0 ? 'Belum ada aktivitas' : ($income >= $expense ? 'Cash flow positif atau seimbang.' : 'Pengeluaran melebihi pemasukan.') }}</h2>
        <p>{{ $breakdown->isNotEmpty() ? $breakdown->keys()->first() . ' merupakan kategori pengeluaran terbesar.' : 'Catat transaksi untuk melihat insight keuangan.' }}</p>
    </section>
</div>
<section class="card recent-card">
    <div class="card-title-row"><div><span class="eyebrow">AKTIVITAS TERBARU</span><h2>Recent Transactions</h2></div><a class="text-link" href="{{ route('transactions') }}">Lihat semua ↗</a></div>
    @forelse(array_slice($transactions, 0, 4) as $transaction)
        <a class="transaction-row" href="{{ route('transaction-detail', $transaction['id']) }}">
            <span class="transaction-icon {{ $transaction['type'] }}-tile">{{ $transaction['icon'] }}</span>
            <span class="transaction-info"><strong>{{ $transaction['name'] }}</strong><small>{{ $transaction['category'] }} · {{ $transaction['pocket'] }}</small></span>
            <span class="transaction-date">{{ date('d M Y', strtotime($transaction['date'])) }}</span>
            <strong class="transaction-amount {{ $transaction['type'] }}-text">{{ $transaction['type'] === 'expense' ? '−' : '+' }}Rp{{ number_format($transaction['amount'], 2, ',', '.') }}</strong>
        </a>
    @empty
        <p class="empty-inline">Belum ada transaksi.</p>
    @endforelse
</section>
