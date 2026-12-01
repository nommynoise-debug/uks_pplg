@extends('layouts.student')

@section('content')
    <!-- Profil Ringkas Siswa -->
    <section class="soft-card reveal p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl font-semibold text-sage-900">{{ $student->name }}</h1>
                <div class="mt-1.5 flex flex-wrap items-center gap-2.5 text-xs">
                    <span class="font-mono font-semibold text-sage-600">NIS {{ $student->nis }}</span>
                    <span class="rounded bg-sage-100 px-2 py-0.5 font-semibold text-sage-800">{{ $student->class_name }}</span>
                </div>
            </div>
            <a href="{{ route('student.medicines') }}" class="btn-soft text-xs">Lihat Daftar Obat</a>
        </div>

        @if ($student->allergy_notes)
            <div class="mt-4 rounded-md border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs font-medium text-amber-900">
                <strong>Catatan Alergi:</strong> {{ $student->allergy_notes }}
            </div>
        @endif
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Form Daftar Sakit -->
        <section class="soft-card reveal reveal-delay-1 p-6 lg:col-span-5">
            <h2 class="font-display text-lg font-semibold text-sage-900">Daftar Kunjungan Sakit</h2>

            <form method="POST" action="{{ route('student.visits.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="complaint" class="mb-1.5 block text-xs font-bold text-sage-800">Keluhan yang Dirasakan <span class="text-rose-500">*</span></label>
                    <textarea
                        id="complaint"
                        name="complaint"
                        rows="4"
                        required
                        placeholder="Tuliskan keluhan Anda (contoh: pusing, mual, demam ringan, luka lecet)..."
                        class="form-input"
                    >{{ old('complaint') }}</textarea>
                    @error('complaint') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary w-full">
                    Kirim Pendaftaran Sakit
                </button>
            </form>
        </section>

        <!-- Riwayat Kunjungan Siswa -->
        <section class="soft-card reveal reveal-delay-2 p-6 lg:col-span-7">
            <h2 class="font-display text-lg font-semibold text-sage-900">Riwayat Kunjungan Saya</h2>

            <div class="mt-4 space-y-3">
                @forelse ($visits as $visit)
                    <div class="rounded-lg border border-sage-200 bg-sage-50/40 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-xs font-semibold text-sage-600">{{ $visit->visited_at->format('d/m/Y H:i') }} WIB</span>
                            @if ($visit->status === 'selesai')
                                <span class="rounded border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">Selesai</span>
                            @elseif ($visit->status === 'dirawat')
                                <span class="rounded border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-800">Istirahat di UKS</span>
                            @else
                                <span class="rounded border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Dirujuk</span>
                            @endif
                        </div>

                        <p class="mt-2 text-sm font-semibold text-sage-900">{{ $visit->complaint }}</p>

                        @if ($visit->diagnosis)
                            <p class="mt-1 text-xs text-sage-600">Diagnosa: <strong class="text-sage-900">{{ $visit->diagnosis }}</strong></p>
                        @endif

                        @if ($visit->medicine)
                            <div class="mt-2.5 rounded-md border border-sage-200 bg-white px-3 py-2 text-xs">
                                <p class="font-semibold text-sage-900">
                                    Obat: {{ $visit->medicine->name }} ({{ $visit->medicine_qty }} {{ $visit->medicine->unit }})
                                </p>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-sage-500">Belum ada riwayat kunjungan ke UKS.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $visits->links() }}
            </div>
        </section>
    </div>
@endsection
