@extends('layouts.staff')
@section('title', 'Semua reservasi')
@section('heading', 'Semua reservasi')

@section('content')
<form method="GET" class="mb-5 flex flex-wrap items-end gap-3">
    <div><label for="q" class="lbl">Cari kode atau nama tamu</label>
        <input id="q" name="q" value="{{ request('q') }}" class="inp w-64"></div>
    <div><label for="status" class="lbl">Status</label>
        <select id="status" name="status" class="inp">
            <option value="">Semua</option>
            @foreach(\App\Models\Reservation::STATUS as $k => [$label])
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select></div>
    <button class="btn btn-primary">Terapkan</button>
    <a href="{{ route('staff.reservasi.index') }}" class="btn btn-ghost">Reset</a>
    <a href="{{ route('staff.reservasi.create') }}" class="btn btn-sun ml-auto">Reservasi walk-in</a>
</form>

<div class="overflow-x-auto rounded-2xl border border-brand-100 bg-ivory">
    <table class="min-w-full divide-y divide-brand-100">
        <thead class="bg-brand-50"><tr>
            <th class="th">Kode</th><th class="th">Tamu</th><th class="th">Kamar</th><th class="th">Menginap</th><th class="th">Total</th><th class="th">Status</th><th class="th"></th>
        </tr></thead>
        <tbody class="divide-y divide-brand-50">
            @forelse($reservations as $r)
                <tr class="hover:bg-brand-50/50">
                    <td class="td font-semibold">{{ $r->kode }}</td>
                    <td class="td">{{ $r->user->name }}</td>
                    <td class="td">{{ $r->room->nomor }} <span class="text-brand-500">{{ $r->room->type->nama }}</span></td>
                    <td class="td whitespace-nowrap">{{ $r->check_in->translatedFormat('d M') }} - {{ $r->check_out->translatedFormat('d M Y') }}</td>
                    <td class="td">@rp($r->total_harga)</td>
                    <td class="td"><x-badge :color="$r->status_color">{{ $r->status_label }}</x-badge></td>
                    <td class="td text-right"><a href="{{ route('staff.reservasi.show', $r) }}" class="font-semibold text-brand-700 underline">Buka</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="td py-10 text-center text-brand-500">Tidak ada reservasi yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $reservations->links() }}</div>
@endsection
