<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaundryKu — Selesai dalam 4 Jam</title>
    @vite(['resources/css/app.css', 'resources/css/laundryku.css'])
</head>
<body class="lp">
    <nav class="lp-nav">
        <a href="/" class="logo"><span class="lk-brand-icon"></span>LaundryKu</a>
        <div class="links">
            <a href="#layanan">Layanan</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#harga">Harga</a>
            <a href="#status">Cek Status Pesanan</a>
            <a href="#kontak">Kontak</a>
        </div>
        <a href="{{ route('login') }}" class="lp-login">
            <span class="av"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.5-6 8-6s8 2 8 6"/></svg></span>
            Login Admin ›
        </a>
    </nav>

    <section class="lp-hero">
        <div>
            <h1>LaundryKu</h1>
            <h2>Selesai dalam 4 Jam!!!</h2>
            <p>Jasa Laundry terdekat dan tercepat di Bandung dengan gratis antar jemput. Hasil cucian Bersih, Wangi, dan Rapih.</p>

            <div class="chips">
                <span class="chip">👤 1 Pelanggan 1 Mesin</span>
                <span class="chip">💧 Air Bersih Tersaring</span>
                <span class="chip">✔ Pengerjaan Ekstra</span>
            </div>

            <div class="lp-cta">
                <a href="https://wa.me/62" class="lp-btn wa">💬 Chat WhatsApp</a>
                <a href="#layanan" class="lp-btn ghost">Lihat Layanan →</a>
            </div>

            <div class="chips">
                <span class="chip"><span class="dot"></span>Buka Setiap Hari (08:00 - 21:00)</span>
                <span class="chip"><span class="dot"></span>Hari Libur Tetap Buka</span>
            </div>
        </div>

        <div class="lp-photo"><div class="machine"></div></div>
    </section>
</body>
</html>
