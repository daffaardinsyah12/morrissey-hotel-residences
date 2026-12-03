@extends('layouts.staff')
@section('title', 'Kamar')
@section('heading', 'Kamar')

@section('content')
<div class="mb-5 text-right"><a href="{{ route('admin.kamar.create') }}" class="btn btn-primary">Tambah kamar</a></div>
<div class="overflow-x-auto rounded-2xl border border-brand-100 bg-ivory">
    <table class="min-w-full divide-y divide-brand-100">
        <thead class="bg-brand-50"><tr><th class="th">Nomor</th><th class="th">Tipe</th><th class="th">Lantai</th><th class="th">Status</th><th class="th"></th></tr></thead>
        <tbody class="divide-y divide-brand-50">
            @forelse($rooms as $room)
                <tr>
                    <td class="td font-display text-lg font-bold">{{ $room->nomor }}</td>
                    <td class="td">{{ $room->type->nama }}</td>
                    <td class="td">{{ $room->lantai }}</td>
                    <td class="td"><x-badge :color="$room->status === 'tersedia' ? 'emerald' : 'amber'">{{ $room->status === 'tersedia' ? 'Tersedia' : 'Perawatan' }}</x-badge></td>
                    <td class="td whitespace-nowrap text-right">
                        <a href="{{ route('admin.kamar.edit', $room) }}" class="font-semibold text-brand-700 underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.kamar.destroy', $room) }}" class="ml-3 inline" onsubmit="return confirm('Hapus kamar {{ $room->nomor }}?')">@csrf @method('DELETE')
                            <button class="font-semibold text-rose-700 underline">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="td py-10 text-center text-brand-500">Belum ada kamar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
