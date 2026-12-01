<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ukatel-icon.png') }}">
    <title>UKATEL - Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,500;6..72,600;6..72,700&display=swap" rel="stylesheet">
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
                            400: '#8fb3a0',
                            500: '#4a7c65',
                            600: '#1b5e43',
                            700: '#144833',
                            800: '#17382b',
                            900: '#172620',
                        },
                    },
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student-portal.css') }}">
    @stack('styles')
</head>
<body class="min-h-screen antialiased">
    <div class="flex min-h-screen flex-col">
        <!-- Fixed Topbar -->
        <header class="app-topbar sticky top-0 z-20 px-4 py-3 lg:px-8">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-4">
                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-ukatel-icon.png') }}" alt="Logo UKATEL" width="52" height="52" class="h-13 w-13 shrink-0 object-contain">
                    <div class="leading-tight">
                        <p class="font-display text-base font-semibold text-sage-900">UKATEL</p>
                        <p class="text-[11px] font-medium text-sage-500">Portal Siswa</p>
                    </div>
                </a>

                <nav class="flex items-center gap-1.5" aria-label="Menu Siswa">
                    <a href="{{ route('student.dashboard') }}" class="student-nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        Lapor Sakit
                    </a>
                    <a href="{{ route('student.medicines') }}" class="student-nav-link {{ request()->routeIs('student.medicines') ? 'active' : '' }}">
                        Daftar Obat
                    </a>
                </nav>

                <form method="POST" action="{{ route('student.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-sage-300 bg-white px-3 py-1.5 text-xs font-medium text-sage-800 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-6 lg:px-8">
            @if (session('success'))
                <div role="status" data-auto-dismiss="2000" class="mb-5 flex items-center justify-between gap-3 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 transition-all duration-300">
                    <span>{{ session('success') }}</span>
                    <button type="button" aria-label="Tutup pesan" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950">&times;</button>
                </div>
            @endif

            @if (session('warning'))
                <div role="alert" data-auto-dismiss="2000" class="mb-5 flex items-center justify-between gap-3 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900 transition-all duration-300">
                    <span>{{ session('warning') }}</span>
                    <button type="button" aria-label="Tutup pesan" onclick="this.parentElement.remove()" class="text-amber-700 hover:text-amber-950">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">
                    <ul class="list-disc pl-5 text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-sage-200 bg-white px-6 py-3 text-center text-xs text-sage-500">
            UKATEL &mdash; Unit Kesehatan Telkom ({{ date('Y') }})
        </footer>
    </div>

    <script>
        (function () {
            const items = document.querySelectorAll('.reveal');
            if (items.length) {
                if (!('IntersectionObserver' in window)) {
                    items.forEach(function (el) { el.classList.add('is-visible'); });
                } else {
                    const observer = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.08 });
                    items.forEach(function (el) { observer.observe(el); });
                }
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
        })();
    </script>
    @stack('scripts')
</body>
</html>
