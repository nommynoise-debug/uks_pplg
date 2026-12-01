@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page_title', 'Data Siswa')
@section('page_subtitle', 'Kelola profil siswa dan catatan alergi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/students.css') }}">
@endpush

@section('content')
    <div class="soft-card reveal p-5" data-bulk-table data-bulk-delete-url="{{ route('students.bulk-destroy') }}" data-bulk-label="siswa">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-bold text-sage-900">Daftar Siswa Terdaftar</h3>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-bulk-toggle class="btn-soft text-xs">Pilih Beberapa</button>
                <a href="{{ route('students.create') }}" class="btn-primary">
                    <span>+ Tambah Siswa</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('students.index') }}" class="mt-4 grid grid-cols-1 gap-3 rounded-2xl bg-sage-50/80 p-4 md:grid-cols-12">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIS, nama siswa, kelas, atau alergi..." class="form-input">
            </div>
            <div class="md:col-span-3">
                <select name="class_name" class="form-input">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $cls)
                        <option value="{{ $cls }}" @selected(request('class_name') === $cls)>{{ $cls }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="gender" class="form-input">
                    <option value="">Semua Gender</option>
                    <option value="L" @selected(request('gender') === 'L')>Laki-laki</option>
                    <option value="P" @selected(request('gender') === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="flex gap-2 md:col-span-2">
                <button type="submit" class="btn-primary flex-1 text-xs">Filter</button>
                <a href="{{ route('students.index') }}" class="btn-soft text-xs">Reset</a>
            </div>
        </form>

        <!-- Bulk Action Bar -->
        <div data-bulk-bar class="bulk-action-bar hidden">
            <span data-bulk-count class="text-xs font-bold text-sage-900">0 siswa dipilih</span>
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
                            <input type="checkbox" data-bulk-select-all aria-label="Pilih semua siswa" class="bulk-checkbox">
                        </th>
                        <th class="px-4 py-3">NIS</th>
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Gender</th>
                        <th class="px-4 py-3">Catatan Alergi</th>
                        <th class="px-4 py-3 text-center">Kunjungan</th>
                        <th class="rounded-r-xl px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse ($students as $student)
                        @php
                            $studentDetail = [
                                'title' => $student->name,
                                'subtitle' => 'NIS ' . $student->nis . ' • ' . $student->class_name,
                                'url' => route('students.show', $student),
                                'fields' => [
                                    ['label' => 'Jenis Kelamin', 'value' => $student->gender_label],
                                    ['label' => 'Total Kunjungan', 'value' => $student->visits_count . ' kali'],
                                    ['label' => 'Catatan Alergi', 'value' => $student->allergy_notes ?: 'Tidak ada'],
                                ],
                            ];
                        @endphp
                        <tr class="hover:bg-sage-50/50">
                            <td class="bulk-col px-3 py-3.5 text-center">
                                <input type="checkbox" value="{{ $student->id }}" data-detail='@json($studentDetail)' aria-label="Pilih {{ $student->name }}" class="bulk-checkbox bulk-row-checkbox">
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs font-bold text-sage-700">{{ $student->nis }}</td>
                            <td class="px-4 py-3.5">
                                <a href="{{ route('students.show', $student) }}" class="font-bold text-sage-900 hover:text-sage-600">{{ $student->name }}</a>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-lg bg-sage-100 px-2.5 py-1 text-xs font-bold text-sage-800">{{ $student->class_name }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-slate-600">
                                {{ $student->gender_label }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-sage-600">
                                @if ($student->allergy_notes)
                                    <span class="inline-flex rounded-lg bg-amber-50 px-2 py-0.5 font-medium text-amber-800 border border-amber-200">{{ \Illuminate\Support\Str::limit($student->allergy_notes, 35) }}</span>
                                @else
                                    <span class="text-sage-400">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">{{ $student->visits_count }}x</span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('students.show', $student) }}" class="rounded-lg bg-sage-100 px-2.5 py-1.5 text-xs font-semibold text-sage-800 hover:bg-sage-200">Detail</a>
                                    <a href="{{ route('students.edit', $student) }}" class="rounded-lg bg-amber-100 px-2.5 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $student->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-100 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-sm text-sage-500">Data siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>
    </div>
@endsection
