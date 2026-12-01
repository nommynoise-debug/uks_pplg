@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page_title', 'Profil Kesehatan Siswa')
@section('page_subtitle', 'Biodata lengkap dan riwayat kunjungan UKS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/students.css') }}">
@endpush

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="soft-card p-6 lg:col-span-4">
            <div class="flex items-center gap-3.5">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-sage-600 text-xl font-extrabold text-white">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-lg font-extrabold text-sage-900">{{ $student->name }}</h3>
                    <p class="text-xs font-semibold text-sage-600">NIS: {{ $student->nis }} &bull; {{ $student->class_name }}</p>
                </div>
            </div>

            <dl class="mt-5 space-y-3 border-t border-sage-100 pt-4 text-sm">
                <div class="flex justify-between">
                    <dt class="text-sage-600">Jenis Kelamin</dt>
                    <dd class="font-bold text-sage-900">{{ $student->gender_label }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sage-600">Tanggal Lahir</dt>
                    <dd class="font-bold text-sage-900">{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '-' }}</dd>
                </div>
                <div class="pt-2">
                    <dt class="text-xs font-bold text-sage-600 uppercase">Catatan Alergi / Medis</dt>
                    <dd class="mt-1 rounded-xl bg-amber-50/80 p-3 text-xs font-medium text-amber-900 border border-amber-200">
                        {{ $student->allergy_notes ?: 'Tidak ada catatan alergi khusus.' }}
                    </dd>
                </div>
            </dl>

            <div class="mt-5 flex gap-2">
                <a href="{{ route('students.edit', $student) }}" class="btn-soft flex-1 text-xs">Edit Siswa</a>
                <a href="{{ route('visits.create', ['student_id' => $student->id]) }}" class="btn-primary flex-1 text-xs">+ Kunjungan</a>
            </div>
        </div>

        <div class="soft-card p-6 lg:col-span-8">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-bold text-sage-900">Riwayat Kunjungan UKS ({{ $student->visits->count() }})</h3>
                <a href="{{ route('students.index') }}" class="btn-soft text-xs">&larr; Kembali</a>
            </div>

            <div class="space-y-3">
                @forelse ($student->visits as $visit)
                    <div class="rounded-2xl border border-sage-200/80 bg-sage-50/40 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-sage-700">{{ $visit->visited_at->format('d/m/Y H:i') }} WIB</span>
                            <span class="rounded-full bg-sage-100 px-2.5 py-0.5 text-xs font-bold text-sage-800">{{ $visit->status_label }}</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-sage-900">Keluhan: {{ $visit->complaint }}</p>
                        @if ($visit->diagnosis)
                            <p class="mt-1 text-xs text-sage-700">Diagnosa: <strong>{{ $visit->diagnosis }}</strong></p>
                        @endif
                        <p class="mt-1 text-xs text-sage-700">
                            Obat: <strong>{{ $visit->medicine->name ?? 'Tanpa Obat' }}</strong>
                            @if ($visit->medicine)
                                ({{ $visit->medicine_qty }} {{ $visit->medicine->unit }})
                            @endif
                        </p>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-sage-500">Siswa ini belum pernah berkunjung ke UKS.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
