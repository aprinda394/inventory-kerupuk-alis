<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi - Inventory Kerupuk Alis</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #09090b;
            color: #f4f4f5;
            font-family: Arial, Helvetica, sans-serif;
        }

        .page-container {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .content-wrapper {
            width: 100%;
            max-width: 440px;
        }

        .header {
            margin-bottom: 30px;
            text-align: center;
        }

        .logo {
            display: block;
            width: auto;
            height: 68px;
            max-width: 130px;
            margin: 0 auto 18px;
            object-fit: contain;
        }

        .brand-title {
            color: #f4f4f5;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.4;
        }

        .brand-subtitle {
            margin-top: 8px;
            color: #14b8a6;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .3px;
        }

        .card {
            padding: 30px;
            border: 1px solid #303036;
            border-radius: 18px;
            background: #18181b;
        }

        .card-title {
            color: #f4f4f5;
            font-size: 21px;
            font-weight: 700;
        }

        .card-description {
            margin-top: 10px;
            margin-bottom: 25px;
            color: #a1a1aa;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: #e4e4e7;
            font-size: 13px;
            font-weight: 600;
        }

        .form-input {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #3f3f46;
            border-radius: 10px;
            outline: none;
            background: #09090b;
            color: #f4f4f5;
            font-size: 13px;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, .12);
        }

        .form-input::placeholder {
            color: #71717a;
        }

        .form-input:read-only {
            background: #222227;
            color: #a1a1aa;
            cursor: not-allowed;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper .form-input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: none;
            background: transparent;
            color: #a1a1aa;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .toggle-password:hover {
            color: #14b8a6;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        .submit-button {
            width: 100%;
            min-height: 48px;
            margin-top: 5px;
            border: none;
            border-radius: 10px;
            background: #14b8a6;
            color: #09090b;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit-button:hover {
            background: #0d9488;
            color: white;
        }

        .error-box {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #7f1d1d;
            border-radius: 10px;
            background: rgba(127, 29, 29, .15);
            color: #fca5a5;
            font-size: 13px;
            line-height: 1.7;
        }

        .error-box ul {
            padding-left: 18px;
            list-style: disc;
        }

        .back-link {
            display: block;
            margin-top: 24px;
            color: #5eead4;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
        }

        .back-link:hover {
            color: #14b8a6;
        }

        .footer {
            margin-top: 25px;
            color: #71717a;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .card {
                padding: 24px 20px;
            }

            .brand-title {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<div class="page-container">
    <div class="content-wrapper">

        <div class="header">
            <img
                src="{{ asset('images/logo-kerupuk-alis.jpeg') }}"
                alt="Logo Kerupuk Alis"
                class="logo"
            >

            <h1 class="brand-title">
                Inventory Kerupuk Alis Curwangi Haurwangi
            </h1>

            <p class="brand-subtitle">
                Quality Control & Inventory Monitoring
            </p>
        </div>

        <div class="card">

            <h2 class="card-title">
                Buat Kata Sandi Baru
            </h2>

            <p class="card-description">
                Silakan masukkan kata sandi baru untuk akun Anda.
                Pastikan kata sandi mudah diingat dan tetap aman.
            </p>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label for="email" class="form-label">
                        Alamat Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        required
                        readonly
                        autocomplete="email"
                        class="form-input"
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        Kata Sandi Baru
                    </label>

                    <div class="password-wrapper">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="form-input"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="toggle-password"
                            onclick="togglePasswordVisibility('password', 'togglePassword')"
                            title="Lihat kata sandi"
                            aria-label="Lihat kata sandi"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Kata Sandi Baru
                    </label>

                    <div class="password-wrapper">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi baru"
                            class="form-input"
                        >

                        <button
                            type="button"
                            id="togglePasswordConfirmation"
                            class="toggle-password"
                            onclick="togglePasswordVisibility('password_confirmation', 'togglePasswordConfirmation')"
                            title="Lihat kata sandi"
                            aria-label="Lihat kata sandi"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    Simpan Kata Sandi Baru
                </button>

            </form>

            <a href="{{ route('login') }}" class="back-link">
                &larr; Kembali ke Login
            </a>

        </div>

        <p class="footer">
            &copy; {{ date('Y') }} Inventory Kerupuk Alis Curwangi Haurwangi
        </p>

    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, buttonId) {
        const input = document.getElementById(inputId);
        const button = document.getElementById(buttonId);

        if (input.type === 'password') {
            input.type = 'text';

            button.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a14.7 14.7 0 0 1-3 3.8"/>
                    <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                </svg>
            `;

            button.title = 'Sembunyikan kata sandi';
            button.setAttribute('aria-label', 'Sembunyikan kata sandi');
        } else {
            input.type = 'password';

            button.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            `;

            button.title = 'Lihat kata sandi';
            button.setAttribute('aria-label', 'Lihat kata sandi');
        }
    }
</script>

</body>
</html>
