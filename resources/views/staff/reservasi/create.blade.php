@extends('layouts.staff')
@section('title', 'Reservasi walk-in')
@section('heading', 'Reservasi walk-in')

@section('content')
<form method="POST" action="{{ route('staff.reservasi.store') }}" class="panel max-w-3xl space-y-6">
    @csrf
    <fieldset class="grid gap-4 sm:grid-cols-3">
        <legend class="mb-3 font-display text-lg font-bold">Data tamu</legend>
        <div><label for="name" class="lbl">Nama</label><input id="name" name="name" value="{{ old('name') }}" required class="inp"></div>
        <div><label for="phone" class="lbl">Telepon</label><input id="phone" name="phone" value="{{ old('phone') }}" required class="inp"></div>
        <div><label for="email" class="lbl">Email (opsional)</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="inp"></div>
    </fieldset>

    <fieldset class="grid gap-4 sm:grid-cols-4">
        <legend class="mb-3 font-display text-lg font-bold">Kamar dan tanggal</legend>
        <div class="sm:col-span-2"><label for="room_type_id" class="lbl">Tipe kamar</label>
            <select id="room_type_id" name="room_type_id" required class="inp">
                @foreach($types as $t)
                    <option value="{{ $t->id }}" @selected(old('room_type_id', $pref['room_type_id'] ?? null) == $t->id)>{{ $t->nama }} ({{ 'Rp '.number_format($t->harga_per_malam, 0, ',', '.') }}, maks. {{ $t->kapasitas }} tamu)</option>
                @endforeach
            </select></div>
        <div><label for="check_in" class="lbl">Check-in</label>
            <input id="check_in" type="date" name="check_in" min="{{ today()->toDateString() }}" value="{{ old('check_in', $pref['check_in'] ?? today()->toDateString()) }}" required class="inp"></div>
        <div><label for="check_out" class="lbl">Check-out</label>
            <input id="check_out" type="date" name="check_out" min="{{ today()->addDay()->toDateString() }}" value="{{ old('check_out', $pref['check_out'] ?? today()->addDay()->toDateString()) }}" required class="inp"></div>
        <div><label for="jumlah_tamu" class="lbl">Jumlah tamu</label>
            <input id="jumlah_tamu" type="number" name="jumlah_tamu" min="1" max="10" value="{{ old('jumlah_tamu', $pref['tamu'] ?? 2) }}" required class="inp"></div>
    </fieldset>

    <fieldset class="space-y-3">
        <legend class="mb-3 font-display text-lg font-bold">Pembayaran</legend>
        <div class="max-w-xs"><label for="metode" class="lbl">Metode</label>
            <select id="metode" name="metode" class="inp">
                <option value="tunai">Tunai</option><option value="transfer">Transfer bank</option><option value="qris">QRIS</option>
            </select></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="sudah_bayar" value="1" @checked(old('sudah_bayar')) class="rounded border-brand-300"> Pembayaran penuh sudah diterima (reservasi langsung terkonfirmasi)</label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="langsung_checkin" value="1" @checked(old('langsung_checkin')) class="rounded border-brand-300"> Langsung check-in sekarang (hanya jika menginap mulai hari ini)</label>
    </fieldset>

    <button class="btn btn-primary">Simpan reservasi</button>
</form>
@endsection
