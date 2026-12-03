@extends('layouts.site')
@section('title', 'Masuk')

@section('content')
<div class="mx-auto max-w-md">
    <div class="keytag p-7">
        <h1 class="font-display text-3xl font-bold tracking-tight">Masuk</h1>
        <p class="mt-1 text-sm text-brand-600">Masuk untuk memesan kamar atau mengelola reservasi.</p>
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="lbl">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="inp">
            </div>
            <div>
                <label for="password" class="lbl">Kata sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="inp">
            </div>
            <label class="flex items-center gap-2 text-sm text-brand-700"><input type="checkbox" name="remember" class="rounded border-brand-300"> Ingat saya</label>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
        <p class="mt-5 text-center text-sm text-brand-600">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand-700 underline">Daftar sebagai tamu</a></p>
    </div>
</div>
@endsection
