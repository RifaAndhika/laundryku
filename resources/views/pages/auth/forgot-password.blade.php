
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Lupa Password • LaundryKu</title>

    @vite(['resources/css/app.css', 'resources/css/laundryku.css'])
</head>

<body class="lk-body">

<div class="auth-wrap">

    <div class="auth-card">

        <!-- LEFT PANEL -->
        <div class="auth-left">

            <div class="lk-brand" style="padding:0">

                <div class="lk-brand-icon"></div>

                <div>
                    <div class="lk-brand-name">LaundryKu</div>

                    <div style="font-size:13px;font-weight:600;color:#cfe5e7">
                        BERSIH • RAPI • TERPERCAYA
                    </div>
                </div>

            </div>

            <span class="auth-pill">
                <i></i>
                <span>ACCOUNT RECOVERY</span>
            </span>

            <h2>
                Lupa Password?<br>
                Kami Siap Membantu
            </h2>

            <p class="lead">
                Jangan khawatir! Masukkan email akun LaundryKu
                untuk mendapatkan tautan pengaturan ulang password.
            </p>

            <!-- FEATURES -->
            <div class="auth-feats">

                <div>
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                    <div>Email<br>Terdaftar</div>
                </div>

                <div>
                    <svg viewBox="0 0 24 24">
                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                        <path d="M8 11V8a4 4 0 018 0v3"/>
                    </svg>
                    <div>Reset<br>Password</div>
                </div>

                <div>
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <div>Akun<br>Aman</div>
                </div>

            </div>

        </div>


        <!-- RIGHT PANEL -->
        <div class="auth-right">

            <div class="auth-logo">
                <span class="lk-brand-icon"></span>
                LaundryKu
            </div>


            <h1 class="auth-title">
                Lupa Password?
            </h1>

            <p class="auth-sub">
                Masukkan email yang terdaftar untuk menerima
                tautan pengaturan ulang password.
            </p>


            <!-- SUCCESS MESSAGE -->
            @if (session('status'))

                <div class="alert alert-success" style="margin-bottom:16px">
                    {{ session('status') }}
                </div>

            @endif


            <!-- ERROR MESSAGE -->
            @if ($errors->any())

                <div class="alert alert-error" style="margin-bottom:16px">
                    {{ $errors->first() }}
                </div>

            @endif


            <!-- FORGOT PASSWORD FORM -->
            <form method="POST" action="{{ route('password.email') }}">

                @csrf

                <div class="field input-icon" style="margin-bottom:20px">

                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>

                    <input
                        class="input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        required
                        autofocus
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-primary btn-block"
                    style="padding:16px;font-size:17px"
                >
                    Kirim Link Reset Password ⇥
                </button>

            </form>


            <!-- BACK TO LOGIN -->
            <div style="text-align:center;margin-top:25px;font-size:14px;color:#64748b">

                Ingat password Anda?

                <a
                    href="{{ route('login') }}"
                    style="font-weight:700;color:#0f766e;text-decoration:none"
                >
                    Kembali ke Login
                </a>

            </div>


            <p class="auth-foot">
                SIM Laundry v1.0 • LaundryKu
            </p>

        </div>

    </div>

</div>

</body>
</html>

