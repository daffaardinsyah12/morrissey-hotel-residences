@extends('layouts.site')
@section('title', 'Reservasi saya')

@section('content')
<div class="flex items-end justify-between gap-4">
    <h1 class="font-display text-3xl font-bold tracking-tight">Reservasi saya</h1>
    <a href="{{ route('home') }}#kamar" class="btn btn-primary">Pesan kamar</a>
</div>

<div class="mt-6 space-y-4">
    @forelse($reservations as $r)
        <a href="{{ route('reservasi.show', $r) }}" class="panel flex flex-wrap items-center justify-between gap-4 transition hover:border-brand-300">
            <div>
                <p class="font-display text-xl font-bold">{{ $r->room->type->nama }} <span class="text-brand-400">/ kamar {{ $r->room->nomor }}</span></p>
                <p class="mt-1 text-sm text-brand-600">{{ $r->check_in->translatedFormat('d M') }} sampai {{ $r->check_out->translatedFormat('d M Y') }}, {{ $r->malam }} malam. Kode {{ $r->kode }}</p>
            </div>
            <div class="text-right">
                <x-badge :color="$r->status_color">{{ $r->status_label }}</x-badge>
                <p class="mt-1 font-semibold">@rp($r->total_harga)</p>
            </div>
        </a>
    @empty
        <div class="panel py-12 text-center">
            <p class="font-display text-xl font-bold">Belum ada reservasi</p>
            <p class="mt-1 text-sm text-brand-600">Cek kamar kosong untuk menginap pertama Anda.</p>
            <a href="{{ route('home') }}#kamar" class="btn btn-primary mt-4">Cek ketersediaan</a>
        </div>
    @endforelse
</div>
<div class="mt-6">{{ $reservations->links() }}</div>
@endsection
