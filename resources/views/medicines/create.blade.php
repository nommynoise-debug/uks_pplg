@extends('layouts.app')

@section('title', 'Tambah Obat')
@section('page_title', 'Tambah Data Obat')
@section('page_subtitle', 'Tambahkan obat baru beserta foto kemasan dan stok awal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/medicines.css') }}">
@endpush

@section('content')
    <div class="soft-card mx-auto max-w-3xl p-6">
        <form method="POST" action="{{ route('medicines.store') }}" enctype="multipart/form-data">
            @csrf
            @include('medicines._form')
        </form>
    </div>

    @include('medicines._category_modal')
@endsection
