<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titles[$page] }} | Kantongin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="{{ $authPage ? 'auth-body' : '' }}">
@if(!$authPage)
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('home') }}"><span class="brand-mark">◕</span><span>kantongin<span class="brand-dot">.</span></span></a>
            <div class="sidebar-label">MENU</div>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="nav-link {{ $page === 'home' ? 'active' : '' }}" href="{{ route('home') }}"><span class="nav-icon">⌂</span> Home</a>
                <a class="nav-link {{ in_array($page, ['pockets', 'pocket'], true) ? 'active' : '' }}" href="{{ route('pockets') }}"><span class="nav-icon">▦</span> Pocket</a>
            </nav>
            <div class="sidebar-spacer"></div>
            <div class="sidebar-help"><span class="help-icon">✦</span><strong>Mulai lebih teratur</strong><p>Lihat ke mana uangmu pergi, satu catatan setiap hari.</p><a href="{{ route('transaction-form') }}">Catat sekarang <span>↗</span></a></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="sidebar-logout" type="submit"><span>↗</span> Logout</button></form>
        </aside>
        <div class="main-area">
            <header class="topbar"><button class="menu-toggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">☰</button><span class="breadcrumb">Workspace <span>/</span> {{ $titles[$page] }}</span><div class="topbar-right"><span class="demo-pill">● Transaksi aktif</span><span class="avatar avatar-small" title="{{ auth()->user()->name }}">{{ mb_substr(auth()->user()->name, 0, 1) }}</span></div></header>
            <main class="content">
                @if(session('success'))<div class="info-note success-note" role="status">{{ session('success') }}</div>@endif
                @include($page)
            </main>
        </div>
    </div>
@else
    @include($page)
@endif
<div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
