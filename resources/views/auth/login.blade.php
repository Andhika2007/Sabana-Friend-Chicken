
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sabana Fried Chicken</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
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

        /* MAIN WRAPPER */

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
            background:
                radial-gradient(
                    circle at 10% 10%,
                    rgba(211, 90, 90, 0.08),
                    transparent 35%
                ),
                var(--sabana-cream);
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 65px rgba(75, 35, 35, 0.10);
        }

        /* LEFT BRANDING */

        .login-branding {
            background: var(--sabana-red);
            min-height: 620px;
            padding: 55px 45px;
            position: relative;
            overflow: hidden;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-logo {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand-logo:hover {
            color: white;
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
            border: 6px solid rgba(255,255,255,0.85);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            transform: rotate(-3deg);
            margin-top: 25px;
        }

        .branding-footer {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.75);
            position: relative;
            z-index: 2;
        }

        .branding-circle {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            border: 65px solid rgba(255,255,255,0.07);
            right: -180px;
            top: -150px;
        }

        .branding-circle-bottom {
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            left: -120px;
            bottom: -100px;
        }

        /* RIGHT LOGIN FORM */

        .login-form-wrapper {
            padding: 55px 60px;
            min-height: 620px;
            display: flex;
            align-items: center;
        }

        .login-form-content {
            width: 100%;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FFF0F0;
            color: var(--sabana-red-dark);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 9px 16px;
            border-radius: 50px;
            margin-bottom: 22px;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--sabana-dark);
        }

        .login-subtitle {
            color: #999;
            font-size: 0.87rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* FORM ELEMENTS */

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #444;
            margin-bottom: 10px;
        }

        .input-group {
            border: 1.5px solid #ececec;
            border-radius: 14px;
            overflow: hidden;
            transition: 0.3s;
            background: #fff;
        }

        .input-group:focus-within {
            border-color: var(--sabana-red);
            box-shadow: 0 0 0 4px rgba(211,90,90,0.09);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #aaa;
            padding: 0 17px;
            font-size: 1.1rem;
        }

        .form-control {
            border: none;
            padding: 15px 8px;
            font-size: 0.87rem;
            background: transparent;
        }

        .form-control:focus {
            box-shadow: none;
            background: transparent;
        }

        .form-control::placeholder {
            color: #bbb;
            font-size: 0.84rem;
        }

        .password-toggle {
            background: transparent;
            border: none;
            color: #aaa;
            padding: 0 18px;
            cursor: pointer;
            transition: 0.2s;
        }

        .password-toggle:hover {
            color: var(--sabana-red);
        }

        .form-check-input {
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--sabana-red);
            border-color: var(--sabana-red);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(211,90,90,0.15);
            border-color: var(--sabana-red);
        }

        .remember-label {
            color: #777;
            font-size: 0.83rem;
            cursor: pointer;
        }

        /* LOGIN BUTTON */

        .btn-login {
            background: var(--sabana-red);
            border: none;
            border-radius: 14px;
            padding: 15px;
            color: white;
            font-size: 0.92rem;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 7px 18px rgba(211,90,90,0.22);
        }

        .btn-login:hover {
            background: var(--sabana-red-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(211,90,90,0.30);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .back-home {
            color: #999;
            text-decoration: none;
            font-size: 0.83rem;
            font-weight: 500;
            transition: 0.2s;
        }

        .back-home:hover {
            color: var(--sabana-red);
        }

        /* ALERT */

        .alert {
            border: none;
            border-radius: 12px;
            font-size: 0.82rem;
            padding: 13px 15px;
        }

        /* ENTRANCE ANIMATIONS */

        @keyframes fadeZoomIn {
            from {
                opacity: 0;
                transform: scale(0.96);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-35px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(35px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container {
            animation: fadeZoomIn 0.7s ease-out both;
        }

        .login-branding {
            animation: slideInLeft 0.8s ease-out 0.15s both;
        }

        .login-form-content {
            animation: slideInRight 0.8s ease-out 0.25s both;
        }

        .branding-image {
            animation: fadeUp 0.8s ease-out 0.55s both;
        }

        .welcome-badge {
            animation: fadeUp 0.55s ease-out 0.45s both;
        }

        .login-title {
            animation: fadeUp 0.55s ease-out 0.55s both;
        }

        .login-subtitle {
            animation: fadeUp 0.55s ease-out 0.65s both;
        }

        .login-form-content form,
        .register-section,
        .back-home,
        .login-form-content > .text-center:last-child {
            animation: fadeUp 0.6s ease-out 0.75s both;
        }

        /* Kurangi animasi jika pengguna memilih reduced motion */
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
            .login-container {
                max-width: 550px;
                min-height: auto;
            }

            .login-branding {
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

            .login-form-wrapper {
                min-height: auto;
                padding: 45px 35px;
            }
        }

        @media (max-width: 576px) {
            .login-wrapper {
                padding: 15px;
            }

            .login-container {
                border-radius: 22px;
            }

            .login-form-wrapper {
                padding: 35px 25px;
            }

            .login-title {
                font-size: 1.7rem;
            }

            .login-subtitle {
                font-size: 0.82rem;
            }
        }
    </style>
</head>

<body>

    <main class="login-wrapper">

        <div class="login-container">

            <div class="row g-0 h-100">

                <!-- LEFT SIDE: BRANDING -->
                <div class="col-lg-6">

                    <div class="login-branding h-100">

                        <div class="branding-circle"></div>
                        <div class="branding-circle-bottom"></div>

                        <!-- LOGO -->
                        <a href="{{ route('home') }}" class="brand-logo">
                            Sabana<span>.</span>
                        </a>

                        <!-- BRANDING CONTENT -->
                        <div class="branding-content">

                            <h1 class="branding-title">
                                Selamat Datang<br>
                                di Sabana!
                            </h1>

                            <p class="branding-description">
                                Sistem pengelolaan operasional
                                Sabana Fried Chicken untuk membantu
                                mengelola transaksi penjualan,
                                persediaan bahan baku,
                                dan laporan secara praktis.
                            </p>

                            <img
                                src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=700&auto=format&fit=crop"
                                alt="Ayam Goreng Sabana"
                                class="branding-image">

                        </div>

                        <div class="branding-footer">
                            © {{ date('Y') }} Sabana Fried Chicken
                        </div>

                    </div>

                </div>


                <!-- RIGHT SIDE: LOGIN -->
                <div class="col-lg-6">

                    <div class="login-form-wrapper">

                        <div class="login-form-content">

                            <!-- BADGE -->
                            <div class="welcome-badge">
                                <i class="bi bi-shield-check"></i>
                                SISTEM MANAJEMEN SABANA
                            </div>

                            <!-- TITLE -->
                            <h2 class="login-title">
                                Masuk Akun
                            </h2>

                            <p class="login-subtitle">
                                Silakan masukkan email dan password
                                untuk mengakses dashboard Sabana.
                            </p>


                            <!-- SUCCESS MESSAGE -->
                            @if(session('success'))
                                <div class="alert alert-success d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif


                            <!-- ERROR MESSAGE -->
                            @if($errors->any())
                                <div class="alert alert-danger d-flex align-items-center gap-2">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>{{ $errors->first() }}</span>
                                </div>
                            @endif


                            <!-- LOGIN FORM -->
                            <form
                                action="{{ route('login.authenticate') }}"
                                method="POST">

                                @csrf

                                <!-- EMAIL -->
                                <div class="mb-4">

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
                                            placeholder="Masukkan alamat email"
                                            autocomplete="username"
                                            required
                                            autofocus>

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
                                            autocomplete="current-password"
                                            required>

                                        <button
                                            type="button"
                                            class="password-toggle"
                                            id="togglePassword"
                                            aria-label="Tampilkan password"
                                            aria-pressed="false">

                                            <i class="bi bi-eye" id="eyeIcon"></i>

                                        </button>

                                    </div>

                                </div>


                                <!-- REMEMBER ME -->
                                <div class="d-flex justify-content-between align-items-center mb-4">

                                    <div class="form-check">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="remember"
                                            value="1"
                                            id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>

                                        <label
                                            class="form-check-label remember-label"
                                            for="remember">
                                            Ingat saya
                                        </label>

                                    </div>

                                </div>


                                <!-- LOGIN BUTTON -->
                                <button
                                    type="submit"
                                    class="btn btn-login w-100 d-flex align-items-center justify-content-center gap-2">

                                    <span>Masuk ke Dashboard</span>
                                    <i class="bi bi-arrow-right"></i>

                                </button>

                            </form>


                            <!-- REGISTER SECTION -->
                            <div class="register-section text-center mt-4">

                                <p class="register-text mb-3">
                                    Belum punya akun?
                                </p>

                                <a href="{{ route('register') }}"
                                class="btn btn-register w-100 d-flex align-items-center justify-content-center gap-2">

                                    <i class="bi bi-person-plus"></i>
                                    <span>Daftar Sekarang</span>

                                </a>

                            </div>



                            <!-- BACK TO HOME -->
                            <div class="text-center mt-4">

                                <a href="{{ route('home') }}" class="back-home">

                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali ke Halaman Utama

                                </a>

                            </div>


                            <!-- FOOTER -->
                            <div class="text-center mt-5">

                                <small class="text-muted" style="font-size: 0.72rem;">
                                    © {{ date('Y') }} Sabana Fried Chicken
                                    <br>
                                    Dikembangkan oleh Kelompok 5 Sistem Informasi
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Show / Hide Password -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            togglePassword.addEventListener('click', function () {

                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';

                eyeIcon.classList.toggle('bi-eye', !isPassword);
                eyeIcon.classList.toggle('bi-eye-slash', isPassword);

                togglePassword.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );

                togglePassword.setAttribute(
                    'aria-pressed',
                    String(isPassword)
                );

            });

        });
    </script>

</body>
</html>
