@extends('layouts.site')
@section('title', 'Reservasi '.$reservation->kode)

@section('content')
<a href="{{ route('reservasi.saya') }}" class="text-sm font-semibold text-brand-700 underline">Kembali ke daftar</a>

<div class="mt-4 grid gap-6 lg:grid-cols-[20rem_1fr]">
    <aside class="keytag h-fit p-6 text-center">
        <p class="text-sm font-semibold text-brand-600">Kamar</p>
        <p class="font-display text-7xl font-bold leading-none text-brand-800">{{ $reservation->room->nomor }}</p>
        <p class="mt-2 text-sm text-brand-700">{{ $reservation->room->type->nama }}, lantai {{ $reservation->room->lantai }}</p>
        <div class="my-4 border-t border-dashed border-brand-200"></div>
        <p class="text-xs text-brand-600">Kode booking</p>
        <p class="font-display text-2xl font-bold tracking-wide">{{ $reservation->kode }}</p>
        <div class="mt-3"><x-badge :color="$reservation->status_color">{{ $reservation->status_label }}</x-badge></div>
    </aside>

    <div class="space-y-6">
        <section class="panel">
            <h2 class="font-display text-xl font-bold">Rincian menginap</h2>
            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-brand-600">Check-in</dt><dd class="font-semibold">{{ $reservation->check_in->translatedFormat('l, d F Y') }}</dd></div>
                <div><dt class="text-brand-600">Check-out</dt><dd class="font-semibold">{{ $reservation->check_out->translatedFormat('l, d F Y') }}</dd></div>
                <div><dt class="text-brand-600">Lama / tamu</dt><dd class="font-semibold">{{ $reservation->malam }} malam, {{ $reservation->jumlah_tamu }} tamu</dd></div>
                <div><dt class="text-brand-600">Total tagihan</dt><dd class="font-semibold">@rp($reservation->total_harga)</dd></div>
                <div><dt class="text-brand-600">Sudah dibayar</dt><dd class="font-semibold">@rp($reservation->terbayar)</dd></div>
                <div><dt class="text-brand-600">Sisa tagihan</dt><dd class="font-semibold">@rp($reservation->sisa)</dd></div>
            </dl>
            @if($reservation->catatan)<p class="mt-4 text-sm text-brand-700">Catatan: {{ $reservation->catatan }}</p>@endif
        </section>

        @if(in_array($reservation->status, ['pending', 'confirmed']) && $reservation->sisa > 0)
            <section class="panel">
                <h2 class="font-display text-xl font-bold">Pembayaran</h2>
                @if($reservation->menunggu_verifikasi)
                    <p class="mt-3 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-900">Bukti bayar Anda sedang diperiksa resepsionis. Status akan berubah setelah diverifikasi.</p>
                @else
                    <div class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-brand-50 p-4">
                            <p class="font-semibold">Transfer bank</p>
                            <p class="mt-1">Bank BCA 123 456 7890<br>a.n. {{ config('app.name') }}</p>
                        </div>
                        <div class="rounded-xl bg-brand-50 p-4">
                            <p class="font-semibold">QRIS</p>
                            @if(file_exists(public_path('images/qris.png')))
                                <img src="{{ asset('images/qris.png') }}" alt="Kode QRIS" class="mt-2 h-32 w-32">
                            @else
                                <p class="mt-1">Minta kode QRIS ke resepsionis, atau taruh gambarnya di <code>public/images/qris.png</code>.</p>
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('reservasi.bayar', $reservation) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        <p class="text-sm">Jumlah yang dibayar: <strong>@rp($reservation->sisa)</strong></p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div><label for="metode" class="lbl">Metode</label>
                                <select id="metode" name="metode" class="inp"><option value="transfer">Transfer bank</option><option value="qris">QRIS</option></select></div>
                            <div><label for="bukti" class="lbl">Bukti bayar (JPG, PNG, PDF; maks. 2 MB)</label>
                                <input id="bukti" type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required class="inp !p-2"></div>
                        </div>
                        <button class="btn btn-primary">Kirim bukti bayar</button>
                    </form>
                @endif
            </section>
        @endif

        @if($reservation->payments->isNotEmpty())
            <section class="panel">
                <h2 class="font-display text-xl font-bold">Riwayat pembayaran</h2>
                <ul class="mt-3 divide-y divide-brand-100 text-sm">
                    @foreach($reservation->payments as $p)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <span>@rp($p->jumlah) via {{ $p->metode_label }}, {{ $p->created_at->translatedFormat('d M Y H:i') }}
                                @if($p->status === 'ditolak' && $p->catatan)<span class="block text-rose-700">Alasan ditolak: {{ $p->catatan }}</span>@endif</span>
                            <x-badge :color="$p->status_color">{{ $p->status_label }}</x-badge>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if(in_array($reservation->status, ['pending', 'confirmed']))
            <form method="POST" action="{{ route('reservasi.batal', $reservation) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                @csrf <button class="btn btn-ghost !text-rose-700">Batalkan reservasi</button>
            </form>
        @endif
    </div>
</div>
@endsection
