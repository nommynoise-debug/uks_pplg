@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('page_title', 'Detail Kunjungan UKS')
@section('page_subtitle', 'Rekam layanan kesehatan siswa ' . ($visit->student->name ?? ''))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visits.css') }}">
@endpush

@section('content')
    <div class="soft-card mx-auto max-w-3xl p-6">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sage-100 pb-5">
            <div>
                <h3 class="text-xl font-extrabold text-sage-900">{{ $visit->student->name ?? '-' }}</h3>
                <p class="mt-1 text-xs text-sage-600">NIS {{ $visit->student->nis ?? '-' }} &bull; Kelas {{ $visit->student->class_name ?? '-' }} &bull; {{ $visit->visited_at->translatedFormat('l, d F Y — H:i') }} WIB</p>
            </div>
            <span class="rounded-full bg-sage-100 px-3.5 py-1 text-xs font-extrabold text-sage-800">{{ $visit->status_label }}</span>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="rounded-2xl bg-sage-50/70 p-4 sm:col-span-2">
                <p class="text-xs font-bold text-sage-600 uppercase">Keluhan Siswa</p>
                <p class="mt-1.5 text-sm font-semibold text-sage-900">{{ $visit->complaint }}</p>
            </div>

            <div class="rounded-2xl border border-sage-200/70 p-4">
                <p class="text-xs font-bold text-sage-600 uppercase">Diagnosa Awal</p>
                <p class="mt-1 text-sm font-bold text-sage-900">{{ $visit->diagnosis ?: '-' }}</p>
            </div>

            <div class="rounded-2xl border border-sage-200/70 p-4">
                <p class="text-xs font-bold text-sage-600 uppercase">Petugas Penanggung Jawab</p>
                <p class="mt-1 text-sm font-bold text-sage-900">{{ $visit->officer->name ?? 'Petugas UKS' }}</p>
            </div>

            <div class="rounded-2xl border border-sage-200/70 p-4 sm:col-span-2">
                <p class="text-xs font-bold text-sage-600 uppercase">Tindakan UKS</p>
                <p class="mt-1 text-sm text-sage-800">{{ $visit->action_taken ?: '-' }}</p>
            </div>

            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 sm:col-span-2">
                <p class="text-xs font-bold text-emerald-800 uppercase">Obat yang Diberikan</p>
                @if ($visit->medicine)
                    <p class="mt-1.5 text-base font-extrabold text-sage-900">
                        {{ $visit->medicine->name }} &mdash; {{ $visit->medicine_qty }} {{ $visit->medicine->unit }}
                    </p>
                @else
                    <p class="mt-1 text-sm text-sage-600">Tidak ada obat yang diberikan pada kunjungan ini.</p>
                @endif
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-sage-100 pt-5">
            <a href="{{ route('visits.index') }}" class="btn-soft">&larr; Kembali ke Daftar</a>
            <div class="flex gap-2">
                <a href="{{ route('visits.edit', $visit) }}" class="btn-primary">Edit Kunjungan</a>
            </div>
        </div>
    </div>
@endsection
