@extends('layouts.staff')
@section('title', 'Reservasi '.$reservation->kode)
@section('heading', 'Reservasi '.$reservation->kode)

@section('content')
@php $r = $reservation; @endphp
<a href="{{ route('staff.reservasi.index') }}" class="text-sm font-semibold text-brand-700 underline">Kembali ke daftar</a>

<div class="mt-4 grid gap-6 lg:grid-cols-[1fr_22rem]">
    <div class="space-y-6">
        <section class="panel">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-display text-2xl font-bold">{{ $r->user->name }}</h2>
                    <p class="text-sm text-brand-600">{{ $r->user->phone ?: 'Tanpa telepon' }}, {{ \Illuminate\Support\Str::endsWith($r->user->email, '@walkin.local') ? 'tanpa email' : $r->user->email }}</p>
                </div>
                <x-badge :color="$r->status_color">{{ $r->status_label }}</x-badge>
            </div>
            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-3">
                <div><dt class="text-brand-600">Kamar</dt><dd class="font-semibold">{{ $r->room->nomor }}, {{ $r->room->type->nama }}</dd></div>
                <div><dt class="text-brand-600">Check-in</dt><dd class="font-semibold">{{ $r->check_in->translatedFormat('d M Y') }}</dd></div>
                <div><dt class="text-brand-600">Check-out</dt><dd class="font-semibold">{{ $r->check_out->translatedFormat('d M Y') }}</dd></div>
                <div><dt class="text-brand-600">Lama / tamu</dt><dd class="font-semibold">{{ $r->malam }} malam, {{ $r->jumlah_tamu }} tamu</dd></div>
                <div><dt class="text-brand-600">Dibuat oleh</dt><dd class="font-semibold">{{ $r->creator?->name ?? 'Tamu sendiri' }}</dd></div>
                <div><dt class="text-brand-600">Waktu check-in/out</dt><dd class="font-semibold">{{ $r->checked_in_at?->format('d/m H:i') ?? '-' }} / {{ $r->checked_out_at?->format('d/m H:i') ?? '-' }}</dd></div>
            </dl>
            @if($r->catatan)<p class="mt-4 text-sm text-brand-700">Catatan: {{ $r->catatan }}</p>@endif
        </section>

        <section class="panel">
            <h2 class="font-display text-lg font-bold">Pembayaran</h2>
            <p class="mt-1 text-sm text-brand-600">Total @rp($r->total_harga), terbayar @rp($r->terbayar), sisa <strong class="{{ $r->sisa ? 'text-rose-700' : 'text-emerald-700' }}">@rp($r->sisa)</strong></p>
            <ul class="mt-3 divide-y divide-brand-100 text-sm">
                @forelse($r->payments as $p)
                    <li class="py-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span>@rp($p->jumlah) via {{ $p->metode_label }}, {{ $p->created_at->translatedFormat('d M Y H:i') }}
                                @if($p->bukti)<a href="{{ asset('storage/'.$p->bukti) }}" target="_blank" rel="noopener" class="ml-1 font-semibold text-brand-700 underline">Lihat bukti</a>@endif</span>
                            <x-badge :color="$p->status_color">{{ $p->status_label }}</x-badge>
                        </div>
                        @if($p->catatan)<p class="mt-1 text-rose-700">Alasan ditolak: {{ $p->catatan }}</p>@endif
                        @if($p->verifier)<p class="mt-1 text-xs text-brand-500">Diproses oleh {{ $p->verifier->name }}</p>@endif
                        @if($p->status === 'menunggu')
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('staff.pembayaran.verifikasi', $p) }}">@csrf <button class="btn btn-primary !py-1.5">Verifikasi</button></form>
                                <form method="POST" action="{{ route('staff.pembayaran.tolak', $p) }}" class="flex gap-2">@csrf
                                    <input name="catatan" required maxlength="200" placeholder="Alasan penolakan" aria-label="Alasan penolakan" class="inp !py-1.5">
                                    <button class="btn btn-danger !py-1.5">Tolak</button></form>
                            </div>
                        @endif
                    </li>
                @empty
                    <li class="py-5 text-center text-brand-500">Belum ada pembayaran.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <aside class="space-y-4">
        <section class="panel space-y-3">
            <h2 class="font-display text-lg font-bold">Tindakan</h2>
            @if($r->status === 'pending')
                <form method="POST" action="{{ route('staff.reservasi.konfirmasi', $r) }}">@csrf <button class="btn btn-ghost w-full">Konfirmasi manual</button></form>
            @endif
            @if($r->status === 'confirmed')
                <form method="POST" action="{{ route('staff.reservasi.checkin', $r) }}">@csrf
                    <button class="btn btn-primary w-full" @disabled($r->check_in->isFuture() && ! $r->check_in->isToday())>Check-in tamu</button></form>
                @if($r->check_in->isFuture() && ! $r->check_in->isToday())<p class="text-xs text-brand-600">Check-in terbuka pada {{ $r->check_in->translatedFormat('d M Y') }}.</p>@endif
            @endif
            @if($r->status === 'checked_in')
                <form method="POST" action="{{ route('staff.reservasi.checkout', $r) }}">@csrf
                    <button class="btn btn-primary w-full" @disabled($r->sisa > 0)>Check-out tamu</button></form>
                @if($r->sisa > 0)<p class="text-xs text-rose-700">Lunasi sisa tagihan sebelum check-out.</p>@endif
            @endif
            @if(in_array($r->status, ['pending', 'confirmed']))
                <form method="POST" action="{{ route('staff.reservasi.batal', $r) }}" onsubmit="return confirm('Batalkan reservasi ini?')">@csrf <button class="btn btn-ghost w-full !text-rose-700">Batalkan reservasi</button></form>
            @endif
            @if(in_array($r->status, ['cancelled', 'checked_out']))
                <p class="text-sm text-brand-600">Reservasi ini sudah selesai. Tidak ada tindakan lagi.</p>
            @endif
        </section>

        @if(! in_array($r->status, ['cancelled', 'checked_out']) && $r->sisa > 0)
            <form method="POST" action="{{ route('staff.reservasi.bayar', $r) }}" class="panel space-y-3">
                @csrf
                <h2 class="font-display text-lg font-bold">Catat pembayaran di tempat</h2>
                <div><label for="jumlah" class="lbl">Jumlah (Rp)</label><input id="jumlah" type="number" name="jumlah" min="1" max="{{ $r->sisa }}" value="{{ $r->sisa }}" required class="inp"></div>
                <div><label for="metode" class="lbl">Metode</label>
                    <select id="metode" name="metode" class="inp"><option value="tunai">Tunai</option><option value="transfer">Transfer bank</option><option value="qris">QRIS</option></select></div>
                <button class="btn btn-sun w-full">Catat pembayaran</button>
            </form>
        @endif
    </aside>
</div>
@endsection
