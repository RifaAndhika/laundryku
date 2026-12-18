@php
    $user = auth()->user();
    $isOwner = $user?->role === 'owner';

    $dashboardUrl = $isOwner ? route('owner.dashboard') : route('kasir.dashboard');

    $icons = [
        'dashboard' => '<svg viewBox="0 0 24 24"><rect x="3" y="12" width="4" height="9" rx="1"/><rect x="10" y="3" width="4" height="18" rx="1"/><rect x="17" y="8" width="4" height="13" rx="1"/></svg>',
        'orders'    => '<svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="3"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>',
        'customers' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.5-6 8-6s8 2 8 6"/></svg>',
        'services'  => '<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="12" cy="13" r="4"/><path d="M7 8h.01"/></svg>',
        'expenses'  => '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M8 12h8"/></svg>',
        'reports'   => '<svg viewBox="0 0 24 24"><path d="M12 3v12m0 0l-4-4m4 4l4-4"/><rect x="3" y="15" width="18" height="6" rx="2"/></svg>',
    ];

    $menu = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'url' => $dashboardUrl, 'active' => request()->routeIs('owner.dashboard', 'kasir.dashboard'), 'show' => true],
        ['label' => 'Order', 'icon' => 'orders', 'url' => route('orders.index'), 'active' => request()->routeIs('orders.*'), 'show' => true],
        ['label' => 'Pelanggan', 'icon' => 'customers', 'url' => route('customers.index'), 'active' => request()->routeIs('customers.*'), 'show' => true],
        ['label' => 'Layanan', 'icon' => 'services', 'url' => route('services.index'), 'active' => request()->routeIs('services.*'), 'show' => true],
        ['label' => 'Pengeluaran', 'icon' => 'expenses', 'url' => route('expenses.index'), 'active' => request()->routeIs('expenses.*'), 'show' => $isOwner],
        ['label' => 'Laporan', 'icon' => 'reports', 'url' => route('reports.finance'), 'active' => request()->routeIs('reports.*'), 'show' => $isOwner],
        ['label' => 'Backup & Ekspor', 'icon' => 'reports', 'url' => route('backup.index'), 'active' => request()->routeIs('backup.*'), 'show' => $isOwner],
    ];
@endphp

<aside class="lk-sidebar" id="lkSidebar">
    <div class="lk-brand">
        <div class="lk-brand-icon"></div>
        <div>
            <div class="lk-brand-name">LaundryKu</div>
            <div class="lk-brand-role">{{ $isOwner ? 'Pemilik • Admin' : 'Kasir' }}</div>
        </div>
    </div>

    <nav class="lk-nav">
        @foreach ($menu as $item)
            @if ($item['show'])
                <a href="{{ $item['url'] }}" class="{{ $item['active'] ? 'active' : '' }}">
                    {!! $icons[$item['icon']] !!}
                    <span>{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="lk-user">
        <div class="lk-avatar">{{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}</div>
        <div>
            <div class="lk-user-name">{{ $user?->name }}</div>
            <div class="lk-user-role">{{ $user?->role }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-left:auto">
            @csrf
            <button type="submit" class="lk-logout">Keluar</button>
        </form>
    </div>
</aside>
