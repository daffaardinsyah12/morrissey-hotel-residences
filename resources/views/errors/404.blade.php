@extends('layouts.base')
@section('title', 'Halaman tidak ditemukan')
@section('body')
<div class="grid min-h-screen place-items-center p-6">
    <div class="keytag w-full max-w-sm p-8 text-center">
        <p class="font-display text-7xl font-bold leading-none text-brand-700">404</p>
        <h1 class="mt-3 font-display text-2xl font-bold">Halaman tidak ditemukan</h1>
        <p class="mt-2 text-sm text-brand-600">Alamat yang Anda buka tidak ada atau sudah dipindahkan.</p>
        <a href="/" class="btn btn-primary mt-6">Kembali ke beranda</a>
    </div>
</div>
@endsection
