
@extends('layouts.stock')

@section('title', 'Riwayat Stok')

@section('content')

<div class="mb-4">
    <h1 class="page-title">Riwayat Pergerakan Stok</h1>
    <p class="text-muted">
        Semua pencatatan stok masuk dan keluar di Sabana Fried Chicken.
    </p>
</div>

<div class="soft-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Bahan Baku</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>Pengguna</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>
                            {{ $movement->created_at?->format('d/m/Y H:i') }}
                        </td>

                        <td class="fw-semibold">
                            {{ $movement->ingredient?->ingredient_name ?? '-' }}
                        </td>

                        <td>
                            @if($movement->movement_type === 'in')
                                <span class="badge bg-success">Masuk</span>
                            @elseif($movement->movement_type === 'out')
                                <span class="badge bg-danger">Keluar</span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Penyesuaian
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ number_format($movement->quantity, 3, ',', '.') }}
                            {{ $movement->ingredient?->unit }}
                        </td>

                        <td>
                            {{ number_format($movement->stock_before, 3, ',', '.') }}
                        </td>

                        <td>
                            {{ number_format($movement->stock_after, 3, ',', '.') }}
                        </td>

                        <td>{{ $movement->user?->name ?? '-' }}</td>
                        <td>{{ $movement->description ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            Belum ada aktivitas stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $movements->links('pagination::bootstrap-5') }}
</div>

@endsection
