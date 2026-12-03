@extends('layouts.staff')
@section('title', $room->exists ? 'Ubah kamar' : 'Tambah kamar')
@section('heading', $room->exists ? 'Ubah kamar '.$room->nomor : 'Tambah kamar')

@section('content')
<form method="POST" action="{{ $room->exists ? route('admin.kamar.update', $room) : route('admin.kamar.store') }}" class="panel max-w-xl space-y-4">
    @csrf @if($room->exists) @method('PUT') @endif
    <div><label for="room_type_id" class="lbl">Tipe kamar</label>
        <select id="room_type_id" name="room_type_id" required class="inp">
            @foreach($types as $t)<option value="{{ $t->id }}" @selected(old('room_type_id', $room->room_type_id) == $t->id)>{{ $t->nama }}</option>@endforeach
        </select></div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label for="nomor" class="lbl">Nomor kamar</label><input id="nomor" name="nomor" value="{{ old('nomor', $room->nomor) }}" required class="inp"></div>
        <div><label for="lantai" class="lbl">Lantai</label><input id="lantai" type="number" name="lantai" min="1" value="{{ old('lantai', $room->lantai ?? 1) }}" required class="inp"></div>
    </div>
    <div><label for="status" class="lbl">Status</label>
        <select id="status" name="status" class="inp">
            <option value="tersedia" @selected(old('status', $room->status ?? 'tersedia') === 'tersedia')>Tersedia</option>
            <option value="perawatan" @selected(old('status', $room->status) === 'perawatan')>Perawatan (tidak bisa dipesan)</option>
        </select></div>
    <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.kamar.index') }}" class="btn btn-ghost">Batal</a></div>
</form>
@endsection
