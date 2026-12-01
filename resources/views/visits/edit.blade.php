@extends('layouts.app')

@section('title', 'Edit Kunjungan')
@section('page_title', 'Edit Data Kunjungan')
@section('page_subtitle', 'Perbarui catatan kunjungan ' . ($visit->student->name ?? 'siswa'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visits.css') }}">
@endpush

@section('content')
    <div class="soft-card mx-auto max-w-4xl p-6">
        <form method="POST" action="{{ route('visits.update', $visit) }}">
            @csrf
            @method('PUT')
            @include('visits._form')
        </form>
    </div>
@endsection
