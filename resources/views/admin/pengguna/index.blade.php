@extends('layouts.staff')
@section('title', 'Pengguna')
@section('heading', 'Pengguna')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex items-center gap-2">
        <label for="role" class="text-sm font-semibold">Peran</label>
        <select id="role" name="role" onchange="this.form.submit()" class="inp !w-auto">
            <option value="">Semua</option>
            @foreach(['admin' => 'Admin', 'resepsionis' => 'Resepsionis', 'tamu' => 'Tamu'] as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach
        </select>
    </form>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary">Tambah pengguna</a>
</div>
<div class="overflow-x-auto rounded-2xl border border-brand-100 bg-ivory">
    <table class="min-w-full divide-y divide-brand-100">
        <thead class="bg-brand-50"><tr><th class="th">Nama</th><th class="th">Email</th><th class="th">Telepon</th><th class="th">Peran</th><th class="th"></th></tr></thead>
        <tbody class="divide-y divide-brand-50">
            @foreach($users as $u)
                <tr>
                    <td class="td font-semibold">{{ $u->name }}</td>
                    <td class="td">{{ $u->email }}</td>
                    <td class="td">{{ $u->phone ?: '-' }}</td>
                    <td class="td"><x-badge :color="['admin' => 'violet', 'resepsionis' => 'sky', 'tamu' => 'slate'][$u->role]">{{ $u->role_label }}</x-badge></td>
                    <td class="td whitespace-nowrap text-right">
                        <a href="{{ route('admin.pengguna.edit', $u) }}" class="font-semibold text-brand-700 underline">Ubah</a>
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="ml-3 inline" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">@csrf @method('DELETE')
                                <button class="font-semibold text-rose-700 underline">Hapus</button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $users->links() }}</div>
@endsection
