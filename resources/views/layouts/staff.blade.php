@extends('layouts.base')

@section('body')
@php
    $nav = [
        ['staff.dashboard', 'Ringkasan hari ini', ['staff.dashboard']],
        ['staff.reservasi.index', 'Semua reservasi', ['staff.reservasi.index', 'staff.reservasi.show']],
        ['staff.reservasi.create', 'Reservasi walk-in', ['staff.reservasi.create']],
        ['staff.laporan.index', 'Laporan okupansi', ['staff.laporan.*']],
    ];
    if (auth()->user()->isAdmin()) {
        $nav[] = ['admin.tipe-kamar.index', 'Tipe kamar', ['admin.tipe-kamar.*']];
        $nav[] = ['admin.kamar.index', 'Kamar', ['admin.kamar.*']];
        $nav[] = ['admin.pengguna.index', 'Pengguna', ['admin.pengguna.*']];
    }
@endphp
<div class="min-h-screen lg:flex">
    <aside class="bg-gradient-to-b from-brand-900 to-brand-800 text-brand-100 shadow-lift lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:shrink-0">
        <div class="flex items-center justify-between px-5 py-4 lg:block lg:py-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display text-lg font-bold text-white">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-9 w-auto">
                {{ config('app.name') }}
            </a>
            <p class="mt-1 hidden text-xs text-brand-300 lg:block">Panel pengelola</p>
        </div>
        <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:flex-col lg:overflow-visible lg:pb-0">
            @foreach($nav as [$route, $label, $patterns])
                @php $active = request()->routeIs(...$patterns); @endphp
                <a href="{{ route($route) }}"
                   class="whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-white/10 text-white shadow-inner ring-1 ring-white/15' : 'text-brand-200 hover:bg-white/5 hover:text-white' }}"
                   @if($active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <div class="sticky top-0 z-20 flex items-center justify-between gap-3 border-b border-white/40 bg-ivory/80 px-5 py-3 backdrop-blur-xl lg:px-8">
            <h1 class="font-display text-xl font-bold tracking-tight">@yield('heading')</h1>
            <div class="flex items-center gap-3 text-sm">
                <span class="hidden text-brand-700 sm:block">{{ auth()->user()->name }} <span class="text-brand-400">({{ auth()->user()->role_label }})</span></span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn btn-ghost !py-1.5">Keluar</button>
                </form>
            </div>
        </div>
        <main class="max-w-6xl p-5 lg:p-8">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
@endsection
