@extends('layouts.staff')
@section('title', 'Tipe kamar')
@section('heading', 'Tipe kamar')

@section('content')
<div class="mb-5 text-right"><a href="{{ route('admin.tipe-kamar.create') }}" class="btn btn-primary">Tambah tipe kamar</a></div>
<div class="overflow-x-auto rounded-2xl border border-brand-100 bg-ivory">
    <table class="min-w-full divide-y divide-brand-100">
        <thead class="bg-brand-50"><tr><th class="th">Tipe</th><th class="th">Harga / malam</th><th class="th">Kapasitas</th><th class="th">Fasilitas</th><th class="th">Kamar</th><th class="th"></th></tr></thead>
        <tbody class="divide-y divide-brand-50">
            @forelse($types as $t)
                <tr>
                    <td class="td font-semibold">{{ $t->nama }}</td>
                    <td class="td">@rp($t->harga_per_malam)</td>
                    <td class="td">{{ $t->kapasitas }} tamu</td>
                    <td class="td text-brand-600">{{ $t->fasilitas }}</td>
                    <td class="td">{{ $t->rooms_count }}</td>
                    <td class="td whitespace-nowrap text-right">
                        <a href="{{ route('admin.tipe-kamar.edit', $t) }}" class="font-semibold text-brand-700 underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.tipe-kamar.destroy', $t) }}" class="ml-3 inline" onsubmit="return confirm('Hapus tipe {{ $t->nama }}?')">@csrf @method('DELETE')
                            <button class="font-semibold text-rose-700 underline">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="td py-10 text-center text-brand-500">Belum ada tipe kamar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
