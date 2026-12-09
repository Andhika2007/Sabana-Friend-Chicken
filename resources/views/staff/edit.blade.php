@extends('layouts.stock')
@section('title', 'Edit Karyawan')

@section('content')
<div class="mb-4">
    <a href="{{ route('staff.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelola Karyawan
    </a>
    <h1 class="page-title mt-3 mb-1">Edit Karyawan</h1>
    <p class="text-muted mb-0">Perbarui informasi akun Staff. Kosongkan kata sandi jika tidak ingin menggantinya.</p>
</div>

<div class="soft-card p-3 p-md-4" style="max-width:760px">
    <form action="{{ route('staff.update', $staff) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Karyawan <span class="text-danger">*</span></label>
            <input id="name" type="text" name="name" maxlength="100" required
                   value="{{ old('name', $staff->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
            <input id="email" type="email" name="email" maxlength="100" required
                   value="{{ old('email', $staff->email) }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password Baru</label>
            <input id="password" type="password" name="password" autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror">
            <div class="form-text">Opsional, minimal 8 karakter. Biarkan kosong untuk mempertahankan password lama.</div>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   autocomplete="new-password" class="form-control">
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-sabana">
                <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
