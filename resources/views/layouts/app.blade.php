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
    @stack('styles')
</head>
<body class="min-h-screen antialiased">
    <div class="flex min-h-screen">
        
        <div id="sidebarBackdrop" class="fixed inset-0 z-30 hidden bg-sage-900/25 lg:hidden" onclick="closeSidebar()"></div>

       
        <aside id="sidebar" aria-label="Navigasi Utama" class="app-sidebar fixed inset-y-0 left-0 z-40 flex h-screen w-64 -translate-x-full flex-col transition-transform duration-150 lg:sticky lg:top-0 lg:translate-x-0">
           
            <div class="flex items-center gap-3 border-b border-sage-200 px-4 py-3.5">
                <img src="{{ asset('images/logo-ukatel-icon.png') }}" alt="Logo UKATEL" width="56" height="56" class="h-14 w-14 shrink-0 object-contain">
                <div class="min-w-0">
                    <p class="font-display text-lg font-semibold leading-tight tracking-tight text-sage-900">UKATEL</p>
                    <p class="truncate text-[11px] font-medium text-sage-500">Unit Kesehatan Telkom</p>
                </div>
            </div>

            
            <nav class="flex-1 space-y-1 overflow-y-auto px-3.5 py-5">
                <p class="px-3 pb-1.5 text-[11px] font-semibold tracking-wider text-sage-500 uppercase">Layanan</p>

                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    <span>Ringkasan</span>
                </a>

                <a href="{{ route('visits.index') }}" class="nav-link {{ request()->routeIs('visits.*') ? 'active' : '' }}">
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                    </svg>
                    <span>Kunjungan Siswa</span>
                </a>

                <p class="px-3 pt-5 pb-1.5 text-[11px] font-semibold tracking-wider text-sage-500 uppercase">Basis Data</p>

                <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    <span>Data Siswa</span>
                </a>

                <a href="{{ route('medicines.index') }}" class="nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}">
                    <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <span>Data Obat</span>
                </a>

            </nav>

            
            <div class="border-t border-sage-200 p-4">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-sage-100 text-xs font-bold text-sage-700">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-sage-900">{{ auth()->user()->name ?? 'Petugas UKS' }}</p>
                        <p class="truncate text-[11px] text-sage-500">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-1.5 rounded-md border border-sage-300 bg-white px-3 py-1.5 text-xs font-medium text-sage-800 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
         
            <header class="app-topbar sticky top-0 z-20 flex items-center justify-between px-4 py-3.5 lg:px-8">
                <div class="flex items-center gap-3">
                    <button id="sidebarToggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" onclick="toggleSidebar()" class="rounded-md border border-sage-300 p-2 text-sage-800 hover:bg-sage-50 lg:hidden">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-display text-xl font-semibold tracking-tight text-sage-900">@yield('page_title', 'Ringkasan')</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <time class="hidden text-xs font-medium text-sage-500 md:inline">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </time>
 
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-4 lg:p-8">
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
                        <p class="font-semibold">Mohon periksa kembali isian formulir:</p>
                        <ul class="mt-1 list-disc pl-5 text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-sage-200 bg-white px-6 py-3 text-xs text-sage-500">
                UKATEL &mdash; Unit Kesehatan Telkom ({{ date('Y') }})
            </footer>
        </div>
    </div>

    <!-- Bulk Detail Modal (dipakai bersama oleh semua halaman tabel) -->
    <div id="bulkDetailModal" class="bulk-modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="bulkModalTitle">
        <div class="bulk-modal-card">
            <div class="flex items-center justify-between border-b border-sage-200 px-5 py-3.5">
                <h3 id="bulkModalTitle" class="font-display text-lg font-semibold text-sage-900">Detail Data Terpilih</h3>
                <button type="button" id="bulkModalClose" aria-label="Tutup detail" class="rounded-md border border-sage-200 px-2.5 py-1 text-sm font-semibold text-sage-700 hover:bg-sage-50">&times;</button>
            </div>
            <div id="bulkModalBody" class="flex-1 space-y-3 overflow-y-auto p-5"></div>
            <div class="flex justify-end border-t border-sage-200 bg-sage-50 px-5 py-3">
                <button type="button" id="bulkModalCloseFooter" class="btn-soft text-xs">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Hidden Form untuk Bulk Delete -->
    <form id="bulkDeleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
        <div id="bulkDeleteInputs"></div>
    </form>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggle');
            const isHidden = sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', String(!isHidden));
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggle');
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'false');
                toggleBtn.focus();
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const backdrop = document.getElementById('sidebarBackdrop');
                if (backdrop && !backdrop.classList.contains('hidden')) {
                    closeSidebar();
                }
            }
        });

        // Smooth scroll-reveal observer untuk seluruh halaman
        (function () {
            const items = document.querySelectorAll('.reveal');
            if (!items.length) return;

            if (!('IntersectionObserver' in window)) {
                items.forEach(function (el) { el.classList.add('is-visible'); });
                return;
            }

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

            items.forEach(function (el) { observer.observe(el); });
        })();

        // Auto-dismiss notifikasi setelah 2 detik dengan fade-out halus
        (function () {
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

        // Bulk Selection Manager (Pilih beberapa untuk Lihat Detail & Hapus Massal)
        (function () {
            const container = document.querySelector('[data-bulk-table]');
            if (!container) return;

            const selectAll = container.querySelector('[data-bulk-select-all]');
            const checkboxes = Array.from(container.querySelectorAll('.bulk-row-checkbox'));
            const toggleBtn = container.querySelector('[data-bulk-toggle]');
            const bar = container.querySelector('[data-bulk-bar]');
            const countEl = container.querySelector('[data-bulk-count]');
            const detailBtn = container.querySelector('[data-bulk-detail]');
            const deleteBtn = container.querySelector('[data-bulk-delete]');
            const clearBtn = container.querySelector('[data-bulk-clear]');

            const modal = document.getElementById('bulkDetailModal');
            const modalTitle = document.getElementById('bulkModalTitle');
            const modalBody = document.getElementById('bulkModalBody');
            const closeBtn = document.getElementById('bulkModalClose');
            const closeFooterBtn = document.getElementById('bulkModalCloseFooter');
            const deleteForm = document.getElementById('bulkDeleteForm');
            const deleteInputs = document.getElementById('bulkDeleteInputs');

            const deleteUrl = container.getAttribute('data-bulk-delete-url');
            const itemLabel = container.getAttribute('data-bulk-label') || 'data';
            let isSelectMode = false;

            function getSelected() {
                return checkboxes.filter(function (cb) { return cb.checked; });
            }

            function syncUI() {
                const selected = getSelected();
                checkboxes.forEach(function (cb) {
                    const row = cb.closest('tr');
                    if (row) row.classList.toggle('is-selected-row', isSelectMode && cb.checked);
                });

                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && selected.length === checkboxes.length;
                    selectAll.indeterminate = selected.length > 0 && selected.length < checkboxes.length;
                }

                container.classList.toggle('is-select-mode', isSelectMode);

                if (bar) {
                    bar.classList.toggle('hidden', !isSelectMode);
                }
                if (toggleBtn) {
                    toggleBtn.classList.toggle('hidden', isSelectMode);
                }
                if (countEl) {
                    countEl.textContent = selected.length > 0
                        ? selected.length + ' ' + itemLabel + ' dipilih'
                        : 'Centang ' + itemLabel + ' yang ingin dilihat atau dihapus';
                }
                if (detailBtn) {
                    detailBtn.disabled = selected.length === 0;
                    detailBtn.classList.toggle('opacity-50', selected.length === 0);
                    detailBtn.classList.toggle('cursor-not-allowed', selected.length === 0);
                }
                if (deleteBtn) {
                    deleteBtn.disabled = selected.length === 0;
                    deleteBtn.classList.toggle('opacity-50', selected.length === 0);
                    deleteBtn.classList.toggle('cursor-not-allowed', selected.length === 0);
                }
            }

            function exitSelectMode() {
                isSelectMode = false;
                checkboxes.forEach(function (cb) { cb.checked = false; });
                syncUI();
            }

            function closeModal() {
                if (modal) modal.classList.add('hidden');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    isSelectMode = true;
                    syncUI();
                });
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(function (cb) { cb.checked = selectAll.checked; });
                    syncUI();
                });
            }

            checkboxes.forEach(function (cb) {
                cb.addEventListener('change', syncUI);
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', exitSelectMode);
            }

            if (detailBtn) {
                detailBtn.addEventListener('click', function () {
                    const selected = getSelected();
                    if (!selected.length) return;

                    modalTitle.textContent = 'Detail ' + selected.length + ' ' + itemLabel + ' terpilih';
                    modalBody.innerHTML = '';

                    selected.forEach(function (cb) {
                        let data = {};
                        try { data = JSON.parse(cb.getAttribute('data-detail') || '{}'); } catch (e) {}

                        const card = document.createElement('div');
                        card.className = 'rounded-lg border border-sage-200 bg-sage-50/50 p-4';

                        const header = document.createElement('div');
                        header.className = 'flex items-start justify-between gap-3 border-b border-sage-200 pb-2.5';
                        header.innerHTML =
                            '<div>' +
                                '<p class="text-sm font-bold text-sage-900"></p>' +
                                '<p class="text-xs text-sage-500"></p>' +
                            '</div>';
                        header.querySelector('p:first-child').textContent = data.title || '-';
                        header.querySelector('p:last-child').textContent = data.subtitle || '';

                        if (data.url) {
                            const link = document.createElement('a');
                            link.href = data.url;
                            link.className = 'shrink-0 rounded-md border border-sage-300 bg-white px-2.5 py-1 text-xs font-semibold text-sage-700 hover:bg-sage-100';
                            link.textContent = 'Buka Halaman';
                            header.appendChild(link);
                        }
                        card.appendChild(header);

                        const dl = document.createElement('dl');
                        dl.className = 'mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2 text-xs';
                        (data.fields || []).forEach(function (f) {
                            const item = document.createElement('div');
                            const dt = document.createElement('dt');
                            dt.className = 'font-semibold text-sage-500';
                            dt.textContent = f.label;
                            const dd = document.createElement('dd');
                            dd.className = 'mt-0.5 font-medium text-sage-900';
                            dd.textContent = f.value || '-';
                            item.appendChild(dt);
                            item.appendChild(dd);
                            dl.appendChild(item);
                        });
                        card.appendChild(dl);
                        modalBody.appendChild(card);
                    });

                    modal.classList.remove('hidden');
                });
            }

            if (deleteBtn && deleteUrl) {
                deleteBtn.addEventListener('click', function () {
                    const selected = getSelected();
                    if (!selected.length) return;
                    const msg = 'Yakin ingin menghapus ' + selected.length + ' ' + itemLabel + ' yang dipilih?';
                    if (!confirm(msg)) return;

                    deleteForm.action = deleteUrl;
                    deleteInputs.innerHTML = '';
                    selected.forEach(function (cb) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        deleteInputs.appendChild(input);
                    });
                    deleteForm.submit();
                });
            }

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (closeFooterBtn) closeFooterBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
                });
            }

            syncUI();
        })();
    </script>
    @stack('scripts')
</body>
</html>
