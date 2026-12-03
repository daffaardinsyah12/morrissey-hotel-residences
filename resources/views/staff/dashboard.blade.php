@extends('layouts.staff')
@section('title', 'Ringkasan')
@section('heading', 'Ringkasan hari ini, '.today()->translatedFormat('d F Y'))

@section('content')
<div class="grid divide-y divide-brand-100 rounded-2xl border border-brand-100 bg-ivory sm:grid-cols-4 sm:divide-x sm:divide-y-0">
    @foreach([
        ['Okupansi sekarang', $okupansi.'%', $menginap.' dari '.$kamarAktif.' kamar terisi'],
        ['Tamu akan check-in', $masukHariIni->count(), 'jadwal hari ini'],
        ['Tamu akan check-out', $keluarHariIni->count(), 'hari ini atau terlambat'],
        ['Bukti bayar menunggu', $pembayaran->count(), 'perlu diverifikasi'],
    ] as [$label, $val, $sub])
        <div class="p-5"><p class="text-sm text-brand-600">{{ $label }}</p><p class="mt-1 font-display text-4xl font-bold">{{ $val }}</p><p class="text-xs text-brand-500">{{ $sub }}</p></div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="panel">
        <h2 class="font-display text-lg font-bold">Bukti bayar menunggu verifikasi</h2>
        <ul class="mt-3 divide-y divide-brand-100 text-sm">
            @forelse($pembayaran as $p)
                <li class="flex items-center justify-between gap-3 py-3">
                    <span><strong>{{ $p->reservation->user->name }}</strong><br><span class="text-brand-600">{{ $p->reservation->kode }}, @rp($p->jumlah)</span></span>
                    <a href="{{ route('staff.reservasi.show', $p->reservation_id) }}" class="btn btn-ghost !py-1.5">Periksa</a>
                </li>
            @empty
                <li class="py-6 text-center text-brand-500">Semua bukti bayar sudah diproses.</li>
            @endforelse
        </ul>
    </section>

    <section class="space-y-6">
        @foreach([['Check-in hari ini', $masukHariIni], ['Check-out hari ini', $keluarHariIni]] as [$judul, $list])
            <div class="panel">
                <h2 class="font-display text-lg font-bold">{{ $judul }}</h2>
                <ul class="mt-3 divide-y divide-brand-100 text-sm">
                    @forelse($list as $r)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <span><strong>{{ $r->user->name }}</strong><br><span class="text-brand-600">Kamar {{ $r->room->nomor }}, {{ $r->room->type->nama }}</span></span>
                            <span class="flex items-center gap-2"><x-badge :color="$r->status_color">{{ $r->status_label }}</x-badge>
                                <a href="{{ route('staff.reservasi.show', $r) }}" class="btn btn-ghost !py-1.5">Buka</a></span>
                        </li>
                    @empty
                        <li class="py-5 text-center text-brand-500">Tidak ada jadwal.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </section>
</div>
@endsection
