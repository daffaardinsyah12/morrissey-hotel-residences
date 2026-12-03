@extends('layouts.staff')
@section('title', $user->exists ? 'Ubah pengguna' : 'Tambah pengguna')
@section('heading', $user->exists ? 'Ubah pengguna' : 'Tambah pengguna')

@section('content')
<form method="POST" action="{{ $user->exists ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}" class="panel max-w-xl space-y-4">
    @csrf @if($user->exists) @method('PUT') @endif
    <div><label for="name" class="lbl">Nama</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required class="inp"></div>
    <div><label for="email" class="lbl">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="inp"></div>
    <div><label for="phone" class="lbl">Telepon</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="inp"></div>
    <div><label for="role" class="lbl">Peran</label>
        <select id="role" name="role" class="inp">
            @foreach(['admin' => 'Admin', 'resepsionis' => 'Resepsionis', 'tamu' => 'Tamu'] as $k => $v)<option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>@endforeach
        </select></div>
    <div><label for="password" class="lbl">Kata sandi {{ $user->exists ? '(kosongkan jika tidak diganti)' : '(min. 8 karakter)' }}</label>
        <input id="password" type="password" name="password" autocomplete="new-password" class="inp" @required(! $user->exists)></div>
    <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.pengguna.index') }}" class="btn btn-ghost">Batal</a></div>
</form>
@endsection
