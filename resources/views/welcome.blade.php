<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaundryKu — Laundry Selesai dalam 4 Jam</title>
    <meta name="description" content="Jasa laundry terdekat dan tercepat di Bandung dengan gratis antar jemput. Hasil cucian bersih, wangi, dan rapih.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/landing.css'])
</head>
<body class="ln">
@php
    $whatsapp = '6287890268246'; // GANTI dengan nomor WhatsApp usaha, format 628xxxxxxxxxx
    $waLink = 'https://wa.me/' . $whatsapp;

    $statusLabels = [
        'pending' => 'Diterima',
        'washing' => 'Dicuci',
        'drying' => 'Dikeringkan',
        'ironing' => 'Disetrika',
        'ready_pickup' => 'Siap Diambil',
        'completed' => 'Selesai',
    ];
    $statusKeys = array_keys($statusLabels);

    $ic = [
        'user' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.5-6 8-6s8 2 8 6"/></svg>',
        'drop' => '<svg viewBox="0 0 24 24"><path d="M12 3s6 6.2 6 10.5a6 6 0 01-12 0C6 9.2 12 3 12 3z"/></svg>',
        'check' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.6 2.6L16 9.5"/></svg>',
        'chat' => '<svg viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4V5z"/><path d="M8 9h8M8 12h5"/></svg>',
        'arrow' => '<svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
        'truck' => '<svg viewBox="0 0 24 24"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.7"/><circle cx="17" cy="17.5" r="1.7"/></svg>',
        'clock' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
        'search' => '<svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>',
        'phone' => '<svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>',
    ];
@endphp

{{-- ===================== NAVBAR ===================== --}}
<header class="ln-nav">
    <div class="ln-wrap ln-nav-inner">

            <img
                src="{{ asset('images/laundryku-logo.webp') }}"
                alt="LaundryKu"
                class="brand-logo"
            >


        <nav class="ln-links" id="lnLinks">
            <a href="#layanan">Layanan</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#harga">Harga</a>
            <a href="#status">Cek Status Pesanan</a>
            <a href="#kontak">Kontak</a>
        </nav>

        <a href="{{ route('login') }}" class="ln-login">
            <span class="ln-login-av">{!! $ic['user'] !!}</span>
            <span>Login Staff</span>
            <span class="ln-login-chev">›</span>
        </a>

        <button type="button" class="ln-burger" id="lnBurger" aria-label="Menu">☰</button>
    </div>
</header>

{{-- ===================== HERO ===================== --}}
<section class="ln-hero">
    <div class="ln-wrap ln-hero-grid">
        <div class="ln-hero-copy">
            <h1 class="ln-title">LaundryKu</h1>
            <h2 class="ln-headline">Selesai dalam 4 Jam!!!</h2>
            <p class="ln-lead">
                Jasa Laundry terdekat dan tercepat di Bandung dengan gratis antar jemput.
                Hasil cucian Bersih, Wangi, dan Rapih.
            </p>

            <ul class="ln-chips">
                <li>{!! $ic['user'] !!}1 Pelanggan 1 Mesin</li>
                <li>{!! $ic['drop'] !!}Air Bersih Tersaring</li>
                <li>{!! $ic['check'] !!}Pengerjaan Ekstra</li>
            </ul>

            {{-- <div class="ln-cta">
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="ln-btn ln-btn--wa">
                    {!! $ic['chat'] !!}Chat WhatsApp
                </a>
                <a href="#harga" class="ln-btn ln-btn--ghost">
                    Lihat Layanan {!! $ic['arrow'] !!}
                </a>
            </div> --}}


        </div>

        <div class="ln-photo">
            {{-- Simpan foto mesin cuci dari Figma di public/images/hero-mesin-cuci.jpg --}}
            <img src="{{ asset('images/hero-mesin-cuci.jpg') }}" alt="Mesin cuci LaundryKu"
                 onerror="this.style.display='none'">
            <div class="ln-photo-fallback" aria-hidden="true"></div>
        </div>
    </div>
</section>

{{-- ===================== CEK STATUS ===================== --}}
<section class="ln-status-wrap" id="status">
    <div class="ln-wrap">
        <div class="ln-status-card">
            <div class="ln-status-head">
                <span class="ln-status-icon">{!! $ic['search'] !!}</span>
                <div>
                    <h2>Cek Status Pesanan</h2>
                    <p>Masukkan nomor telepon yang Anda daftarkan saat memesan.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('home') }}#status" class="ln-status-form">
                <div class="ln-input">
                    {!! $ic['phone'] !!}
                    <input type="tel" inputmode="tel" name="phone" value="{{ request('phone') }}"
                           placeholder="Contoh: 081234567890" required autocomplete="tel">
                </div>
                <button type="submit" class="ln-btn ln-btn--primary">Cek Status</button>
            </form>

            @if ($tracking)
                <div class="ln-results">
                    @if ($tracking['error'])
                        <p class="ln-notice ln-notice--error">{{ $tracking['error'] }}</p>
                    @elseif ($tracking['orders']->isEmpty())
                        <p class="ln-notice">
                            Belum ada pesanan untuk nomor ini. Pastikan nomor sama dengan yang dicatat kasir,
                            atau hubungi kami lewat WhatsApp.
                        </p>
                    @else
                        <p class="ln-hello">
                            Halo, <strong>{{ $tracking['name'] }}</strong>. Berikut pesanan terbaru Anda:
                        </p>

                        <div class="ln-orders">
                            @foreach ($tracking['orders'] as $order)
                                @php
                                    $idx = array_search($order->status, $statusKeys, true);
                                    $idx = $idx === false ? 0 : $idx;
                                    $total = (int) $order->total_price;
                                    $paid = (int) ($order->total_paid ?? 0);
                                    $payLabel = $total > 0 && $paid >= $total
                                        ? 'Lunas'
                                        : ($paid > 0 ? 'Belum lunas (DP)' : 'Belum dibayar');
                                @endphp

                                <article class="ln-order">
                                    <div class="ln-order-top">
                                        <strong>{{ $order->code }}</strong>
                                        <span class="ln-pill ln-pill--{{ $order->status }}">
                                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                        </span>
                                    </div>

                                    <div class="ln-track" aria-hidden="true">
                                        @foreach ($statusKeys as $i => $key)
                                            <span class="{{ $i <= $idx ? 'on' : '' }}"></span>
                                        @endforeach
                                    </div>
                                    <div class="ln-track-labels">
                                        <span>Diterima</span><span>Selesai</span>
                                    </div>

                                    <div class="ln-order-meta">
                                        <span>
                                            Tanggal order:
                                            {{ $order->order_date ? \Illuminate\Support\Carbon::parse($order->order_date)->translatedFormat('d M Y') : '-' }}
                                        </span>
                                        <span>Pembayaran: <strong>{{ $payLabel }}</strong></span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ===================== LAYANAN / KEUNGGULAN ===================== --}}
<section class="ln-section" id="layanan">
    <div class="ln-wrap">
        <header class="ln-section-head">
            <span class="ln-eyebrow">Layanan</span>
            <h2>Cucian bersih tanpa repot</h2>
            <p>Dikerjakan dengan teliti, selesai cepat, dan diantar kembali ke rumah Anda.</p>
        </header>

        <div class="ln-cards">
            <article class="ln-card">
                <span class="ln-card-icon">{!! $ic['user'] !!}</span>
                <h3>1 Pelanggan 1 Mesin</h3>
                <p>Cucian Anda tidak dicampur dengan pelanggan lain, jadi lebih higienis.</p>
            </article>
            <article class="ln-card">
                <span class="ln-card-icon">{!! $ic['drop'] !!}</span>
                <h3>Air Bersih Tersaring</h3>
                <p>Air yang disaring membuat hasil cucian lebih bersih dan terasa lembut.</p>
            </article>
            <article class="ln-card">
                <span class="ln-card-icon">{!! $ic['check'] !!}</span>
                <h3>Pengerjaan Ekstra</h3>
                <p>Setiap pakaian dicek dan dirapikan sebelum diserahkan kepada Anda.</p>
            </article>
            <article class="ln-card">
                <span class="ln-card-icon">{!! $ic['truck'] !!}</span>
                <h3>Gratis Antar Jemput</h3>
                <p>Kami jemput cucian kotor dan antar kembali dalam keadaan rapih.</p>
            </article>
        </div>
    </div>
</section>

{{-- ===================== CARA KERJA ===================== --}}
<section class="ln-section ln-section--soft" id="cara-kerja">
    <div class="ln-wrap">
        <header class="ln-section-head">
            <span class="ln-eyebrow">Cara Kerja</span>
            <h2>Empat langkah mudah</h2>
        </header>

        <ol class="ln-steps">
            <li><span>1</span><h3>Hubungi Kami</h3><p>Chat WhatsApp untuk memesan jemputan.</p></li>
            <li><span>2</span><h3>Kami Jemput</h3><p>Cucian ditimbang dan dicatat oleh kasir.</p></li>
            <li><span>3</span><h3>Diproses 4 Jam</h3><p>Dicuci, dikeringkan, dan disetrika dengan rapi.</p></li>
            <li><span>4</span><h3>Diantar Kembali</h3><p>Pantau status kapan saja lewat Cek Status Pesanan.</p></li>
        </ol>
    </div>
</section>

{{-- ===================== HARGA ===================== --}}
<section class="ln-section" id="harga">
    <div class="ln-wrap">
        <header class="ln-section-head">
            <span class="ln-eyebrow">Harga</span>
            <h2>Daftar layanan &amp; harga</h2>
            <p>Harga transparan, tanpa biaya tersembunyi.</p>
        </header>

        @if ($services->isEmpty())
            <p class="ln-notice" style="text-align:center">Daftar harga akan segera tersedia.</p>
        @else
            <div class="ln-prices">
                @foreach ($services as $service)
                    <div class="ln-price">
                        <span>{{ $service->name }}</span>
                        <strong>Rp {{ number_format($service->price, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ===================== KONTAK ===================== --}}
<section class="ln-contact" id="kontak">
    <div class="ln-wrap ln-contact-inner">
        <div>
            <h2>Siap mencuci hari ini?</h2>
            <p>Hubungi kami dan cucian Anda kami jemput.</p>
            <ul class="ln-open ln-open--light">
                <li><i class="ln-dot"></i>Buka Setiap Hari (08:00 - 21:00)</li>
                <li><i class="ln-dot"></i>Hari Libur Tetap Buka</li>
            </ul>
        </div>
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="ln-btn ln-btn--wa ln-btn--lg">
            {!! $ic['chat'] !!}Chat WhatsApp
        </a>
    </div>
</section>

<footer class="ln-footer">
    <div class="ln-wrap">© {{ now()->year }} LaundryKu • Bersih · Cepat · Praktis</div>
</footer>

<script>
    document.getElementById('lnBurger')?.addEventListener('click', function () {
        document.getElementById('lnLinks').classList.toggle('open');
    });
    document.querySelectorAll('#lnLinks a').forEach(function (a) {
        a.addEventListener('click', function () {
            document.getElementById('lnLinks').classList.remove('open');
        });
    });
    @if ($tracking)
        document.getElementById('status')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    @endif
</script>
</body>
</html>
