<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') • LaundryKu</title>
    @vite(['resources/css/app.css', 'resources/css/laundryku.css'])
    @stack('styles')
</head>
<body class="lk-body">
<div class="lk-shell">

    @include('layouts.sidebar')

    <div class="lk-main">
        <header class="lk-topbar">
            <button type="button" class="btn btn-sm lk-menu-toggle" id="lkMenuToggle" aria-label="Menu">☰</button>
            <div>
                <h1>@yield('page_title', 'Dashboard')</h1>
                @hasSection('page_subtitle')
                    <p class="sub">@yield('page_subtitle')</p>
                @endif
            </div>
            <div class="actions">@yield('page_actions')</div>
        </header>

        <main class="lk-content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin:6px 0 0 18px;padding:0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<div class="lk-overlay" id="lkOverlay"></div>

<script>
    (function () {
        var sidebar = document.getElementById('lkSidebar');
        var overlay = document.getElementById('lkOverlay');
        var isMobile = function () { return window.innerWidth <= 860; };

        try {
            if (!isMobile() && localStorage.getItem('lkSidebarCollapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (e) {}

        document.getElementById('lkMenuToggle').addEventListener('click', function () {
            if (isMobile()) {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('show');
            } else {
                var collapsed = document.body.classList.toggle('sidebar-collapsed');
                try { localStorage.setItem('lkSidebarCollapsed', collapsed ? '1' : '0'); } catch (e) {}
            }
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    })();
</script>
@stack('scripts')
</body>
</html>
