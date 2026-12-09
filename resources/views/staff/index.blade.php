@extends('layouts.stock')
@section('title', 'Kelola Karyawan')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1">Kelola Karyawan</h1>
        <p class="text-muted mb-0">Kelola akun Staff yang dapat mengakses sistem Sabana.</p>
    </div>
    @if(\Illuminate\Support\Facades\Route::has('register'))
        <a href="{{ route('register') }}" class="btn btn-sabana">
            <i class="bi bi-person-plus me-1"></i> Tambah Karyawan
        </a>
    @endif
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

<div class="soft-card p-3 p-md-4">
    <div class="d-flex justify-content-between flex-wrap gap-2 align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Karyawan</h5>
        <span class="text-muted small">{{ $staff->total() }} karyawan ditemukan</span>
    </div>

    <form action="{{ route('staff.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-9">
            <input type="search" name="search" class="form-control"
                   value="{{ $search ?? request('search', '') }}"
                   placeholder="Cari nama atau email karyawan..." aria-label="Cari karyawan">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sabana flex-grow-1">
                <i class="bi bi-search me-1"></i> Cari
            </button>
            <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Karyawan</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $employee)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $employee->name }}</div>
                            <span class="text-muted small">ID #{{ $employee->id }}</span>
                        </td>
                        <td>{{ $employee->email }}</td>
                        <td><span class="badge bg-secondary">Staff</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                <a href="{{ route('staff.edit', $employee) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('staff.destroy', $employee) }}"
                                      onsubmit="return confirm('Yakin menghapus akun karyawan ini? Akun dengan riwayat operasional tidak dapat dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-5 text-center text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            Belum ada karyawan atau tidak ada hasil pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($staff->hasPages())
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3">
            <span class="text-muted small">
                Menampilkan {{ $staff->firstItem() }}–{{ $staff->lastItem() }} dari {{ $staff->total() }} karyawan
            </span>
            {{ $staff->links() }}
        </div>
    @endif
</div>
@endsection
