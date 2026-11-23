<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#103b32">
  <meta name="description" content="Kantongin membantu kamu mencatat pemasukan, pengeluaran, dan membagi uang ke dalam kantong sesuai tujuan.">
  <title>Kantongin — Bikin uangmu lebih terarah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
  <header class="site-header">
    <nav class="container nav-wrap" aria-label="Navigasi utama">
      <a class="brand" href="#beranda" aria-label="Kantongin, kembali ke beranda"><span class="brand-icon" aria-hidden="true">K</span><span>kantongin<span class="brand-dot">.</span></span></a>
      <button class="menu-button" type="button" aria-label="Buka menu" aria-controls="main-menu" aria-expanded="false"><span></span><span></span><span></span></button>
      <div class="nav-menu" id="main-menu"><a href="#fitur">Fitur</a><a href="#cara-kerja">Cara kerja</a><a href="#tentang">Tentang</a></div>
      <a class="nav-cta" href="#cara-kerja">Kenali Kantongin <span aria-hidden="true">↗</span></a>
    </nav>
  </header>

  <main id="beranda">
    <section class="hero-section">
      <div class="hero-glow" aria-hidden="true"></div>
      <div class="container hero-grid">
        <div class="hero-copy">
          <span class="eyebrow"><span class="eyebrow-dot"></span> UANG LEBIH TERTATA, HIDUP LEBIH TENANG</span>
          <h1>Uang masuk, uang keluar, <em>semuanya</em> jelas.</h1>
          <p>Catat arus kas harian dan pisahkan uang sesuai tujuan dalam satu tempat. Biar kamu tahu persis setiap rupiah pergi ke mana.</p>
          <div class="hero-actions"><a class="button button-lime" href="#fitur">Jelajahi fitur <span aria-hidden="true">↗</span></a><a class="button button-ghost" href="#cara-kerja">Lihat cara kerja <span aria-hidden="true">→</span></a></div>
          <div class="hero-assurance"><span class="assurance-check" aria-hidden="true">✓</span> Pencatatan manual yang simpel <span class="assurance-separator">·</span> Khusus keuangan pribadi</div>
        </div>
        <div class="hero-visual" aria-label="Ilustrasi dashboard Kantongin dengan data contoh">
          <div class="visual-orbit" aria-hidden="true"></div>
          <div class="mockup-window">
            <div class="mockup-top"><div class="mockup-brand"><span class="mockup-brand-icon">K</span> kantongin<span class="brand-dot">.</span></div><span class="mockup-dots" aria-hidden="true">•••</span></div>
            <div class="mockup-body">
              <div class="mockup-greeting">Halo, selamat datang 👋<strong>Ringkasan keuanganmu</strong></div>
              <div class="balance-card"><span>Total saldo</span><strong>Rp 8.450.000</strong><small>↗ Semua kantongmu, satu ringkasan</small></div>
              <div class="mockup-section-title">Kantong kamu <span>Lihat semua →</span></div>
              <div class="mockup-pockets">
                <div class="mockup-pocket"><span class="pocket-emoji pocket-green">☀</span><small>Kebutuhan Harian</small><strong>Rp 2.150.000</strong><div class="mockup-progress"><i style="width:62%"></i></div></div>
                <div class="mockup-pocket"><span class="pocket-emoji pocket-yellow">✦</span><small>Dana Darurat</small><strong>Rp 6.300.000</strong><div class="mockup-progress"><i style="width:78%"></i></div></div>
              </div>
              <div class="mockup-section-title transaction-title">Transaksi terbaru <span>Lihat riwayat →</span></div>
              <div class="mockup-transaction"><span class="tx-icon">↓</span><span><strong>Belanja kebutuhan</strong><small>Kebutuhan Harian</small></span><b>− Rp 85.000</b></div>
            </div>
          </div>
          <div class="floating-card floating-income"><span class="float-icon">↗</span><span><small>Pemasukan tercatat</small><strong>+ Rp 2.500.000</strong></span></div>
          <div class="floating-card floating-note"><span>✦</span> Tiap rupiah punya tujuan</div>
          <div class="visual-caption">Ilustrasi tampilan dengan data contoh</div>
        </div>
      </div>
    </section>

    <section class="intro-strip" aria-label="Manfaat singkat"><div class="container intro-grid"><div><span>01</span> Catat lebih cepat</div><div><span>02</span> Pisahkan sesuai tujuan</div><div><span>03</span> Lihat saldo lebih jelas</div></div></section>

    <section class="features-section section-space" id="fitur"><div class="container">
      <div class="section-heading text-center"><span class="section-kicker">FITUR UTAMA</span><h2>Keuangan rapi, tanpa bikin <em>ribet.</em></h2><p>Semua yang kamu butuh untuk memahami uangmu, dalam alur yang mudah diikuti.</p></div>
      <div class="row g-4">
        <div class="col-md-4"><article class="feature-card"><span class="feature-icon feature-icon-green" aria-hidden="true">▤</span><span class="feature-number">01 / CATAT</span><h3>Setiap transaksi tercatat</h3><p>Masukkan pemasukan dan pengeluaran dengan nominal, tanggal, kategori, dan catatan. Riwayatnya gampang ditelusuri.</p><div class="feature-detail">Pemasukan & pengeluaran <span>↗</span></div></article></div>
        <div class="col-md-4"><article class="feature-card"><span class="feature-icon feature-icon-yellow" aria-hidden="true">◫</span><span class="feature-number">02 / BAGI</span><h3>Uang punya kantong sendiri</h3><p>Buat kantong untuk kebutuhan harian, tabungan, atau dana darurat. Pantau saldo masing-masing sesuai tujuanmu.</p><div class="feature-detail">Kantong sesuai kebutuhan <span>↗</span></div></article></div>
        <div class="col-md-4"><article class="feature-card"><span class="feature-icon feature-icon-orange" aria-hidden="true">⇄</span><span class="feature-number">03 / ATUR</span><h3>Pindahkan, tetap terpantau</h3><p>Rencanakan perpindahan dana antarkantong tanpa mengubah total uangmu. Semua pergerakan tetap jelas.</p><div class="feature-detail">Transfer antarkantong <span>↗</span></div></article></div>
      </div>
    </div></section>

    <section class="steps-section section-space" id="cara-kerja"><div class="container steps-grid">
      <div class="steps-copy"><span class="section-kicker">CARA KERJA</span><h2>Mulai dari yang <em>sederhana.</em></h2><p>Tak perlu spreadsheet rumit. Mulai dari membagi tujuan, lalu catat setiap pergerakan uangmu.</p><a class="text-link" href="#tentang">Kenali tujuan Kantongin <span aria-hidden="true">↗</span></a></div>
      <div class="steps-list">
        <div class="step-item"><span class="step-number">01</span><div><h3>Buat kantongmu</h3><p>Siapkan kantong untuk tiap kebutuhan atau tujuan yang ingin kamu pantau.</p></div></div>
        <div class="step-item"><span class="step-number">02</span><div><h3>Catat arus uang</h3><p>Tambahkan pemasukan dan pengeluaran ke kantong yang sesuai.</p></div></div>
        <div class="step-item"><span class="step-number">03</span><div><h3>Pantau gambaran besarnya</h3><p>Lihat saldo per kantong dan ringkasan keseluruhan dari satu dashboard.</p></div></div>
      </div>
    </div></section>

    <section class="about-section section-space" id="tentang"><div class="container"><div class="about-card"><div class="about-decoration" aria-hidden="true">K</div><div class="about-content"><span class="section-kicker">TENTANG KANTONGIN</span><h2>Bukan soal punya banyak uang. Soal tahu <em>uangmu ke mana.</em></h2><p>Kantongin dirancang sebagai pencatat keuangan pribadi: kamu memasukkan data sendiri, mengelompokkannya ke dalam kantong, lalu melihat ringkasannya. Tidak ada koneksi ke rekening atau perpindahan uang sungguhan.</p><a class="button button-lime" href="#beranda">Kembali ke atas <span aria-hidden="true">↑</span></a></div></div></div></section>
  </main>

  <footer class="site-footer"><div class="container footer-inner"><a class="brand" href="#beranda"><span class="brand-icon" aria-hidden="true">K</span><span>kantongin<span class="brand-dot">.</span></span></a><p>Catat lebih jelas. Atur lebih tenang.</p><div class="footer-links"><a href="#fitur">Fitur</a><a href="#cara-kerja">Cara kerja</a><a href="#tentang">Tentang</a></div></div></footer>
  <script>
    const menuButton = document.querySelector('.menu-button');
    const menu = document.querySelector('.nav-menu');
    menuButton.addEventListener('click', () => {
      const expanded = menuButton.getAttribute('aria-expanded') === 'true';
      menuButton.setAttribute('aria-expanded', String(!expanded));
      menuButton.setAttribute('aria-label', expanded ? 'Buka menu' : 'Tutup menu');
      menu.classList.toggle('is-open', !expanded);
    });
    menu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.setAttribute('aria-label', 'Buka menu');
      menu.classList.remove('is-open');
    }));
  </script>
</body>
</html>
