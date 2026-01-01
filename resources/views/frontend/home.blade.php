@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4">
        🎨 Galeri Seni Digital
    </h1>

    <p class="text-gray-700 mb-4">
        Selamat datang di Galeri Seni Digital & Manajemen Pameran.
        Website ini menampilkan jadwal pameran seni dalam bentuk kalender interaktif.
    </p>

    <a href="{{ route('kalender.pameran') }}"
       class="inline-block bg-blue-600 text-white px-4 py-2 rounded">
        Lihat Kalender Pameran
    </a>
</div>
@endsection
