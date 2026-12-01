@extends('layouts.app')

@section('title', 'Edit Obat')
@section('page_title', 'Edit Data Obat')
@section('page_subtitle', 'Perbarui informasi dan stok obat ' . $medicine->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/medicines.css') }}">
@endpush

@section('content')
    <div class="soft-card mx-auto max-w-3xl p-6">
        <form method="POST" action="{{ route('medicines.update', $medicine) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('medicines._form')
        </form>
    </div>

    @include('medicines._category_modal')
@endsection
