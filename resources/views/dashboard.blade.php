@extends('layouts.app')

@section('title', 'Ringkasan UKS')
@section('page_title', 'Ringkasan Operasional UKS')
@section('page_subtitle', 'Pantau siswa yang sedang beristirahat, stok obat kritis, dan statistik kunjungan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
    @php
        $maxChartVal = max(1, (int) collect($chartValues)->max());
        $totalWeekVisits = (int) collect($chartValues)->sum();
    @endphp

    <section class="ops-hero reveal grid grid-cols-1 lg:grid-cols-12">
        <div class="ops-hero-lead flex flex-col justify-between p-6 lg:col-span-7 lg:p-7">
            <div>
                <p class="text-xs font-semibold tracking-wider text-sage-500 uppercase">Kondisi Ruang UKS Saat Ini</p>
                <div class="mt-4 flex flex-wrap items-end gap-x-10 gap-y-4">
                    <div>
                        <p class="ops-kpi-number text-5xl font-semibold text-sage-900" data-count="{{ $activeInUks }}">{{ $activeInUks }}</p>
                        <p class="mt-1.5 text-xs font-medium text-sage-500">Siswa sedang istirahat di UKS</p>
                    </div>
                    <div class="border-l border-sage-200 pl-8">
                        <p class="ops-kpi-number text-5xl font-semibold text-sage-600" data-count="{{ $todayVisits }}">{{ $todayVisits }}</p>
                        <p class="mt-1.5 text-xs font-medium text-sage-500">Kunjungan tercatat hari ini</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-1 border-t border-sage-200/70 pt-3.5 text-xs text-sage-500 tabular-nums">
                <span><strong class="text-sage-900">{{ $statusStats['selesai'] }}</strong> selesai</span>
                <span><strong class="text-sage-900">{{ $statusStats['dirawat'] }}</strong> istirahat</span>
                <span><strong class="text-sage-900">{{ $statusStats['dirujuk'] }}</strong> dirujuk</span>
            </div>
        </div>

        <div class="flex flex-col justify-center p-6 lg:col-span-5 lg:px-7">
            <div class="ops-metric-row flex items-baseline justify-between py-2.5">
                <span class="text-xs font-medium text-sage-500">Siswa terdaftar</span>
                <a href="{{ route('students.index') }}" class="font-display text-2xl font-semibold text-sage-900 tabular-nums hover:text-sage-600" data-count="{{ $totalStudents }}">{{ $totalStudents }}</a>
            </div>
            <div class="ops-metric-row flex items-baseline justify-between py-2.5">
                <span class="text-xs font-medium text-sage-500">Jumlah Obat</span>
                <a href="{{ route('medicines.index') }}" class="font-display text-2xl font-semibold text-sage-900 tabular-nums hover:text-sage-600">
                    <span data-count="{{ $totalMedicines }}">{{ $totalMedicines }}</span>
                </a>
            </div>
            <div class="ops-metric-row flex items-baseline justify-between py-2.5">
                <span class="text-xs font-medium text-sage-500">Total riwayat kunjungan</span>
                <a href="{{ route('visits.index') }}" class="font-display text-2xl font-semibold text-sage-900 tabular-nums hover:text-sage-600" data-count="{{ $totalVisits }}">{{ $totalVisits }}</a>
            </div>
            <div class="ops-metric-row flex items-baseline justify-between py-2.5">
                <span class="text-xs font-medium text-sage-500">Obat perlu pengisian ulang</span>
                <a href="{{ route('medicines.index', ['stock_status' => 'low']) }}" class="font-display text-2xl font-semibold tabular-nums {{ $lowStockMedicines->count() > 0 ? 'text-red-700' : 'text-sage-600' }}" data-count="{{ $lowStockMedicines->count() }}">
                    {{ $lowStockMedicines->count() }}
                </a>
            </div>
        </div>
    </section>

   >
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
       
        <div class="space-y-6 lg:col-span-8">
            
            <section class="soft-card reveal reveal-delay-1 p-6">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 class="font-display text-lg font-semibold text-sage-900">Statistik Kunjungan 7 Hari Terakhir</h2>
                    <div class="flex items-center gap-4 text-[11px] font-medium text-sage-500">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="inline-block h-2.5 w-2.5 rounded-xs bg-[#84b79e]"></span> Hari sebelumnya
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="inline-block h-2.5 w-2.5 rounded-xs bg-[#1b5e43]"></span> Hari ini
                        </span>
                    </div>
                </div>

                <div class="bar-chart-area mt-4" role="img" aria-label="Diagram batang kunjungan siswa 7 hari terakhir">
                    <div class="bar-grid-lines" aria-hidden="true">
                        <div class="bar-grid-line"></div>
                        <div class="bar-grid-line"></div>
                        <div class="bar-grid-line"></div>
                        <div class="bar-grid-line"></div>
                    </div>

                    <div class="bar-columns">
                        @foreach ($chartLabels as $idx => $label)
                            @php
                                $val = (int) ($chartValues[$idx] ?? 0);
                                $isToday = $idx === count($chartLabels) - 1;
                                $heightPct = $val > 0 ? max(12, round(($val / $maxChartVal) * 100)) : 4;
                                $delayMs = 90 + ($idx * 60);
                            @endphp
                            <div class="bar-col {{ $isToday ? 'is-today-col' : '' }}">
                                <div class="bar-track">
                                    <span class="bar-tooltip">{{ $label }}: {{ $val }} siswa</span>
                                    <div class="flex w-full flex-col items-center justify-end" style="height: 100%;">
                                        <span class="bar-value" style="transition-delay: {{ $delayMs + 140 }}ms;">{{ $val }}</span>
                                        <div
                                            class="bar-fill {{ $isToday ? 'is-today' : '' }} {{ $val === 0 ? 'is-zero' : '' }}"
                                            style="height: {{ $heightPct }}%; transition-delay: {{ $delayMs }}ms;"
                                        ></div>
                                    </div>
                                </div>
                                <span class="bar-label">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Recent Visits -->
            <section class="soft-card reveal reveal-delay-2 p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold text-sage-900">Kunjungan Terakhir</h2>
                    <a href="{{ route('visits.index') }}" class="text-xs font-semibold text-sage-600 hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-sage-200 text-[11px] font-semibold text-sage-500 uppercase">
                                <th class="pb-2.5">Siswa &amp; Waktu</th>
                                <th class="pb-2.5">Keluhan</th>
                                <th class="pb-2.5">Obat Diberikan</th>
                                <th class="pb-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sage-200/70">
                            @forelse ($recentVisits as $visit)
                                <tr class="hover:bg-sage-50">
                                    <td class="py-3 pr-3">
                                        <a href="{{ route('visits.show', $visit) }}" class="font-semibold text-sage-900 hover:text-sage-600">{{ $visit->student->name ?? '-' }}</a>
                                        <p class="text-xs text-sage-500">{{ $visit->student->class_name ?? '-' }} &bull; {{ $visit->visited_at->format('d/m H:i') }}</p>
                                    </td>
                                    <td class="py-3 pr-3 text-xs text-sage-800">{{ \Illuminate\Support\Str::limit($visit->complaint, 50) }}</td>
                                    <td class="py-3 pr-3 text-xs text-sage-800">
                                        @if ($visit->medicine)
                                            <span class="font-medium">{{ $visit->medicine->name }}</span>
                                            <span class="text-sage-500">({{ $visit->medicine_qty }} {{ $visit->medicine->unit }})</span>
                                        @else
                                            <span class="text-sage-500">Tanpa obat</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right">
                                        @if ($visit->status === 'selesai')
                                            <span class="inline-block rounded border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">Selesai</span>
                                        @elseif ($visit->status === 'dirawat')
                                            <span class="inline-block rounded border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-800">Istirahat</span>
                                        @else
                                            <span class="inline-block rounded border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Dirujuk</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-xs text-sage-500">
                                        Belum ada kunjungan tercatat. <a href="{{ route('visits.create') }}" class="font-semibold text-sage-600 underline">Catat kunjungan pertama</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Right 4 cols: Actionable Stock Alerts & Top Medicines -->
        <div class="space-y-6 lg:col-span-4">
            <section class="soft-card reveal reveal-delay-1 p-6">
                <div class="mb-3.5 flex items-baseline justify-between">
                    <h2 class="font-display text-lg font-semibold text-sage-900">Perlu Pengisian Stok</h2>
                    <a href="{{ route('medicines.index', ['stock_status' => 'low']) }}" class="text-xs font-semibold text-sage-600 hover:underline">Kelola</a>
                </div>
                <div class="space-y-2.5">
                    @forelse ($lowStockMedicines as $med)
                        <div class="ops-lowstock-row flex items-center justify-between px-3.5 py-2.5">
                            <div class="min-w-0 pr-2">
                                <a href="{{ route('medicines.edit', $med) }}" class="block truncate text-sm font-semibold text-sage-900 hover:text-sage-600">{{ $med->name }}</a>
                                <p class="text-[11px] text-sage-500">Minimum {{ $med->min_stock }} {{ $med->unit }}</p>
                            </div>
                            <span class="shrink-0 font-mono text-xs font-semibold text-red-700 tabular-nums">
                                {{ $med->stock }} {{ $med->unit }}
                            </span>
                        </div>
                    @empty
                        <p class="rounded-md bg-sage-50 px-3.5 py-3 text-xs text-sage-600">
                            Seluruh persediaan obat berada di atas batas minimum.
                        </p>
                    @endforelse
                </div>
            </section>

            <section class="soft-card reveal reveal-delay-2 p-6">
                <h2 class="mb-3 font-display text-lg font-semibold text-sage-900">Obat Paling Sering Diberikan</h2>
                <div class="divide-y divide-sage-200/70">
                    @forelse ($topMedicines as $item)
                        <div class="flex items-center justify-between py-2.5 text-sm">
                            <span class="font-medium text-sage-900">{{ $item->medicine->name ?? '-' }}</span>
                            <span class="font-mono text-xs text-sage-500 tabular-nums">
                                {{ $item->total_uses }}x ({{ $item->total_qty }} {{ $item->medicine->unit ?? '' }})
                            </span>
                        </div>
                    @empty
                        <p class="py-3 text-xs text-sage-500">Belum ada obat yang diberikan pada kunjungan.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Animasi count-up halus untuk angka statistik KPI
    (function () {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const counters = document.querySelectorAll('[data-count]');
        counters.forEach(function (el) {
            const target = parseInt(el.getAttribute('data-count'), 10);
            if (isNaN(target) || target <= 0) return;

            const duration = 620;
            const start = performance.now();

            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = String(Math.round(eased * target));
                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = String(target);
                }
            }

            requestAnimationFrame(tick);
        });
    })();
</script>
@endpush
