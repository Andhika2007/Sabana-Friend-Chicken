
@php
    use Illuminate\Support\Facades\Route;

    $sidebarUser = auth()->user();
    $sidebarOwner = $sidebarUser?->isOwner() ?? false;
    $sidebarRole = $sidebarOwner ? 'Owner' : 'Staff';

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    $dashboardItem = [
        'label' => 'Dashboard',
        'route' => 'dashboard',
        'icon' => 'bi-grid-1x2-fill',
    ];

    /*
    |--------------------------------------------------------------------------
    | KELOMPOK MENU
    |--------------------------------------------------------------------------
    */

    $menuGroups = [
        [
            'id' => 'operasional',
            'label' => 'Operasional & Stok',
            'icon' => 'bi-box-seam',
            'items' => [
                [
                    'label' => 'Persediaan',
                    'route' => 'ingredients.index',
                    'icon' => 'bi-box-seam',
                    'active' => 'ingredients.*',
                ],
                [
                    'label' => 'Riwayat Stok',
                    'route' => 'ingredients.history',
                    'icon' => 'bi-clock-history',
                    'active' => 'ingredients.history',
                ],
                [
                    'label' => 'Produksi Menu',
                    'route' => 'productions.index',
                    'icon' => 'bi-fire',
                    'active' => 'productions.*',
                ],
            ],
        ],
        [
            'id' => 'penjualan',
            'label' => 'Penjualan',
            'icon' => 'bi-cart3',
            'items' => [
                [
                    'label' => 'Kasir / POS',
                    'route' => 'pos.index',
                    'icon' => 'bi-cart3',
                    'active' => 'pos.index',
                ],
                [
                    'label' => 'Katalog Menu',
                    'route' => 'menu',
                    'icon' => 'bi-shop',
                    'active' => 'menu',
                ],
                [
                    'label' => 'Riwayat Penjualan',
                    'route' => 'pos.history',
                    'icon' => 'bi-receipt',
                    'active' => 'pos.history',
                ],
                [
                    'label' => 'Data Penjualan',
                    'route' => 'pos.sales-data',
                    'icon' => 'bi-graph-up-arrow',
                    'active' => 'pos.sales-data',
                ],
            ],
        ],
        [
            'id' => 'manajemen',
            'label' => 'Manajemen',
            'icon' => 'bi-gear',
            'owner_only' => true,
            'items' => [
                [
                    'label' => 'Manajemen Produk',
                    'route' => 'products.index',
                    'icon' => 'bi-bag-check',
                    'active' => 'products.*',
                ],
                [
                    'label' => 'Resep Produk',
                    'route' => 'recipes.index',
                    'icon' => 'bi-journal-text',
                    'active' => 'recipes.*',
                ],
                [
                    'label' => 'Kelola Karyawan',
                    'route' => 'staff.index',
                    'icon' => 'bi-people',
                    'active' => 'staff.*',
                ],
            ],
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | FILTER MENU BERDASARKAN ROLE DAN ROUTE
    |--------------------------------------------------------------------------
    */

    $menuGroups = array_values(array_filter(
        $menuGroups,
        fn ($group) => (
            !($group['owner_only'] ?? false) || $sidebarOwner
        )
    ));

    foreach ($menuGroups as &$group) {
        $group['items'] = array_values(array_filter(
            $group['items'],
            fn ($item) => Route::has($item['route'])
        ));
    }

    unset($group);

    $menuGroups = array_values(array_filter(
        $menuGroups,
        fn ($group) => count($group['items']) > 0
    ));

    /*
    |--------------------------------------------------------------------------
    | MENENTUKAN MENU AKTIF
    |--------------------------------------------------------------------------
    */

    $isSidebarActive = function ($item) {

        if ($item['route'] === 'ingredients.index') {
            return request()->routeIs('ingredients.*')
                && !request()->routeIs('ingredients.history');
        }

        if ($item['route'] === 'staff.index') {
            return request()->routeIs('staff.*')
                || request()->routeIs('register*');
        }

        if ($item['route'] === 'pos.index') {
            return request()->routeIs(
                'pos.index',
                'pos.add',
                'pos.update',
                'pos.remove',
                'pos.clear',
                'pos.cash.store',
                'pos.qr.store'
            );
        }

        return request()->routeIs($item['active']);
    };

    $dashboardActive = request()->routeIs('dashboard');
@endphp


{{-- ================================================= --}}
{{-- SIDEBAR DESKTOP                                  --}}
{{-- ================================================= --}}

<aside class="sidebar" aria-label="Navigasi utama">

    {{-- BRAND --}}
    <a href="{{ route('home') }}" class="brand px-3">
        Sabana<span>.</span>
    </a>

    <div class="px-3 mt-1 tiny muted">
        Management System
    </div>

    {{-- DASHBOARD --}}
    <div class="sidebar-label">
        Menu Utama
    </div>

    <a href="{{ route('dashboard') }}"
       class="side-link {{ $dashboardActive ? 'active' : '' }}"
       @if($dashboardActive) aria-current="page" @endif>

        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>


    {{-- GROUP MENU --}}
    @foreach($menuGroups as $group)

        @php
            $groupActive = collect($group['items'])
                ->contains(fn ($item) => $isSidebarActive($item));
        @endphp

        <button
            type="button"
            class="side-link side-group-toggle {{ $groupActive ? 'active' : '' }}"
            data-bs-toggle="collapse"
            data-bs-target="#desktop-{{ $group['id'] }}"
            aria-expanded="{{ $groupActive ? 'true' : 'false' }}"
            aria-controls="desktop-{{ $group['id'] }}"
        >
            <i class="bi {{ $group['icon'] }}"></i>

            <span>{{ $group['label'] }}</span>

            <i class="bi bi-chevron-down submenu-chevron"></i>
        </button>

        <div
            class="collapse {{ $groupActive ? 'show' : '' }}"
            id="desktop-{{ $group['id'] }}"
        >

            <div class="side-submenu">

                @foreach($group['items'] as $item)

                    @php
                        $active = $isSidebarActive($item);
                    @endphp

                    <a
                        href="{{ route($item['route']) }}"
                        class="side-link side-sub-link {{ $active ? 'active' : '' }}"
                        @if($active) aria-current="page" @endif
                    >
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>

                @endforeach

            </div>

        </div>

    @endforeach


    {{-- USER & LOGOUT --}}
    <div class="sidebar-bottom">

        <div class="px-3 mb-3 d-flex align-items-center gap-2">

            <div class="avatar">
                {{ mb_strtoupper(mb_substr($sidebarUser->name, 0, 1)) }}
            </div>

            <div class="overflow-hidden">

                <div class="fw-bold text-truncate">
                    {{ $sidebarUser->name }}
                </div>

                <div class="tiny muted">
                    {{ $sidebarRole }}
                </div>

            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="side-link logout-button">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>


{{-- ================================================= --}}
{{-- MOBILE HEADER                                    --}}
{{-- ================================================= --}}

<div class="mobile-header px-3 pt-3
            align-items-center justify-content-between">

    <a href="{{ route('home') }}" class="brand">
        Sabana<span>.</span>
    </a>

    <button
        class="btn btn-light border"
        type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#mobileMenu"
        aria-controls="mobileMenu"
        aria-label="Buka navigasi"
    >
        <i class="bi bi-list fs-4"></i>
    </button>

</div>


{{-- ================================================= --}}
{{-- SIDEBAR MOBILE                                   --}}
{{-- ================================================= --}}

<div
    class="offcanvas offcanvas-start"
    tabindex="-1"
    id="mobileMenu"
    aria-labelledby="mobileMenuTitle"
>

    {{-- HEADER --}}
    <div class="offcanvas-header">

        <strong id="mobileMenuTitle" class="brand">
            Sabana<span>.</span>
        </strong>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Tutup"
        ></button>

    </div>


    {{-- BODY --}}
    <div class="offcanvas-body d-flex flex-column">

        <div class="sidebar-label mt-0">
            Menu Utama
        </div>

        {{-- DASHBOARD --}}
        <a
            href="{{ route('dashboard') }}"
            class="side-link {{ $dashboardActive ? 'active' : '' }}"
            @if($dashboardActive) aria-current="page" @endif
        >
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>


        {{-- GROUP MENU MOBILE --}}
        @foreach($menuGroups as $group)

            @php
                $groupActive = collect($group['items'])
                    ->contains(fn ($item) => $isSidebarActive($item));
            @endphp

            <button
                type="button"
                class="side-link side-group-toggle {{ $groupActive ? 'active' : '' }}"
                data-bs-toggle="collapse"
                data-bs-target="#mobile-{{ $group['id'] }}"
                aria-expanded="{{ $groupActive ? 'true' : 'false' }}"
                aria-controls="mobile-{{ $group['id'] }}"
            >
                <i class="bi {{ $group['icon'] }}"></i>

                <span>{{ $group['label'] }}</span>

                <i class="bi bi-chevron-down submenu-chevron"></i>
            </button>

            <div
                class="collapse {{ $groupActive ? 'show' : '' }}"
                id="mobile-{{ $group['id'] }}"
            >

                <div class="side-submenu">

                    @foreach($group['items'] as $item)

                        @php
                            $active = $isSidebarActive($item);
                        @endphp

                        <a
                            href="{{ route($item['route']) }}"
                            class="side-link side-sub-link {{ $active ? 'active' : '' }}"
                            @if($active) aria-current="page" @endif
                        >
                            <i class="bi {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>

                    @endforeach

                </div>

            </div>

        @endforeach


        {{-- USER & LOGOUT MOBILE --}}
        <div class="sidebar-bottom mt-auto">

            <div class="px-3 mb-3 d-flex align-items-center gap-2">

                <div class="avatar">
                    {{ mb_strtoupper(mb_substr($sidebarUser->name, 0, 1)) }}
                </div>

                <div class="overflow-hidden">

                    <div class="fw-bold text-truncate">
                        {{ $sidebarUser->name }}
                    </div>

                    <div class="tiny muted">
                        {{ $sidebarRole }}
                    </div>

                </div>

            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="side-link logout-button">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>

            </form>

        </div>

    </div>

</div>

<style>
/* ==========================================
   SIDEBAR COLLAPSIBLE MENU
========================================== */

/* Tombol kategori */
.side-group-toggle {
    width: 100%;
    border: none;
    background: transparent;
    color: inherit;
    text-align: left;
    cursor: pointer;
    font: inherit;
}

/* Ikon panah */
.side-group-toggle .submenu-chevron {
    margin-left: auto;
    font-size: 0.75rem;
    transition: transform 0.25s ease;
}

/* Animasi panah */
.side-group-toggle[aria-expanded="true"] .submenu-chevron {
    transform: rotate(180deg);
}

/* Area submenu */
.side-submenu {
    margin: 3px 0 10px 18px;
    padding-left: 10px;
    border-left: 1px solid rgba(128, 128, 128, 0.25);
}

/* Link submenu */
.side-sub-link {
    padding-top: 9px;
    padding-bottom: 9px;
    padding-left: 12px;
    font-size: 0.92rem;
}

/* Efek hover */
.side-group-toggle:hover,
.side-sub-link:hover {
    filter: brightness(0.92);
}

/* Animasi hover submenu */
.side-submenu .side-link {
    transition:
        background 0.2s ease,
        color 0.2s ease,
        padding-left 0.2s ease;
}

.side-submenu .side-link:hover {
    padding-left: 16px;
}

/* Fokus keyboard */
.side-group-toggle:focus-visible {
    outline: 2px solid var(--bs-primary);
    outline-offset: 2px;
}
</style>
