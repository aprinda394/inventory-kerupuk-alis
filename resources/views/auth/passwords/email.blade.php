<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Kata Sandi - Inventory Kerupuk Alis</title>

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

        .reset-card {
            width: 100%;
            max-width: 440px;
            padding: 36px;
            background: #18181b;
            border: 1px solid #303036;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
        }

        .reset-input {
            width: 100%;
            height: 48px;
            padding: 12px 15px;
            background: #09090b;
            border: 1px solid #303036;
            border-radius: 9px;
            color: #f4f4f5;
            outline: none;
            transition: 0.2s;
        }

        .reset-input:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.12);
        }

        .reset-input::placeholder {
            color: #71717a;
        }

        .reset-button {
            width: 100%;
            padding: 13px;
            background: #14b8a6;
            color: #09090b;
            font-size: 14px;
            font-weight: 700;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            transition: 0.2s;
        }

        .reset-button:hover {
            background: #0d9488;
        }

        .muted {
            color: #a1a1aa;
        }

        @media (max-width: 480px) {
            .reset-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 py-8">

    <main class="w-full max-w-md">

        <!-- LOGO DAN IDENTITAS -->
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

        <!-- CARD LUPA PASSWORD -->
        <div class="reset-card">

            <div class="mb-6">

                <h2 class="text-xl font-bold text-white">
                    Lupa Kata Sandi?
                </h2>

                <p class="mt-3 text-sm leading-relaxed muted">
                    Masukkan alamat email yang terdaftar pada sistem.
                    Kami akan mengirimkan tautan untuk mengatur ulang
                    kata sandi Anda.
                </p>

            </div>

            <!-- PESAN BERHASIL -->
            @if (session('status'))
                <div class="mb-5 rounded-xl p-4"
                     style="background:rgba(20,184,166,0.10);border:1px solid rgba(20,184,166,0.3);">
                    <p class="text-sm" style="color:#5eead4;">
                        {{ session('status') }}
                    </p>
                </div>
            @endif

            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="mb-5 rounded-xl p-4"
                     style="background:rgba(239,68,68,0.10);border:1px solid rgba(239,68,68,0.3);">
                    <ul class="list-disc pl-5 text-sm text-red-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM EMAIL -->
            <form
                method="POST"
                action="{{ route('password.email') }}"
                class="space-y-5"
            >
                @csrf

                <div>

                    <label
                        for="email"
                        class="mb-2 block text-sm font-medium text-gray-200"
                    >
                        Alamat Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="Masukkan email terdaftar"
                        class="reset-input"
                    >

                </div>

                <!-- TOMBOL KIRIM -->
                <button type="submit" class="reset-button">
                    Kirim Link Reset Password
                </button>

            </form>

            <!-- KEMBALI KE LOGIN -->
            <div class="mt-6 text-center">

                <a
                    href="{{ route('login') }}"
                    class="text-sm font-semibold hover:underline"
                    style="color:#5eead4;"
                >
                    &larr; Kembali ke Login
                </a>

            </div>

        </div>

        <!-- FOOTER -->
        <p class="mt-7 text-center text-xs muted">
            © {{ date('Y') }} Inventory Kerupuk Alis
            Curwangi Haurwangi
        </p>

    </main>

</body>
</html>
