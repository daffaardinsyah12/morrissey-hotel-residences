@extends('layouts.site')
@section('title', 'Daftar')

@section('content')
<div class="mx-auto max-w-md">
    <div class="keytag p-7">
        <h1 class="font-display text-3xl font-bold tracking-tight">Buat akun tamu</h1>
        <p class="mt-1 text-sm text-brand-600">Satu akun untuk semua reservasi Anda.</p>
        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div><label for="name" class="lbl">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required autofocus class="inp"></div>
            <div><label for="email" class="lbl">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="inp"></div>
            <div><label for="phone" class="lbl">Nomor telepon</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" inputmode="tel" class="inp"></div>
            <div><label for="password" class="lbl">Kata sandi (min. 8 karakter)</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="inp"></div>
            <div><label for="password_confirmation" class="lbl">Ulangi kata sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="inp"></div>
            <button class="btn btn-primary w-full">Daftar</button>
        </form>
        <p class="mt-5 text-center text-sm text-brand-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand-700 underline">Masuk</a></p>
    </div>
</div>
@endsection
