@extends('layouts.base')

@section('body')
@php
    $reservasiUrl = auth()->check()
        ? (auth()->user()->isStaff() ? route('staff.dashboard') : route('reservasi.saya'))
        : route('home') . '#reservasi';
    $links = [
        ['Beranda', route('home')],
        ['Tipe kamar', route('home') . '#kamar'],
        ['Fasilitas', route('home') . '#fasilitas'],
        ['Galeri', route('home') . '#galeri'],
        ['Reservasi', $reservasiUrl],
    ];
@endphp

{{-- Strip info atas --}}
<div class="bg-brand-900 text-[11px] font-medium tracking-wide text-brand-100">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-2">
        <span class="flex items-center gap-2">
            <svg class="h-3.5 w-3.5 text-gold-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            {{ now()->translatedFormat('l, d F Y') }}
        </span>
        <span class="hidden items-center gap-4 sm:flex">
            <span>Check-in mulai <b class="text-gold-300">14.00</b></span>
            <span class="h-3 w-px bg-brand-700"></span>
            <span>Check-out sebelum <b class="text-gold-300">12.00</b></span>
        </span>
    </div>
</div>

{{-- Navbar melayang --}}
<div class="sticky top-0 z-40 px-3 pt-3 sm:px-5">
    <nav class="glass mx-auto max-w-7xl rounded-2xl" aria-label="Navigasi utama">
        <div class="flex items-center justify-between gap-3 px-4 py-2.5 sm:px-5">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo {{ config('app.name') }}" class="h-11 w-auto">
                <span class="min-w-0 leading-tight">
                    <span class="block truncate font-display text-lg font-bold text-brand-900 sm:text-xl">{{ config('app.name') }}</span>
                    <span class="hidden text-[11px] font-semibold uppercase tracking-[0.2em] text-gold-600 sm:block">Hotel &amp; Residensi</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                @foreach($links as [$label, $url])
                    <a href="{{ $url }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-brand-800 transition hover:bg-brand-900/10 hover:text-brand-900">{{ $label }}</a>
                @endforeach
            </div>

            <div class="hidden items-center gap-2 lg:flex">
                @auth
                    <a href="{{ $reservasiUrl }}" class="btn btn-ghost !py-2">{{ auth()->user()->isStaff() ? 'Panel staf' : 'Reservasi saya' }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-primary !py-2">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost !py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary !py-2">Daftar</a>
                @endauth
            </div>

            <button type="button" id="menu-toggle" class="grid h-10 w-10 place-items-center rounded-xl text-brand-900 transition hover:bg-brand-900/10 lg:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-mobile">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <div id="menu-mobile" class="hidden border-t border-brand-900/10 px-3 pb-3 pt-2 lg:hidden">
            @foreach($links as [$label, $url])
                <a href="{{ $url }}" class="block rounded-xl px-4 py-3 text-sm font-semibold text-brand-800 hover:bg-brand-900/10">{{ $label }}</a>
            @endforeach
            <div class="mt-2 grid grid-cols-2 gap-2 border-t border-brand-900/10 pt-3">
                @auth
                    <a href="{{ $reservasiUrl }}" class="btn btn-ghost !py-2.5">{{ auth()->user()->isStaff() ? 'Panel staf' : 'Reservasi saya' }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-primary w-full !py-2.5">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost !py-2.5">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary !py-2.5">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>
</div>

@yield('hero')

<main class="{{ $__env->hasSection('hero') ? 'relative z-10 mx-auto -mt-16 max-w-6xl px-5 pb-8' : 'mx-auto max-w-6xl px-5 py-10' }}">
    @include('partials.flash')
    @yield('content')
</main>

{{-- Footer --}}
<footer class="relative mt-20 overflow-hidden bg-gradient-to-b from-brand-800 to-brand-900 text-brand-100">
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-gold-400/10 blur-3xl"></div>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-12 w-auto">
                <span class="font-display text-2xl font-bold text-white">{{ config('app.name') }}</span>
            </div>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-brand-200">Penginapan nyaman dengan pelayanan hangat. Cek ketersediaan, pesan online, dan bayar lewat transfer atau QRIS.</p>
        </div>
        <div>
            <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Jelajahi</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach($links as [$label, $url])
                    <li><a href="{{ $url }}" class="transition hover:text-white hover:underline hover:decoration-gold-400 hover:underline-offset-4">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Informasi</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li>Check-in mulai 14.00</li>
                <li>Check-out sebelum 12.00</li>
                <li>Pembayaran transfer bank &amp; QRIS</li>
                <li>Bukti bayar diverifikasi resepsionis</li>
            </ul>
        </div>
    </div>
    <div class="relative border-t border-white/10">
        <p class="mx-auto max-w-7xl px-5 py-5 text-center text-xs text-brand-300">&copy; {{ date('Y') }} {{ config('app.name') }}. Projek Akhir Pemrograman Web 2, Universitas Pamulang.</p>
    </div>
</footer>

<script>
    (function () {
        var b = document.getElementById('menu-toggle'), m = document.getElementById('menu-mobile');
        if (!b || !m) return;
        b.addEventListener('click', function () {
            var open = m.classList.toggle('hidden') === false;
            b.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    })();
</script>
@endsection
