@extends('layouts.site')
@section('title', 'Konfirmasi pesanan')

@section('content')
<div class="mx-auto grid max-w-4xl gap-6 lg:grid-cols-[1fr_20rem]">
    <form method="POST" action="{{ route('reservasi.store') }}" class="panel space-y-5">
        @csrf
        <h1 class="font-display text-2xl font-bold tracking-tight">Konfirmasi pesanan</h1>
        <input type="hidden" name="room_type_id" value="{{ $type->id }}">
        <input type="hidden" name="check_in" value="{{ $checkIn->toDateString() }}">
        <input type="hidden" name="check_out" value="{{ $checkOut->toDateString() }}">

        <div>
            <label for="jumlah_tamu" class="lbl">Jumlah tamu (maks. {{ $type->kapasitas }})</label>
            <input id="jumlah_tamu" type="number" name="jumlah_tamu" min="1" max="{{ $type->kapasitas }}" value="{{ old('jumlah_tamu', min($tamu, $type->kapasitas)) }}" required class="inp max-w-32">
        </div>
        <div>
            <label for="catatan" class="lbl">Catatan untuk resepsionis (opsional)</label>
            <textarea id="catatan" name="catatan" rows="3" maxlength="500" class="inp" placeholder="Misalnya: tiba malam hari, butuh tempat tidur tambahan">{{ old('catatan') }}</textarea>
        </div>
        <button class="btn btn-primary">Buat reservasi</button>
        <p class="text-sm text-brand-600">Anda akan diminta mengunggah bukti bayar setelah reservasi dibuat.</p>
    </form>

    <aside class="keytag h-fit p-6">
        <h2 class="font-display text-2xl font-bold">{{ $type->nama }}</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div class="flex justify-between"><dt class="text-brand-600">Check-in</dt><dd class="font-semibold">{{ $checkIn->translatedFormat('D, d M Y') }}</dd></div>
            <div class="flex justify-between"><dt class="text-brand-600">Check-out</dt><dd class="font-semibold">{{ $checkOut->translatedFormat('D, d M Y') }}</dd></div>
            <div class="flex justify-between"><dt class="text-brand-600">Lama menginap</dt><dd class="font-semibold">{{ $malam }} malam</dd></div>
            <div class="flex justify-between"><dt class="text-brand-600">Harga per malam</dt><dd class="font-semibold">@rp($type->harga_per_malam)</dd></div>
        </dl>
        <div class="mt-5 border-t border-dashed border-brand-200 pt-4">
            <p class="text-sm text-brand-600">Total</p>
            <p class="font-display text-3xl font-bold">@rp($total)</p>
        </div>
    </aside>
</div>
@endsection
