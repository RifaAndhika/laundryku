<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login • LaundryKu</title>
    @vite(['resources/css/app.css', 'resources/css/laundryku.css'])
</head>
<body class="lk-body">
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-left">
            <div class="lk-brand" style="padding:0">
                <div class="lk-brand-icon"></div>
                <div>
                    <div class="lk-brand-name">LaundryKu</div>
                    <div style="font-size:13px;font-weight:600;color:#cfe5e7">BERSIH • RAPI • TERPERCAYA</div>
                </div>
            </div>
            <span class="auth-pill"><i></i><span id="pillText">PORTAL Staff</span></span>
            <h2 id="leftTitle">Selamat Datang<br>di Staff LaundryKu</h2>
            <p class="lead" id="leftLead">Catat pesanan masuk, timbang cucian, dan proses penjemputan dengan cepat.</p>
          ```html
<div class="auth-feats">

    <div>
        <svg viewBox="0 0 24 24">
            <path d="M12 5v14M5 12h14"/>
            <rect x="3" y="3" width="18" height="18" rx="3"/>
        </svg>
        <div>Input<br>Pesanan</div>
    </div>

    <div>
        <svg viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21c0-4 3.5-6 8-6s8 2 8 6"/>
        </svg>
        <div>Data<br>Pelanggan</div>
    </div>

    <div>
        <svg viewBox="0 0 24 24">
            <path d="M3 7h18M5 7l1 13h12l1-13"/>
            <path d="M9 7V4h6v3M9 12h6"/>
        </svg>
        <div>Manajemen<br>Layanan</div>
    </div>

    <div>
        <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>
            <path d="M8 2L5 5M16 2l3 3"/>
        </svg>
        <div>Tracking<br>Cucian</div>
    </div>

    <div>
        <svg viewBox="0 0 24 24">
            <rect x="2" y="5" width="20" height="14" rx="2"/>
            <path d="M2 10h20M6 15h4"/>
        </svg>
        <div>Pembayaran<br>Transaksi</div>
    </div>

    <div>
        <svg viewBox="0 0 24 24">
            <path d="M3 3v18h18"/>
            <path d="M7 14l4-4 4 3 5-7"/>
        </svg>
        <div>Laporan<br>Keuangan</div>
    </div>

</div>
```
        </div>

        <div class="auth-right">
            <div class="auth-logo"><span class="lk-brand-icon"></span>LaundryKu</div>
            <h1 class="auth-title" id="formTitle">Login Staff</h1>
            <p class="auth-sub" id="formSub">Masuk dengan akun Staff untuk melayani pesanan</p>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-bottom:16px">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="Staff">

                <div class="field input-icon" style="margin-bottom:16px">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.5-6 8-6s8 2 8 6"/></svg>
                    <input class="input" type="text" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
                </div>
                <div class="field input-icon">
                    <svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                    <input class="input" type="password" name="password" id="password" placeholder="Password" required>
                </div>

                <div class="auth-row">
                    <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="remember"> Ingat saya</label>
                    @if (Route::has('password.request'))<a href="{{ route('password.request') }}">Lupa password?</a>@endif
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="padding:16px;font-size:17px" id="submitBtn">Login Staff ⇥</button>
            </form>

                <div style="margin: 15px 0 25px;">
                    <a href="{{ route('home') }}"
                    style="
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        color: #64748b;
                        text-decoration: none;
                        font-size: 13px;
                        font-weight: 600;
                        transition: color .2s;
                    "
                    onmouseover="this.style.color='#0f766e'"
                    onmouseout="this.style.color='#64748b'">

                        <span style="font-size:18px;">←</span>
                        Kembali ke Beranda
                    </a>
                </div>

            <p class="auth-foot">SIM Laundry v1.0 • LaundryKu</p>
        </div>
    </div>
</div>

<script>
    const roles = [
        { key: 'Staff', label: 'Login Staff', sub: 'Masuk dengan akun Staff untuk melayani pesanan',
          pill: 'PORTAL Staff', title: 'Selamat Datang<br>di Staff LaundryKu',
          lead: 'Catat pesanan masuk, timbang cucian, dan proses penjemputan dengan cepat.',
    ];
    let current = 0;
    const $ = id => document.getElementById(id);

    function render() {
        const r = roles[current];
        $('roleLabel').textContent = r.label;
        $('formTitle').textContent = r.label;
        $('formSub').textContent = r.sub;
        $('pillText').textContent = r.pill;
        $('leftTitle').innerHTML = r.title;
        $('leftLead').textContent = r.lead;
        $('hint').textContent = r.hint;
        $('roleInput').value = r.key;
        $('submitBtn').textContent = r.label + ' ⇥';
        $('dot0').className = current === 0 ? 'on' : '';
        $('dot1').className = current === 1 ? 'on' : '';
    }
    $('nextRole').onclick = () => { current = (current + 1) % roles.length; render(); };
    $('prevRole').onclick = () => { current = (current - 1 + roles.length) % roles.length; render(); };
    render();
</script>
</body>
</html>
