@extends('layouts.app')

@section('title', 'Catat Kunjungan')
@section('page_title', 'Catat Kunjungan Siswa')
@section('page_subtitle', 'Masukkan keluhan siswa dan obat yang diberikan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visits.css') }}">
@endpush

@section('content')
    <div class="soft-card mx-auto max-w-4xl p-6">
        <form method="POST" action="{{ route('visits.store') }}">
            @csrf
            @include('visits._form')
        </form>
    </div>
@endsection
