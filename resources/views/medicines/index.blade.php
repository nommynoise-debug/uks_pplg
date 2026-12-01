@extends('layouts.app')

@section('title', 'Data Obat')
@section('page_title', 'Data Obat & Persediaan')
@section('page_subtitle', 'Kelola stok obat UKS, foto kemasan obat, kategori, dan batas minimum stok')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/medicines.css') }}">
@endpush

@section('content')
    <div class="soft-card reveal p-5" data-bulk-table data-bulk-delete-url="{{ route('medicines.bulk-destroy') }}" data-bulk-label="obat">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-bold text-sage-900">Inventaris Obat UKS</h3>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-bulk-toggle class="btn-soft text-xs">Pilih Beberapa</button>
                <button type="button" data-open-category-modal class="btn-soft text-xs">Kelola Kategori</button>
                <a href="{{ route('medicines.create') }}" class="btn-primary">
                    <span>+ Tambah Obat</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('medicines.index') }}" class="mt-4 grid grid-cols-1 gap-3 rounded-2xl bg-sage-50/80 p-4 md:grid-cols-12">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat, kategori, atau kegunaan..." class="form-input">
            </div>
            <div class="md:col-span-3">
                <select name="category" class="form-input">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="stock_status" class="form-input">
                    <option value="">Semua Stok</option>
                    <option value="low" @selected(request('stock_status') === 'low')>Stok Menipis</option>
                    <option value="safe" @selected(request('stock_status') === 'safe')>Stok Aman</option>
                    <option value="empty" @selected(request('stock_status') === 'empty')>Stok Habis</option>
                </select>
            </div>
            <div class="flex gap-2 md:col-span-2">
                <button type="submit" class="btn-primary flex-1 text-xs">Filter</button>
                <a href="{{ route('medicines.index') }}" class="btn-soft text-xs">Reset</a>
            </div>
        </form>

        <!-- Bulk Action Bar -->
        <div data-bulk-bar class="bulk-action-bar hidden">
            <span data-bulk-count class="text-xs font-bold text-sage-900">0 obat dipilih</span>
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
                            <input type="checkbox" data-bulk-select-all aria-label="Pilih semua obat" class="bulk-checkbox">
                        </th>
                        <th class="px-4 py-3">Obat & Foto</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Kadaluarsa</th>
                        <th class="rounded-r-xl px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse ($medicines as $medicine)
                        @php
                            $medicineDetail = [
                                'title' => $medicine->name,
                                'subtitle' => $medicine->category,
                                'url' => route('medicines.show', $medicine),
                                'fields' => [
                                    ['label' => 'Stok Tersedia', 'value' => $medicine->stock . ' ' . $medicine->unit . ' (Min: ' . $medicine->min_stock . ')'],
                                    ['label' => 'Kadaluarsa', 'value' => $medicine->expired_at ? $medicine->expired_at->format('d/m/Y') : '-'],
                                    ['label' => 'Kegunaan', 'value' => $medicine->description ?: '-'],
                                ],
                            ];
                        @endphp
                        <tr class="hover:bg-sage-50/50">
                            <td class="bulk-col px-3 py-3.5 text-center">
                                <input type="checkbox" value="{{ $medicine->code }}" data-detail='@json($medicineDetail)' aria-label="Pilih {{ $medicine->name }}" class="bulk-checkbox bulk-row-checkbox">
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($medicine->image_url)
                                        <img src="{{ $medicine->image_url }}" alt="{{ $medicine->name }}" class="h-12 w-12 rounded-xl border border-sage-200 object-cover shadow-xs">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-sage-200 bg-sage-100 text-sage-600">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('medicines.show', $medicine) }}" class="font-bold text-sage-900 hover:text-sage-600">{{ $medicine->name }}</a>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-lg bg-sage-100 px-2.5 py-0.5 text-xs font-bold text-sage-800">{{ $medicine->category }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($medicine->stock == 0)
                                    <p class="text-xs font-bold text-red-600 tabular-nums">Habis (0 {{ $medicine->unit }})</p>
                                @elseif ($medicine->is_low_stock)
                                    <p class="text-xs font-bold text-red-600 tabular-nums">Menipis: {{ $medicine->stock }} {{ $medicine->unit }}</p>
                                @else
                                    <p class="text-xs font-bold text-sage-900 tabular-nums">{{ $medicine->stock }} {{ $medicine->unit }}</p>
                                @endif
                                <p class="mt-0.5 text-[11px] text-sage-500">Min: {{ $medicine->min_stock }} {{ $medicine->unit }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if ($medicine->expired_at)
                                    <span class="{{ $medicine->is_expired ? 'font-bold text-rose-600' : 'text-sage-700' }}">
                                        {{ $medicine->expired_at->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-sage-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('medicines.show', $medicine) }}" class="rounded-lg bg-sage-100 px-2.5 py-1.5 text-xs font-semibold text-sage-800 hover:bg-sage-200">Detail</a>
                                    <a href="{{ route('medicines.edit', $medicine) }}" class="rounded-lg bg-amber-100 px-2.5 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>
                                    <form method="POST" action="{{ route('medicines.destroy', $medicine) }}" onsubmit="return confirm('Yakin ingin menghapus obat {{ $medicine->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-100 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-200">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-sage-500">Data obat tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $medicines->links() }}
        </div>
    </div>

    @include('medicines._category_modal')
@endsection
