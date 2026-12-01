<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ukatel-icon.png') }}">
    <title>UKATEL - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,500;6..72,600;6..72,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"IBM Plex Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['"Newsreader"', 'Georgia', 'serif'],
                        mono: ['"IBM Plex Mono"', 'ui-monospace', 'monospace'],
                    },
                    colors: {
                        sage: {
                            50: '#f5f7f4',
                            100: '#e6f2ec',
                            200: '#dce5de',
                            300: '#c2d3c8',
                            500: '#4f635a',
                            600: '#1b5e43',
                            700: '#144833',
                            900: '#172620',
                        },
                    },
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student-portal.css') }}">
</head>
<body class="login-page min-h-screen antialiased">
    <div class="grid min-h-screen lg:grid-cols-12">
        <!-- Left Editorial Panel -->
        <section class="login-editorial-panel flex flex-col justify-between p-8 sm:p-12 lg:col-span-5 lg:p-14">
            <div class="flex items-center gap-3.5">
                <div class="login-brand-mark flex h-16 w-16 items-center justify-center p-1">
                    <img src="{{ asset('images/logo-ukatel-icon.png') }}" alt="Logo UKATEL" width="56" height="56" fetchpriority="high" class="h-14 w-14 object-contain">
                </div>
                <div>
                    <p class="font-display text-lg font-semibold leading-tight text-sage-900">UKATEL</p>
                    <p class="text-xs font-medium text-sage-500">Unit Kesehatan Telkom</p>
                </div>
            </div>

            <div class="my-12 lg:my-0">
                <h1 class="login-headline text-3xl font-semibold text-sage-900 sm:text-4xl">
                    Catatan kesehatan sekolah yang tertib, cepat dicari, dan akurat.
                </h1>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-sage-500">
                    Mencatat kunjungan siswa, keluhan, alergi, pemberian obat, serta pemantauan stok harian dalam satu buku rekam medis digital.
                </p>
            </div>

            <p class="text-xs text-sage-500">
                UKS Lulu Sehat &bull; Layanan Kesehatan Sekolah
            </p>
        </section>

        <!-- Right Sign-In Form -->
        <main class="flex items-center justify-center p-6 sm:p-12 lg:col-span-7">
            <div class="w-full max-w-md">
                <div class="mb-6">
                    <div class="portal-tab-switcher">
                        <a href="{{ route('student.login') }}" class="portal-tab-item">Siswa</a>
                        <a href="{{ route('login') }}" class="portal-tab-item active">Petugas UKS</a>
                    </div>
                </div>

                <h2 class="font-display text-2xl font-semibold tracking-tight text-sage-900">Masuk sebagai Petugas UKS</h2>

                @if (session('success'))
                    <div role="status" data-auto-dismiss="2000" class="mt-5 rounded-md border border-emerald-300 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-900 transition-all duration-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div role="alert" data-auto-dismiss="2000" class="mt-5 rounded-md border border-amber-300 bg-amber-50 px-3.5 py-2.5 text-xs font-medium text-amber-900 transition-all duration-300">
                        {{ session('warning') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-md border border-red-300 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-900">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold text-sage-900">Email Petugas</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', 'admin@ukslulu.sch.id') }}"
                            required
                            autofocus
                            placeholder="nama@sekolah.sch.id"
                            class="login-input w-full px-3.5 py-2.5 text-sm text-sage-900"
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-semibold text-sage-900">Kata Sandi</label>
                        <div class="pwd-field-wrap">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                maxlength="50"
                                required
                                placeholder="Masukkan kata sandi"
                                class="login-input w-full py-2.5 pl-3.5 pr-11 text-sm text-sage-900"
                            >
                            <button type="button" id="togglePwdBtn" onclick="togglePassword()" aria-label="Tampilkan kata sandi" class="pwd-toggle-btn">
                                <svg id="pwdEyeOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg id="pwdEyeClosed" width="18" height="18" class="hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-submit-btn mt-2 w-full px-4 py-2.5 text-sm font-semibold text-white">
                        Masuk ke UKATEL
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.getElementById('togglePwdBtn');
            const eyeOpen = document.getElementById('pwdEyeOpen');
            const eyeClosed = document.getElementById('pwdEyeClosed');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', show);
            eyeClosed.classList.toggle('hidden', !show);
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        }

        document.querySelectorAll('[data-auto-dismiss]').forEach(function (el) {
            const delay = parseInt(el.getAttribute('data-auto-dismiss'), 10) || 2000;
            setTimeout(function () {
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                setTimeout(function () {
                    if (el.parentNode) el.remove();
                }, 300);
            }, delay);
        });
    </script>
</body>
</html>
