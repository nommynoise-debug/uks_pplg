@extends('layouts.student')

@section('content')
    <div class="soft-card reveal p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-display text-2xl font-semibold text-sage-900">Daftar Obat</h1>
            <a href="{{ route('student.dashboard') }}" class="btn-soft text-xs">&larr; Kembali ke Lapor Sakit</a>
        </div>

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('student.medicines') }}" class="mt-4 grid grid-cols-1 gap-3 rounded-lg border border-sage-200 bg-sage-50 p-3.5 md:grid-cols-12">
            <div class="md:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat atau kegunaan..." class="form-input">
            </div>
            <div class="md:col-span-4">
                <select name="category" class="form-input">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 md:col-span-2">
                <button type="submit" class="btn-primary flex-1 text-xs">Cari</button>
                <a href="{{ route('student.medicines') }}" class="btn-soft text-xs">Reset</a>
            </div>
        </form>

        <!-- Medicine Cards Grid -->
        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($medicines as $medicine)
                <article class="student-med-card flex flex-col p-4">
                    <div class="flex items-start gap-3">
                        @if ($medicine->image_url)
                            <img src="{{ $medicine->image_url }}" alt="{{ $medicine->name }}" class="h-14 w-14 shrink-0 rounded-lg border border-sage-200 object-cover">
                        @else
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg border border-sage-200 bg-sage-50 text-sage-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h2 class="text-sm font-bold text-sage-900">{{ $medicine->name }}</h2>
                            <p class="mt-0.5 text-xs text-sage-600">{{ $medicine->category }}</p>
                            <p class="mt-1 text-xs font-semibold tabular-nums {{ $medicine->stock == 0 ? 'text-red-600' : 'text-sage-700' }}">
                                @if ($medicine->stock == 0)
                                    Stok Habis
                                @else
                                    Tersedia ({{ $medicine->stock }} {{ $medicine->unit }})
                                @endif
                            </p>
                        </div>
                    </div>

                    @if ($medicine->description)
                        <p class="mt-3 text-xs leading-relaxed text-sage-600">{{ $medicine->description }}</p>
                    @endif

                </article>
            @empty
                <div class="col-span-full py-10 text-center text-sm text-sage-500">
                    Obat tidak ditemukan.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $medicines->links() }}
        </div>
    </div>
@endsection
