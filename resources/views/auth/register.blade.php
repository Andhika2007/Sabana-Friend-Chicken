
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Staff - Sabana Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card shadow border-0" style="width: 450px;">

        <div class="card-body p-4">

            <h3 class="fw-bold text-center">
                Tambah Akun Staff
            </h3>

            <p class="text-muted text-center mb-4">
                Sabana Fried Chicken
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimal 8 karakter"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100">
                    Buat Akun Staff
                </button>

                <a href="{{ route('dashboard') }}"
                   class="btn btn-secondary w-100 mt-2">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
