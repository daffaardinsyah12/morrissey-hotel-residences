@extends('layouts.base')
@section('title', 'Akses ditolak')
@section('body')
<div class="grid min-h-screen place-items-center p-6">
    <div class="keytag w-full max-w-sm p-8 text-center">
        <p class="font-display text-7xl font-bold leading-none text-brand-700">403</p>
        <h1 class="mt-3 font-display text-2xl font-bold">Akses ditolak</h1>
        <p class="mt-2 text-sm text-brand-600">Akun Anda tidak punya izin untuk membuka halaman ini.</p>
        <a href="/" class="btn btn-primary mt-6">Kembali ke beranda</a>
    </div>
</div>
@endsection
