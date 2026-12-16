@extends('layouts.stock')

@section('title', 'Kasir / POS')

@section('content')
<style>
    .pos-product-card { border: 1px solid #efe7e4; border-radius: 16px; background: #fff; height: 100%; overflow: hidden; transition: transform .18s ease, box-shadow .18s ease; }
    .pos-product-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(72,40,33,.07); }
    .pos-product-photo { height: 138px; width: 100%; object-fit: cover; background: #f9f2ef; }
    .pos-product-placeholder { height: 138px; display: flex; align-items: center; justify-content: center; color: #bda9a1; background: #f9f2ef; font-size: 38px; }
    .pos-cart-card { position: sticky; top: 24px; }
    .pos-price { color: #b34545; font-weight: 700; }
    .pos-qty { width: 72px; }
    .pos-small { font-size: .82rem; }
    @media (max-width: 991.98px) { .pos-cart-card { position: static; } }
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="page-title mb-1">Kasir / POS</h1>
        <p class="text-muted mb-0">Pilih menu, atur jumlah, dan periksa total belanja.</p>
    </div>
    <span class="badge text-bg-light border fs-6"><i class="bi bi-cart3 me-1"></i> {{ $cartCount }} item</span>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="soft-card p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">Daftar Menu</h2>
                <span class="small text-muted">{{ $products->total() }} produk ditemukan</span>
            </div>

            <form method="GET" action="{{ route('pos.index') }}" class="d-flex gap-2 mb-4">
                <input type="search" name="search" class="form-control" value="{{ $search }}" placeholder="Cari nama atau kategori menu..." aria-label="Cari menu">
                <button type="submit" class="btn btn-sabana"><i class="bi bi-search"></i><span class="d-none d-sm-inline ms-1">Cari</span></button>
                @if($search !== '')
                    <a href="{{ route('pos.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>

            <div class="row row-cols-2 row-cols-md-3 g-3">
                @forelse($products as $product)
                    @php($available = max(0, (int) ($stockByProduct->get($product->id) ?? 0)))
                    <div class="col">
                        <div class="pos-product-card d-flex flex-column">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" class="pos-product-photo" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                <div class="pos-product-placeholder" style="display:none"><i class="bi bi-image"></i></div>
                            @else
                                <div class="pos-product-placeholder"><i class="bi bi-image"></i></div>
                            @endif
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="text-muted pos-small">{{ $product->category?->category_name ?? 'Tanpa kategori' }}</div>
                                <div class="fw-semibold mb-1">{{ $product->product_name }}</div>
                                <div class="pos-price mb-2">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</div>
                                <div class="mt-auto">
                                    <div class="small mb-2 {{ $available > 0 ? 'text-success' : 'text-danger' }}">
                                        <i class="bi bi-box-seam"></i> Stok: {{ $available }}
                                    </div>
                                    <form method="POST" action="{{ route('pos.add') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="btn btn-sabana btn-sm w-100" @disabled($available < 1)>
                                            <i class="bi bi-plus-lg me-1"></i> {{ $available > 0 ? 'Tambah' : 'Stok Habis' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">Tidak ada menu yang sesuai.</div>
                @endforelse
            </div>

            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="soft-card p-3 p-md-4 pos-cart-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0"><i class="bi bi-cart3 me-2"></i>Keranjang</h2>
                @if($cartItems->isNotEmpty())
                    <form method="POST" action="{{ route('pos.clear') }}" onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none">Kosongkan</button>
                    </form>
                @endif
            </div>

            @forelse($cartItems as $item)
                <div class="border-bottom py-3 {{ $loop->first ? 'pt-0' : '' }}">
                    <div class="fw-semibold">{{ $item['product']->product_name }}</div>
                    <div class="small text-muted">Rp {{ number_format($item['price'], 0, ',', '.') }} / porsi</div>
                    @if(!$item['is_available'])
                        <div class="small text-danger mt-1">Stok tersedia {{ $item['available'] }}. Sesuaikan atau hapus item ini.</div>
                    @endif
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                        <form method="POST" action="{{ route('pos.update', $item['id']) }}" class="d-flex gap-2 align-items-center">
                            @csrf
                            @method('PATCH')
                            <label for="qty-{{ $item['id'] }}" class="visually-hidden">Jumlah {{ $item['product']->product_name }}</label>
                            <input id="qty-{{ $item['id'] }}" type="number" name="quantity" min="1" max="10000" value="{{ $item['quantity'] }}" class="form-control form-control-sm pos-qty" required>
                            <button class="btn btn-sm btn-outline-secondary" type="submit" title="Simpan jumlah"><i class="bi bi-check-lg"></i></button>
                        </form>
                        <form method="POST" action="{{ route('pos.remove', $item['id']) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Hapus item"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                    <div class="text-end fw-semibold small mt-2">Subtotal: Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-basket2 fs-1"></i>
                    <p class="mb-0 mt-2">Keranjang masih kosong.</p>
                </div>
            @endforelse

            <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                <strong>Total</strong>
                <strong class="pos-price fs-5">Rp {{ number_format($cartTotal, 0, ',', '.') }}</strong>
            </div>

            @if(!$cartIsReady && $cartItems->isNotEmpty())
                <div class="alert alert-warning py-2 small">Ada item yang stoknya tidak mencukupi atau tidak aktif.</div>
            @endif

            {{-- POS Tahap 2: Pembayaran tunai --}}
            <form method="POST" action="{{ route('pos.cash.store') }}" class="mt-3" id="pos-cash-form">
                @csrf
                <label for="amount_paid" class="form-label fw-semibold">Uang diterima (Cash)</label>
                <div class="input-group mb-2">
                    <span class="input-group-text">Rp</span>
                    <input type="number" id="amount_paid" name="amount_paid"
                        class="form-control" min="0" max="999999999" step="1"
                        value="{{ old('amount_paid', $cartTotal) }}"
                        @if($cartIsReady) required @else disabled @endif>
                </div>
                <div class="small text-muted mb-2">Kembalian: <strong id="cash-change">Rp 0</strong></div>
                <button type="submit" id="cash-submit" class="btn btn-sabana w-100"
                    @disabled(!$cartIsReady)>
                    <i class="bi bi-cash-stack me-1"></i> Bayar Cash & Cetak Struk
                </button>
                <p class="small text-muted mt-2 mb-0">Stok baru berkurang ketika pembayaran berhasil disimpan.</p>
            </form>

            <form method="POST" action="{{ route('pos.midtrans.store') }}" class="mt-3">
                @csrf

                <button type="submit"
                        class="btn btn-outline-danger w-100"
                        @disabled(!$cartIsReady)
                        onclick="return confirm('Lanjutkan pembayaran melalui Midtrans Sandbox?')">
                    <i class="bi bi-credit-card me-1"></i>
                    Bayar dengan Midtrans
                </button>

                <p class="small text-muted mt-2 mb-0">
                    Pembayaran menggunakan Midtrans Sandbox. Tidak menggunakan uang sungguhan.
                </p>
            </form>

            <a href="{{ route('pos.history') }}" class="btn btn-link w-100 mt-2">Riwayat Penjualan</a>
            <script>
            (() => {
              const input = document.getElementById('amount_paid');
              const out = document.getElementById('cash-change');
              const form = document.getElementById('pos-cash-form');
              const submit = document.getElementById('cash-submit');
              const due = @json((int) $cartTotal);
              const rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
              function refresh() {
                const paid = Number(input.value);
                const valid = input.value !== '' && Number.isSafeInteger(paid) && paid >= due && paid <= 999999999;
                out.textContent = valid ? rupiah(paid - due) : 'Rp 0';
                submit.disabled = !valid || @json(!$cartIsReady);
              }
              input.addEventListener('input', refresh);
              form.addEventListener('submit', () => { submit.disabled = true; });
              refresh();
            })();
            </script>
        </div>
    </div>
</div>
@endsection
