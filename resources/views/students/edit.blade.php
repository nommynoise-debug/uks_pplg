@extends('layouts.app')

@section('title', 'Edit Siswa')
@section('page_title', 'Edit Data Siswa')
@section('page_subtitle', 'Perbarui informasi siswa ' . $student->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/students.css') }}">
@endpush

@section('content')
    <div class="soft-card mx-auto max-w-3xl p-6">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')
            @include('students._form')
        </form>
    </div>
@endsection
