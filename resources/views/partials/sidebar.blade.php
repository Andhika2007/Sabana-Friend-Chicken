@php
    use Illuminate\Support\Facades\Route;

    $sidebarUser = auth()->user();
    $sidebarOwner = $sidebarUser?->isOwner() ?? false;
    $sidebarRole = $sidebarOwner ? 'Owner' : 'Staff';

    /*
    |--------------------------------------------------------------------------
    | MENU UTAMA - OWNER & STAFF
    |--------------------------------------------------------------------------
    */

    $sidebarItems = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'bi-grid-1x2-fill',
            'active' => 'dashboard',
        ],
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
        [
            'label' => 'Kasir / POS',
            'route' => 'pos.index',
            'icon' => 'bi-cart3',
            'active' => 'pos.*',
        ],
        [
            'label' => 'Katalog Menu',
            'route' => 'menu',
            'icon' => 'bi-shop',
            'active' => 'menu',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRASI - KHUSUS OWNER
    |--------------------------------------------------------------------------
    */

    $adminItems = [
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
    ];

    /*
    |--------------------------------------------------------------------------
    | FILTER ROUTE
    |--------------------------------------------------------------------------
    */

    $sidebarItems = array_values(array_filter(
        $sidebarItems,
        fn ($item) => Route::has($item['route'])
    ));

    $adminItems = array_values(array_filter(
        $adminItems,
        fn ($item) => Route::has($item['route'])
    ));

    /*
    |--------------------------------------------------------------------------
    | MENU AKTIF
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

        return request()->routeIs($item['active']);
    };
@endphp


{{-- ====================================================== --}}
{{-- SIDEBAR DESKTOP                                        --}}
{{-- ====================================================== --}}

<aside class="sidebar" aria-label="Navigasi utama">

    {{-- BRAND --}}
    <a href="{{ route('home') }}"
       class="brand px-3">
        Sabana<span>.</span>
    </a>

    <div class="px-3 mt-1 tiny muted">
        Management System
    </div>

    {{-- MENU UTAMA --}}
    <div class="sidebar-label">
        Menu utama
    </div>

    @foreach($sidebarItems as $item)

        @php
            $active = $isSidebarActive($item);
        @endphp

        <a
            href="{{ route($item['route']) }}"
            class="side-link {{ $active ? 'active' : '' }}"
            @if($active)
                aria-current="page"
            @endif
        >
            <i class="bi {{ $item['icon'] }}"></i>
            <span>{{ $item['label'] }}</span>
        </a>

    @endforeach


    {{-- ADMINISTRASI OWNER --}}
    @if($sidebarOwner && count($adminItems) > 0)

        <div class="sidebar-label">
            Administrasi
        </div>

        @foreach($adminItems as $item)

            @php
                $active = $isSidebarActive($item);
            @endphp

            <a
                href="{{ route($item['route']) }}"
                class="side-link {{ $active ? 'active' : '' }}"
                @if($active)
                    aria-current="page"
                @endif
            >
                <i class="bi {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>

        @endforeach

    @endif


    {{-- USER & LOGOUT --}}
    <div class="sidebar-bottom">

        <div class="px-3 mb-3 d-flex
                    align-items-center gap-2">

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

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="side-link logout-button"
            >
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>

        </form>

    </div>

</aside>


{{-- ====================================================== --}}
{{-- MOBILE HEADER                                          --}}
{{-- ====================================================== --}}

<div class="mobile-header px-3 pt-3
            align-items-center justify-content-between">

    <a href="{{ route('home') }}"
       class="brand">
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


{{-- ====================================================== --}}
{{-- SIDEBAR MOBILE                                         --}}
{{-- ====================================================== --}}

<div
    class="offcanvas offcanvas-start"
    tabindex="-1"
    id="mobileMenu"
    aria-labelledby="mobileMenuTitle"
>

    {{-- HEADER --}}
    <div class="offcanvas-header">

        <strong
            id="mobileMenuTitle"
            class="brand"
        >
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

        {{-- MENU UTAMA --}}
        <div class="sidebar-label mt-0">
            Menu utama
        </div>

        @foreach($sidebarItems as $item)

            @php
                $active = $isSidebarActive($item);
            @endphp

            <a
                href="{{ route($item['route']) }}"
                class="side-link {{ $active ? 'active' : '' }}"
                @if($active)
                    aria-current="page"
                @endif
            >
                <i class="bi {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>

        @endforeach


        {{-- ADMINISTRASI OWNER --}}
        @if($sidebarOwner && count($adminItems) > 0)

            <div class="sidebar-label">
                Administrasi
            </div>

            @foreach($adminItems as $item)

                @php
                    $active = $isSidebarActive($item);
                @endphp

                <a
                    href="{{ route($item['route']) }}"
                    class="side-link {{ $active ? 'active' : '' }}"
                    @if($active)
                        aria-current="page"
                    @endif
                >
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>

            @endforeach

        @endif


        {{-- USER & LOGOUT --}}
        <div class="sidebar-bottom">

            <div class="px-3 mb-3 d-flex
                        align-items-center gap-2">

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

            <form
                method="POST"
                action="{{ route('logout') }}"
            >
                @csrf

                <button
                    type="submit"
                    class="side-link logout-button"
                >
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>

            </form>

        </div>

    </div>

</div>
