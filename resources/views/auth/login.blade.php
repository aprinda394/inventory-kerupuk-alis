<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory Kerupuk Alis</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #202027 0%, #09090b 60%);
            color: #f4f4f5;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 38px;
            background: #18181b;
            border: 1px solid #303036;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
        }

        .login-input {
            display: block;
            width: 100%;
            height: 48px;
            padding: 13px 45px 13px 15px;
            background: #09090b;
            border: 1px solid #303036;
            border-radius: 9px;
            color: #f4f4f5;
            outline: none;
            transition: 0.2s;
        }

        .login-input:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.12);
        }

        .login-input::placeholder {
            color: #71717a;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            width: 24px;
            height: 24px;
            border: none;
            background: transparent;
            color: #a1a1aa;
            cursor: pointer;
            z-index: 2;
        }

        .toggle-password:hover {
            color: #5eead4;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            background: #14b8a6;
            color: #09090b;
            font-weight: 700;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #0d9488;
        }

        .muted {
            color: #a1a1aa;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 py-8">

    <main class="login-card">

        <!-- LOGO -->
        <div class="flex flex-col items-center justify-center text-center mb-8">
            <img
                src="{{ asset('images/logo-kerupuk-alis.jpeg') }}"
                alt="Logo Kerupuk Alis"
                style="display:block;width:112px;height:112px;object-fit:contain;margin:0 auto 20px;background:transparent;border:0;box-shadow:none;"
            >

            <h1 class="text-2xl font-bold text-white">
                Inventory Kerupuk Alis
            </h1>

            <p class="text-sm muted mt-2">
                Curwangi Haurwangi
            </p>
        </div>

        <!-- JUDUL LOGIN -->
        <div class="text-center mb-7">
            <h2 class="text-xl font-semibold text-white">
                Selamat Datang
            </h2>

            <p class="text-sm muted mt-2 leading-relaxed">
                Silakan masuk untuk mengakses sistem pengelolaan
                persediaan dan produksi.
            </p>
        </div>

        <!-- ERROR -->
        @if ($errors->any())
            <div class="mb-5 p-3 rounded-lg text-sm"
                 style="background:rgba(239,68,68,0.10);border:1px solid rgba(239,68,68,0.3);color:#fca5a5;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <!-- EMAIL -->
            <div class="mb-5">
                <label for="email"
                       class="block text-sm font-medium text-gray-200 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="login-input"
                    placeholder="Masukkan email"
                    autocomplete="username"
                    required
                    autofocus
                >

                @error('email')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="mb-5">
                <label for="password"
                       class="block text-sm font-medium text-gray-200 mb-2">
                    Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <!-- IKON MATA DI DALAM KOLOM PASSWORD -->
                    <button
                        type="button"
                        id="togglePassword"
                        class="toggle-password"
                        aria-label="Tampilkan password"
                    >
                        <svg id="eyeIcon"
                             xmlns="http://www.w3.org/2000/svg"
                             width="21"
                             height="21"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                        <svg id="eyeOffIcon"
                             xmlns="http://www.w3.org/2000/svg"
                             width="21"
                             height="21"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             style="display:none;">
                            <path d="m3 3 18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-4 4.8"/>
                            <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7c1.3 0 2.5-.3 3.6-.8"/>
                        </svg>
                    </button>

                </div>

                @error('password')
                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- INGAT SAYA -->
            <div class="flex items-center justify-between gap-3 mb-7">
                <label class="flex items-center gap-2 text-sm muted cursor-pointer">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        style="accent-color:#14b8a6;"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    Ingat saya
                </label>

                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-semibold hover:underline"
                    style="color:#5eead4;"
                >
                    Lupa Kata Sandi?
                </a>
            </div>

            <!-- TOMBOL MASUK -->
            <button type="submit" class="login-button">
                Masuk ke Sistem
            </button>

        </form>

        <!-- FOOTER -->
        <div class="text-center mt-8 pt-5"
             style="border-top:1px solid #303036;">
            <p class="text-xs muted">
                © {{ date('Y') }} Inventory Kerupuk Alis
                Curwangi Haurwangi
            </p>
        </div>

    </main>

    <!-- JAVASCRIPT IKON MATA -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            toggleButton.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';

                passwordInput.type = isHidden ? 'text' : 'password';

                eyeIcon.style.display = isHidden ? 'none' : 'block';
                eyeOffIcon.style.display = isHidden ? 'block' : 'none';

                toggleButton.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    </script>

</body>
</html>
