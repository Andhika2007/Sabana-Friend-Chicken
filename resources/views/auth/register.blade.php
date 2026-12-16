
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Staff - Sabana Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sabana-red: #D35A5A;
            --sabana-dark: #B34545;
            --sabana-bg: #F8F7F6;
            --sabana-text: #333333;
            --sabana-muted: #888888;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--sabana-bg);
            color: var(--sabana-text);
            min-height: 100vh;
        }

        .register-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 510px;
            background: #fff;
            border-radius: 18px;
            padding: 38px 42px;
            border: 1px solid #eeeeee;
            border-top: 4px solid var(--sabana-red);
            box-shadow: 0 12px 40px rgba(0,0,0,0.045);
            animation: fadeUp .55s ease both;
        }

        /* BRAND */
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #fff0f0;
            color: var(--sabana-red);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .brand-name span {
            color: var(--sabana-red);
        }

        .brand-caption {
            font-size: 10px;
            color: var(--sabana-muted);
            margin: 1px 0 0;
        }

        /* HEADING */
        .form-heading {
            margin-bottom: 27px;
        }

        .form-heading h1 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-heading p {
            font-size: 12px;
            color: var(--sabana-muted);
            margin: 0;
            line-height: 1.7;
        }

        /* FORM */
        .form-label {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        .input-group {
            border: 1px solid #e9e9e9;
            border-radius: 10px;
            overflow: hidden;
            transition: .25s ease;
            background: #fff;
        }

        .input-group:focus-within {
            border-color: var(--sabana-red);
            box-shadow: 0 0 0 3px rgba(211,90,90,.08);
        }

        .input-group-text {
            background: #fff;
            border: none;
            color: #aaa;
            padding-left: 14px;
            font-size: 15px;
        }

        .form-control {
            border: none;
            box-shadow: none !important;
            font-size: 12px;
            padding: 12px 10px;
        }

        .form-control::placeholder {
            color: #b8b8b8;
            font-size: 11px;
        }

        .password-toggle {
            border: none;
            background: #fff;
            color: #999;
            padding: 0 14px;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: var(--sabana-red);
        }

        /* BUTTON */
        .btn-submit {
            width: 100%;
            background: var(--sabana-red);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 12px;
            font-weight: 600;
            transition: .25s ease;
        }

        .btn-submit:hover {
            background: var(--sabana-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(211,90,90,.2);
        }

        .btn-back {
            display: block;
            text-align: center;
            color: #777;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            margin-top: 17px;
            transition: .2s;
        }

        .btn-back:hover {
            color: var(--sabana-red);
        }

        /* ALERT */
        .alert {
            font-size: 11px;
            border-radius: 9px;
        }

        /* FOOTER */
        .form-footer {
            border-top: 1px solid #f0f0f0;
            margin-top: 25px;
            padding-top: 17px;
            text-align: center;
            font-size: 10px;
            color: #aaa;
        }

        /* ANIMATION */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 576px) {
            .register-page {
                padding: 18px 14px;
            }

            .register-card {
                padding: 28px 23px;
                border-radius: 14px;
            }

            .form-heading h1 {
                font-size: 21px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<main class="register-page">

    <div class="register-card">

        <!-- BRAND -->
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-shop"></i>
            </div>

            <div>
                <h2 class="brand-name">Sabana<span>.</span></h2>
                <p class="brand-caption">Fried Chicken Management System</p>
            </div>
        </div>

        <!-- HEADING -->
        <div class="form-heading">
            <h1>Tambah Akun Staff</h1>
            <p>
                Masukkan informasi berikut untuk membuat akun
                staff baru pada sistem Sabana.
            </p>
        </div>

        <!-- VALIDATION ERROR -->
        @if($errors->any())
            <div class="alert alert-danger">
                <div class="d-flex gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        <strong>Terjadi kesalahan</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- NAME -->
            <div class="mb-3">
                <label for="name" class="form-label">
                    Nama Lengkap
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    Alamat Email
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        autocomplete="email"
                        required>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    Password
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="new-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="password"
                        aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <!-- PASSWORD CONFIRMATION -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Password
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-shield-lock"></i>
                    </span>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="password_confirmation"
                        aria-label="Tampilkan konfirmasi password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <!-- SUBMIT -->
            <button type="submit" class="btn-submit">
                <i class="bi bi-person-plus me-1"></i>
                Buat Akun Staff
            </button>

            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Dashboard
            </a>

        </form>

        <!-- FOOTER -->
        <div class="form-footer">
            © {{ date('Y') }} Sabana Fried Chicken
            <br>
            Sistem Informasi Manajemen Sabana
        </div>

    </div>

</main>

<script>
    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function () {

            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !show);
            icon.classList.toggle('bi-eye-slash', show);

            this.setAttribute(
                'aria-label',
                show ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    });
</script>

</body>
</html>
