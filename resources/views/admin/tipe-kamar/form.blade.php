@extends('layouts.staff')
@section('title', $type->exists ? 'Ubah tipe kamar' : 'Tambah tipe kamar')
@section('heading', $type->exists ? 'Ubah tipe kamar' : 'Tambah tipe kamar')

@section('content')
<form method="POST" action="{{ $type->exists ? route('admin.tipe-kamar.update', $type) : route('admin.tipe-kamar.store') }}" class="panel max-w-2xl space-y-4">
    @csrf @if($type->exists) @method('PUT') @endif
    <div><label for="nama" class="lbl">Nama tipe</label><input id="nama" name="nama" value="{{ old('nama', $type->nama) }}" required class="inp"></div>
    <div><label for="deskripsi" class="lbl">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="3" class="inp">{{ old('deskripsi', $type->deskripsi) }}</textarea></div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label for="harga_per_malam" class="lbl">Harga per malam (Rp)</label><input id="harga_per_malam" type="number" name="harga_per_malam" min="10000" value="{{ old('harga_per_malam', $type->harga_per_malam) }}" required class="inp"></div>
        <div><label for="kapasitas" class="lbl">Kapasitas tamu</label><input id="kapasitas" type="number" name="kapasitas" min="1" max="10" value="{{ old('kapasitas', $type->kapasitas ?? 2) }}" required class="inp"></div>
    </div>
    <div><label for="fasilitas" class="lbl">Fasilitas (pisahkan dengan koma)</label><input id="fasilitas" name="fasilitas" value="{{ old('fasilitas', $type->fasilitas) }}" class="inp" placeholder="AC, Wi-Fi, TV"></div>
    <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.tipe-kamar.index') }}" class="btn btn-ghost">Batal</a></div>
</form>
@endsection
