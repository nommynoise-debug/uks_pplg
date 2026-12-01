@extends('layouts.app')

@section('title', 'Detail Obat')
@section('page_title', 'Detail Obat UKS')
@section('page_subtitle', 'Informasi stok, foto obat, dan riwayat penggunaan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/medicines.css') }}">
@endpush

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="soft-card p-6 lg:col-span-4">
            <div class="flex flex-col items-center text-center">
                @if ($medicine->image_url)
                    <img src="{{ $medicine->image_url }}" alt="{{ $medicine->name }}" class="h-44 w-full rounded-2xl border border-sage-200 object-cover">
                @else
                    <div class="flex h-40 w-full items-center justify-center rounded-2xl border border-dashed border-sage-300 bg-sage-50 text-sage-500">
                        <span class="text-xs font-semibold">Belum ada foto obat</span>
                    </div>
                @endif
                <h3 class="mt-4 text-lg font-extrabold text-sage-900">{{ $medicine->name }}</h3>
                <p class="text-xs text-sage-500">{{ $medicine->category }}</p>
            </div>

            <dl class="mt-5 space-y-2.5 border-t border-sage-100 pt-4 text-sm">
                <div class="flex justify-between">
                    <dt class="text-sage-600">Stok Tersedia</dt>
                    <dd class="font-bold {{ $medicine->stock === 0 ? 'text-red-700' : ($medicine->is_low_stock ? 'text-amber-700' : 'text-emerald-700') }}">{{ $medicine->stock }} {{ $medicine->unit }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sage-600">Batas Minimum</dt>
                    <dd class="font-bold text-sage-900">{{ $medicine->min_stock }} {{ $medicine->unit }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sage-600">Kadaluarsa</dt>
                    <dd class="font-bold text-sage-900">{{ $medicine->expired_at ? $medicine->expired_at->format('d/m/Y') : '-' }}</dd>
                </div>
            </dl>

            @if ($medicine->description)
                <div class="mt-4 rounded-xl bg-sage-50 p-3 text-xs leading-relaxed text-sage-700">
                    {{ $medicine->description }}
                </div>
            @endif

            <div class="mt-5 flex gap-2">
                <a href="{{ route('medicines.edit', $medicine) }}" class="btn-soft flex-1 text-xs">Edit Obat</a>
                <a href="{{ route('medicines.index') }}" class="btn-primary flex-1 text-xs">Kembali</a>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-8">
            <div class="soft-card p-6">
                <h3 class="mb-3 text-base font-bold text-sage-900">Riwayat Pemakaian pada Kunjungan ({{ $medicine->visits->count() }})</h3>
                <div class="space-y-2.5">
                    @forelse ($medicine->visits->take(8) as $visit)
                        <div class="flex items-center justify-between rounded-xl border border-sage-100 px-3.5 py-2.5 text-xs">
                            <div>
                                <p class="font-bold text-sage-900">{{ $visit->student->name ?? '-' }} ({{ $visit->student->class_name ?? '-' }})</p>
                                <p class="text-sage-600">{{ $visit->visited_at->format('d/m/Y H:i') }} &bull; {{ \Illuminate\Support\Str::limit($visit->complaint, 55) }}</p>
                            </div>
                            <span class="rounded-lg bg-sage-100 px-2.5 py-1 font-bold text-sage-800">{{ $visit->medicine_qty }} {{ $medicine->unit }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-sage-500">Obat ini belum pernah diberikan pada kunjungan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
