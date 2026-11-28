<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Staff - Sabana Fried Chicken</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --sabana-red: #D35A5A;
            --sabana-red-dark: #B34545;
            --sabana-cream: #FDF8F5;
            --sabana-dark: #333333;
            --sabana-yellow: #F7D060;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--sabana-cream);
            color: var(--sabana-dark);
            min-height: 100vh;
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
            background:
                radial-gradient(circle at 10% 10%, rgba(211, 90, 90, 0.08), transparent 35%),
                var(--sabana-cream);
        }

        .register-container {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            background: #fff;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 65px rgba(75, 35, 35, 0.10);
            animation: fadeZoomIn 0.7s ease-out both;
        }

        /* LEFT BRANDING */
        .register-branding {
            background: var(--sabana-red);
            min-height: 650px;
            padding: 55px 45px;
            position: relative;
            overflow: hidden;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            animation: slideInLeft 0.8s ease-out 0.15s both;
        }

        .brand-logo {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand-logo:hover {
            color: #fff;
        }

        .brand-logo span {
            color: var(--sabana-yellow);
        }

        .branding-content {
            position: relative;
            z-index: 2;
        }

        .branding-title {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .branding-description {
            font-size: 0.95rem;
            line-height: 1.9;
            color: rgba(255, 255, 255, 0.88);
            max-width: 390px;
        }

        .branding-image {
            width: 100%;
            max-width: 330px;
            height: 220px;
            object-fit: cover;
            border-radius: 25px;
            border: 6px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            transform: rotate(-3deg);
            margin-top: 25px;
            animation: fadeUp 0.8s ease-out 0.55s both;
        }

        .branding-footer {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.75);
            position: relative;
            z-index: 2;
        }

        .branding-circle {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            border: 65px solid rgba(255, 255, 255, 0.07);
            right: -180px;
            top: -150px;
        }

        .branding-circle-bottom {
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            left: -120px;
            bottom: -100px;
        }

        /* RIGHT REGISTER FORM */
        .register-form-wrapper {
            padding: 45px 55px;
            min-height: 650px;
            display: flex;
            align-items: center;
        }

        .register-form-content {
            width: 100%;
            animation: slideInRight 0.8s ease-out 0.25s both;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FFF0F0;
            color: var(--sabana-red-dark);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 9px 16px;
            border-radius: 50px;
            margin-bottom: 18px;
            animation: fadeUp 0.55s ease-out 0.45s both;
        }

        .register-title {
            font-size: 1.9rem;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--sabana-dark);
            animation: fadeUp 0.55s ease-out 0.55s both;
        }

        .register-subtitle {
            color: #999;
            font-size: 0.84rem;
            line-height: 1.8;
            margin-bottom: 22px;
            animation: fadeUp 0.55s ease-out 0.65s both;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.82rem;
            color: #444;
            margin-bottom: 8px;
        }

        .input-group {
            border: 1.5px solid #ececec;
            border-radius: 13px;
            overflow: hidden;
            transition: 0.3s;
            background: #fff;
        }

        .input-group:focus-within {
            border-color: var(--sabana-red);
            box-shadow: 0 0 0 4px rgba(211, 90, 90, 0.09);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #aaa;
            padding: 0 15px;
            font-size: 1.05rem;
        }

        .form-control {
            border: none;
            padding: 12px 8px;
            font-size: 0.84rem;
            background: transparent;
        }

        .form-control:focus {
            box-shadow: none;
            background: transparent;
        }

        .form-control::placeholder {
            color: #bbb;
            font-size: 0.82rem;
        }

        .password-toggle {
            background: transparent;
            border: none;
            color: #aaa;
            padding: 0 16px;
            cursor: pointer;
            transition: 0.2s;
        }

        .password-toggle:hover {
            color: var(--sabana-red);
        }

        .btn-register {
            background: var(--sabana-red);
            border: none;
            border-radius: 14px;
            padding: 14px;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 7px 18px rgba(211, 90, 90, 0.22);
        }

        .btn-register:hover {
            background: var(--sabana-red-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(211, 90, 90, 0.30);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-back {
            background: #f5f5f5;
            border: 1px solid #ededed;
            border-radius: 14px;
            padding: 12px;
            color: #777;
            font-size: 0.86rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #ededed;
            color: #444;
        }

        .alert {
            border: none;
            border-radius: 12px;
            font-size: 0.78rem;
            padding: 12px 15px;
        }

        /* ENTRANCE ANIMATIONS */
        @keyframes fadeZoomIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-35px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(35px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .register-form-content form,
        .register-form-content > .text-center {
            animation: fadeUp 0.6s ease-out 0.75s both;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .register-container {
                max-width: 550px;
                min-height: auto;
            }

            .register-branding {
                min-height: auto;
                padding: 25px 30px;
            }

            .branding-content,
            .branding-footer,
            .branding-circle-bottom {
                display: none;
            }

            .brand-logo {
                font-size: 1.6rem;
            }

            .register-form-wrapper {
                min-height: auto;
                padding: 40px 35px;
            }
        }

        @media (max-width: 576px) {
            .register-wrapper {
                padding: 15px;
            }

            .register-container {
                border-radius: 22px;
            }

            .register-form-wrapper {
                padding: 32px 24px;
            }

            .register-title {
                font-size: 1.65rem;
            }
        }
    </style>
</head>

<body>
<main class="register-wrapper">
    <div class="register-container">
        <div class="row g-0 h-100">

            <!-- LEFT SIDE: BRANDING -->
            <div class="col-lg-6">
                <section class="register-branding h-100">
                    <div class="branding-circle"></div>
                    <div class="branding-circle-bottom"></div>

                    <a href="{{ route('dashboard') }}" class="brand-logo">
                        Sabana<span>.</span>
                    </a>

                    <div class="branding-content">
                        <h1 class="branding-title">
                            Bergabung<br>
                            Bersama Sabana!
                        </h1>

                        <p class="branding-description">
                            Buat akun staff untuk mulai menggunakan sistem
                            pengelolaan operasional Sabana Fried Chicken.
                            Kelola aktivitas dan kebutuhan operasional
                            dengan lebih praktis.
                        </p>

                        <img
                            src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=700&auto=format&fit=crop"
                            alt="Ayam goreng"
                            class="branding-image">
                    </div>

                    <div class="branding-footer">
                        © {{ date('Y') }} Sabana Fried Chicken
                    </div>
                </section>
            </div>

            <!-- RIGHT SIDE: REGISTER FORM -->
            <div class="col-lg-6">
                <section class="register-form-wrapper">
                    <div class="register-form-content">

                        <div class="welcome-badge">
                            <i class="bi bi-person-plus-fill"></i>
                            REGISTRASI STAFF SABANA
                        </div>

                        <h2 class="register-title">Tambah Akun Staff</h2>

                        <p class="register-subtitle">
                            Lengkapi data berikut untuk membuat akun staff baru.
                        </p>

                        @if($errors->any())
                            <div class="alert alert-danger d-flex gap-2 align-items-start">
                                <i class="bi bi-exclamation-circle-fill mt-1"></i>
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.store') }}" method="POST">
                            @csrf

                            <!-- NAME -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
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
                                <label for="email" class="form-label">Email</label>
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
                                        placeholder="Masukkan alamat email"
                                        autocomplete="email"
                                        required>
                                </div>
                            </div>

                            <!-- PASSWORD -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                        required>
                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="password"
                                        aria-label="Tampilkan password"
                                        aria-pressed="false">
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
                                        aria-label="Tampilkan konfirmasi password"
                                        aria-pressed="false">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit"
                                    class="btn btn-register w-100 d-flex align-items-center justify-content-center gap-2">
                                <span>Buat Akun Staff</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>

                            <a href="{{ route('dashboard') }}"
                               class="btn btn-back w-100 mt-2 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-arrow-left"></i>
                                <span>Kembali ke Dashboard</span>
                            </a>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted" style="font-size: 0.72rem;">
                                © {{ date('Y') }} Sabana Fried Chicken
                                <br>
                                Dikembangkan oleh Kelompok 5 Sistem Informasi
                            </small>
                        </div>

                    </div>
                </section>
            </div>

        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.target);
                const icon = button.querySelector('i');
                const showPassword = input.type === 'password';

                input.type = showPassword ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !showPassword);
                icon.classList.toggle('bi-eye-slash', showPassword);

                button.setAttribute(
                    'aria-pressed',
                    String(showPassword)
                );
                button.setAttribute(
                    'aria-label',
                    showPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    });
</script>
</body>
</html>
