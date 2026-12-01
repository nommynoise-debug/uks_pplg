@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('page_title', 'Tambah Data Siswa')
@section('page_subtitle', 'Masukkan biodata dan catatan medis siswa baru')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/students.css') }}">
@endpush

@section('content')
    <div class="soft-card mx-auto max-w-3xl p-6">
        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            @include('students._form')
        </form>
    </div>
@endsection
