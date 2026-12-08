@php
    $sidebarUser = auth()->user();
    $sidebarOwner = $sidebarUser?->isOwner() ?? false;
    $sidebarRole = $sidebarOwner ? 'Owner' : 'Staff';
    $sidebarItems = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'bi-grid-1x2-fill', 'active' => 'dashboard'],
        ['label' => 'Persediaan', 'route' => 'ingredients.index', 'icon' => 'bi-box-seam', 'active' => 'ingredients.*'],
        ['label' => 'Riwayat Stok', 'route' => 'ingredients.history', 'icon' => 'bi-clock-history', 'active' => 'ingredients.history'],
        ['label' => 'Produksi Menu', 'route' => 'productions.index', 'icon' => 'bi-fire', 'active' => 'productions.*'],
        ['label' => 'Katalog Menu', 'route' => 'menu', 'icon' => 'bi-shop', 'active' => 'menu'],
    ];
@endphp

<!-- Sidebar desktop -->
<aside class="sidebar" aria-label="Navigasi utama">
    <a href="{{ route('home') }}" class="brand px-3">Sabana<span>.</span></a>
    <div class="px-3 mt-1 tiny muted">Management System</div>
    <div class="sidebar-label">Menu utama</div>

    @foreach($sidebarItems as $item)
        @continue(!\Illuminate\Support\Facades\Route::has($item['route']))
        @php
            $active = $item['route'] === 'ingredients.index'
                ? request()->routeIs('ingredients.*') && !request()->routeIs('ingredients.history')
                : request()->routeIs($item['active']);
        @endphp
        <a class="side-link {{ $active ? 'active' : '' }}"
           href="{{ route($item['route']) }}"
           @if($active) aria-current="page" @endif>
            <i class="bi {{ $item['icon'] }}"></i> {{ $item['label'] }}
        </a>
    @endforeach

    @if($sidebarOwner && \Illuminate\Support\Facades\Route::has('recipes.index') && \Illuminate\Support\Facades\Route::has('register'))
        <div class="sidebar-label">Administrasi</div>
        <a class="side-link {{ request()->routeIs('recipes.*') ? 'active' : '' }}" href="{{ route('recipes.index') }}"><i class="bi bi-journal-text"></i> Resep Produk</a>
        <a class="side-link {{ request()->routeIs('register*') ? 'active' : '' }}"
           href="{{ route('register') }}">
            <i class="bi bi-person-plus"></i> Tambah Staff
        </a>
    @endif

    <div class="sidebar-bottom">
        <div class="px-3 mb-3 d-flex align-items-center gap-2">
            <div class="avatar">{{ mb_strtoupper(mb_substr($sidebarUser->name, 0, 1)) }}</div>
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate">{{ $sidebarUser->name }}</div>
                <div class="tiny muted">{{ $sidebarRole }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="side-link logout-button" type="submit">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<!-- Header mobile -->
<div class="mobile-header px-3 pt-3 align-items-center justify-content-between">
    <a href="{{ route('home') }}" class="brand">Sabana<span>.</span></a>
    <button class="btn btn-light border" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
            aria-controls="mobileMenu" aria-label="Buka navigasi">
        <i class="bi bi-list fs-4"></i>
    </button>
</div>

<!-- Sidebar mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu"
     aria-labelledby="mobileMenuTitle">
    <div class="offcanvas-header">
        <strong id="mobileMenuTitle" class="brand">Sabana<span>.</span></strong>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div class="sidebar-label mt-0">Menu utama</div>
        @foreach($sidebarItems as $item)
            @continue(!\Illuminate\Support\Facades\Route::has($item['route']))
            @php
                $active = $item['route'] === 'ingredients.index'
                    ? request()->routeIs('ingredients.*') && !request()->routeIs('ingredients.history')
                    : request()->routeIs($item['active']);
            @endphp
            <a class="side-link {{ $active ? 'active' : '' }}"
               href="{{ route($item['route']) }}"
               @if($active) aria-current="page" @endif>
                <i class="bi {{ $item['icon'] }}"></i> {{ $item['label'] }}
            </a>
        @endforeach
        @if($sidebarOwner && \Illuminate\Support\Facades\Route::has('recipes.index') && \Illuminate\Support\Facades\Route::has('register'))
            <div class="sidebar-label">Administrasi</div>
        <a class="side-link {{ request()->routeIs('recipes.*') ? 'active' : '' }}" href="{{ route('recipes.index') }}"><i class="bi bi-journal-text"></i> Resep Produk</a>
            <a class="side-link {{ request()->routeIs('register*') ? 'active' : '' }}"
               href="{{ route('register') }}">
                <i class="bi bi-person-plus"></i> Tambah Staff
            </a>
        @endif
        <div class="sidebar-bottom">
            <div class="px-3 mb-3 d-flex align-items-center gap-2">
                <div class="avatar">{{ mb_strtoupper(mb_substr($sidebarUser->name, 0, 1)) }}</div>
                <div><div class="fw-bold">{{ $sidebarUser->name }}</div><div class="tiny muted">{{ $sidebarRole }}</div></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="side-link logout-button" type="submit">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</div>
