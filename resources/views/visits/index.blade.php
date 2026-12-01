@extends('layouts.app')

@section('title', 'Kunjungan Siswa')
@section('page_title', 'Data Kunjungan UKS')
@section('page_subtitle', 'Catat keluhan siswa, obat yang diberikan, waktu kunjungan, serta ekspor laporan PDF/Excel')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visits.css') }}">
@endpush

@section('content')
    <div class="soft-card reveal p-5" data-bulk-table data-bulk-delete-url="{{ route('visits.bulk-destroy') }}" data-bulk-label="kunjungan">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-bold text-sage-900">Riwayat Kunjungan Siswa</h3>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-bulk-toggle class="btn-soft text-xs">Pilih Beberapa</button>
                <a href="{{ route('visits.export.pdf', request()->query()) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <span>Export PDF</span>
                </a>
                <a href="{{ route('visits.export.excel', request()->query()) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Export Excel</span>
                </a>
                <a href="{{ route('visits.create') }}" class="btn-primary text-xs">
                    <span>+ Catat Kunjungan</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('visits.index') }}" class="visit-filter-bar mt-4 grid grid-cols-1 gap-3 p-4 md:grid-cols-12">
            <div class="md:col-span-4">
                <label class="mb-1 block text-[11px] font-semibold text-sage-600 uppercase">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, NIS, kelas, atau keluhan..." class="form-input">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-[11px] font-semibold text-sage-600 uppercase">Obat</label>
                <select name="medicine_id" class="form-input">
                    <option value="">Semua Obat</option>
                    @foreach ($medicines as $med)
                        <option value="{{ $med->code }}" @selected((string) request('medicine_id') === (string) $med->code)>{{ $med->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-[11px] font-semibold text-sage-600 uppercase">Status</label>
                <select name="status" class="form-input">
                    <option value="">Semua Status</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    <option value="dirawat" @selected(request('status') === 'dirawat')>Istirahat</option>
                    <option value="dirujuk" @selected(request('status') === 'dirujuk')>Dirujuk</option>
                </select>
            </div>
            <div class="md:col-span-4">
                <label class="mb-1 block text-[11px] font-semibold text-sage-600 uppercase">Tanggal Kunjungan</label>
                <div class="drp-wrapper" id="dateRangePicker">
                    <input type="hidden" name="date_from" id="drpFromInput" value="{{ request('date_from') }}">
                    <input type="hidden" name="date_to" id="drpToInput" value="{{ request('date_to') }}">

                    <button type="button" id="drpTrigger" class="drp-trigger" aria-expanded="false" aria-haspopup="dialog">
                        <span class="flex min-w-0 items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                            <span id="drpDisplayText" class="truncate text-sage-500">Pilih rentang tanggal</span>
                        </span>
                        <svg class="h-4 w-4 shrink-0 text-sage-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <!-- Single-Month Popover Calendar -->
                    <div id="drpPopover" class="drp-popover" role="dialog" aria-label="Pilih rentang tanggal kunjungan">
                        <div class="drp-summary">
                            <div>
                                <div class="drp-summary-label">Dari Tanggal</div>
                                <div id="drpSummaryStart" class="drp-summary-val">-</div>
                            </div>
                            <div>
                                <div class="drp-summary-label">Sampai Tanggal</div>
                                <div id="drpSummaryEnd" class="drp-summary-val">-</div>
                            </div>
                        </div>

                        <div class="drp-nav">
                            <button type="button" id="drpPrevMonth" class="drp-nav-btn" aria-label="Bulan sebelumnya">&lsaquo;</button>
                            <span id="drpMonthTitle" class="drp-month-title"></span>
                            <button type="button" id="drpNextMonth" class="drp-nav-btn" aria-label="Bulan berikutnya">&rsaquo;</button>
                        </div>

                        <div class="drp-weekdays">
                            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                        </div>

                        <div id="drpDaysGrid" class="drp-days"></div>

                        <div class="drp-footer">
                            <button type="button" id="drpClearBtn" class="text-xs font-semibold text-sage-500 hover:text-red-700">Hapus Tanggal</button>
                            <button type="button" id="drpDoneBtn" class="btn-primary px-3 py-1.5 text-xs">Selesai</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2 md:col-span-12">
                <a href="{{ route('visits.index') }}" class="btn-soft text-xs">Reset Filter</a>
                <button type="submit" class="btn-primary text-xs">Terapkan Pencarian &amp; Filter</button>
            </div>
        </form>

        <!-- Bulk Action Bar -->
        <div data-bulk-bar class="bulk-action-bar hidden">
            <span data-bulk-count class="text-xs font-bold text-sage-900">0 kunjungan dipilih</span>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-bulk-detail class="btn-soft px-3 py-1.5 text-xs">Lihat Detail</button>
                <button type="button" data-bulk-delete class="rounded-md border border-red-300 bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">Hapus Terpilih</button>
                <button type="button" data-bulk-clear class="text-xs font-medium text-sage-600 hover:underline">Batal</button>
            </div>
        </div>

        <!-- Table -->
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-sage-200 bg-sage-50/70 text-xs font-bold text-sage-700 uppercase">
                        <th class="bulk-col w-10 rounded-l-xl px-3 py-3 text-center">
                            <input type="checkbox" data-bulk-select-all aria-label="Pilih semua kunjungan" class="bulk-checkbox">
                        </th>
                        <th class="px-4 py-3">Waktu Kunjungan</th>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Keluhan & Diagnosa</th>
                        <th class="px-4 py-3">Obat</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="rounded-r-xl px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse ($visits as $visit)
                        @php
                            $visitDetail = [
                                'title' => $visit->student->name ?? '-',
                                'subtitle' => ($visit->student->class_name ?? '-') . ' • ' . $visit->visited_at->format('d/m/Y H:i') . ' WIB',
                                'url' => route('visits.show', $visit),
                                'fields' => [
                                    ['label' => 'Status', 'value' => $visit->status_label],
                                    ['label' => 'Diagnosa', 'value' => $visit->diagnosis ?: '-'],
                                    ['label' => 'Keluhan', 'value' => $visit->complaint],
                                    ['label' => 'Obat', 'value' => $visit->medicine ? ($visit->medicine->name . ' (' . $visit->medicine_qty . ' ' . $visit->medicine->unit . ')') : 'Tanpa obat'],
                                    ['label' => 'Tindakan UKS', 'value' => $visit->action_taken ?: '-'],
                                ],
                            ];
                        @endphp
                        <tr class="hover:bg-sage-50/50">
                            <td class="bulk-col px-3 py-3.5 text-center">
                                <input type="checkbox" value="{{ $visit->id }}" data-detail='@json($visitDetail)' aria-label="Pilih kunjungan {{ $visit->student->name ?? '' }}" class="bulk-checkbox bulk-row-checkbox">
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <p class="font-bold text-sage-900">{{ $visit->visited_at->format('d/m/Y') }}</p>
                                <p class="text-xs text-sage-600">{{ $visit->visited_at->format('H:i') }} WIB</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <a href="{{ route('students.show', $visit->student) }}" class="font-bold text-sage-900 hover:text-sage-600">{{ $visit->student->name ?? '-' }}</a>
                                <p class="text-xs text-sage-600">{{ $visit->student->class_name ?? '-' }} &bull; NIS {{ $visit->student->nis ?? '-' }}</p>
                            </td>
                            <td class="max-w-xs px-4 py-3.5">
                                <p class="text-xs font-medium text-sage-800">{{ \Illuminate\Support\Str::limit($visit->complaint, 70) }}</p>
                                @if ($visit->diagnosis)
                                    <p class="mt-0.5 text-[11px] font-bold text-sage-600">Diagnosa: {{ $visit->diagnosis }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if ($visit->medicine)
                                    <p class="font-bold text-sage-900">{{ $visit->medicine->name }} <span class="text-emerald-700">({{ $visit->medicine_qty }} {{ $visit->medicine->unit }})</span></p>
                                @else
                                    <span class="text-sage-400">Tanpa obat</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($visit->status === 'selesai')
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">Selesai</span>
                                @elseif ($visit->status === 'dirawat')
                                    <span class="inline-flex rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-bold text-sky-700">Istirahat di UKS</span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">Dirujuk</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('visits.show', $visit) }}" class="rounded-lg bg-sage-100 px-2.5 py-1.5 text-xs font-semibold text-sage-800 hover:bg-sage-200">Detail</a>
                                    <a href="{{ route('visits.edit', $visit) }}" class="rounded-lg bg-amber-100 px-2.5 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>
                                    <form method="POST" action="{{ route('visits.destroy', $visit) }}" onsubmit="return confirm('Hapus kunjungan ini? Stok obat yang diberikan akan dikembalikan otomatis.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-100 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-sage-500">Data kunjungan siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $visits->links() }}
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const wrapper = document.getElementById('dateRangePicker');
        if (!wrapper) return;

        const fromInput = document.getElementById('drpFromInput');
        const toInput = document.getElementById('drpToInput');
        const trigger = document.getElementById('drpTrigger');
        const displayText = document.getElementById('drpDisplayText');
        const popover = document.getElementById('drpPopover');
        const summaryStart = document.getElementById('drpSummaryStart');
        const summaryEnd = document.getElementById('drpSummaryEnd');
        const monthTitle = document.getElementById('drpMonthTitle');
        const daysGrid = document.getElementById('drpDaysGrid');
        const prevBtn = document.getElementById('drpPrevMonth');
        const nextBtn = document.getElementById('drpNextMonth');
        const clearBtn = document.getElementById('drpClearBtn');
        const doneBtn = document.getElementById('drpDoneBtn');

        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const shortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function parseIso(str) {
            if (!str) return null;
            const p = str.split('-').map(Number);
            if (p.length !== 3 || p.some(isNaN)) return null;
            return new Date(p[0], p[1] - 1, p[2]);
        }

        function toIso(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return y + '-' + m + '-' + day;
        }

        function formatDisplay(d) {
            return String(d.getDate()).padStart(2, '0') + ' ' + shortMonths[d.getMonth()] + ' ' + d.getFullYear();
        }

        function sameDay(a, b) {
            return a && b && a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
        }

        let startDate = parseIso(fromInput.value);
        let endDate = parseIso(toInput.value);
        let hoverDate = null;

        const baseDate = startDate || new Date();
        let viewYear = baseDate.getFullYear();
        let viewMonth = baseDate.getMonth();
        const today = new Date();

        function syncInputsAndText() {
            fromInput.value = startDate ? toIso(startDate) : '';
            toInput.value = endDate ? toIso(endDate) : (startDate ? toIso(startDate) : '');

            summaryStart.textContent = startDate ? formatDisplay(startDate) : '-';
            summaryEnd.textContent = endDate ? formatDisplay(endDate) : (startDate ? formatDisplay(startDate) : '-');

            if (startDate && endDate && !sameDay(startDate, endDate)) {
                displayText.textContent = formatDisplay(startDate) + ' - ' + formatDisplay(endDate);
                displayText.classList.remove('text-sage-500');
                displayText.classList.add('text-sage-900', 'font-medium');
            } else if (startDate) {
                displayText.textContent = formatDisplay(startDate);
                displayText.classList.remove('text-sage-500');
                displayText.classList.add('text-sage-900', 'font-medium');
            } else {
                displayText.textContent = 'Pilih rentang tanggal';
                displayText.classList.add('text-sage-500');
                displayText.classList.remove('text-sage-900', 'font-medium');
            }
        }

        function updateDayClasses() {
            const buttons = daysGrid.querySelectorAll('button.drp-day');
            const previewEnd = endDate || (startDate && hoverDate && hoverDate >= startDate ? hoverDate : null);

            buttons.forEach(function (btn) {
                const cellDate = parseIso(btn.dataset.iso);
                btn.classList.remove('is-start', 'is-end', 'is-in-range');

                if (!cellDate || !startDate) return;

                if (sameDay(cellDate, startDate)) {
                    btn.classList.add('is-start');
                    if (!previewEnd || sameDay(startDate, previewEnd)) {
                        btn.classList.add('is-end');
                    }
                } else if (previewEnd && sameDay(cellDate, previewEnd)) {
                    btn.classList.add('is-end');
                } else if (previewEnd && cellDate > startDate && cellDate < previewEnd) {
                    btn.classList.add('is-in-range');
                }
            });
        }

        function renderCalendar() {
            monthTitle.textContent = monthNames[viewMonth] + ' ' + viewYear;
            daysGrid.innerHTML = '';

            const firstDay = new Date(viewYear, viewMonth, 1);
            // Senin = 0 .. Minggu = 6
            const startOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

            for (let i = 0; i < startOffset; i++) {
                const empty = document.createElement('span');
                empty.className = 'drp-day is-empty';
                daysGrid.appendChild(empty);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const cellDate = new Date(viewYear, viewMonth, day);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = String(day);
                btn.dataset.iso = toIso(cellDate);
                btn.className = 'drp-day';

                if (cellDate.getDay() === 0) btn.classList.add('is-sunday');
                if (sameDay(cellDate, today)) btn.classList.add('is-today');

                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (!startDate || (startDate && endDate)) {
                        startDate = cellDate;
                        endDate = null;
                    } else if (cellDate < startDate) {
                        endDate = startDate;
                        startDate = cellDate;
                    } else {
                        endDate = cellDate;
                    }
                    hoverDate = null;
                    syncInputsAndText();
                    updateDayClasses();
                });

                btn.addEventListener('mouseenter', function () {
                    if (startDate && !endDate) {
                        hoverDate = cellDate;
                        updateDayClasses();
                    }
                });

                daysGrid.appendChild(btn);
            }

            updateDayClasses();
        }

        daysGrid.addEventListener('mouseleave', function () {
            if (startDate && !endDate && hoverDate) {
                hoverDate = null;
                updateDayClasses();
            }
        });

        function openPopover() {
            popover.classList.add('is-open');
            trigger.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            renderCalendar();
        }

        function closePopover() {
            popover.classList.remove('is-open');
            trigger.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
        }

        popover.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            if (popover.classList.contains('is-open')) {
                closePopover();
            } else {
                openPopover();
            }
        });

        prevBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            viewMonth--;
            if (viewMonth < 0) {
                viewMonth = 11;
                viewYear--;
            }
            renderCalendar();
        });

        nextBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            viewMonth++;
            if (viewMonth > 11) {
                viewMonth = 0;
                viewYear++;
            }
            renderCalendar();
        });

        clearBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            startDate = null;
            endDate = null;
            hoverDate = null;
            syncInputsAndText();
            renderCalendar();
        });

        doneBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            syncInputsAndText();
            closePopover();
            const form = wrapper.closest('form');
            if (form) form.submit();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && popover.classList.contains('is-open')) {
                closePopover();
                trigger.focus();
            }
        });

        syncInputsAndText();
        renderCalendar();
    })();
</script>
@endpush
