@extends('layouts.staff')
@section('title', 'Laporan okupansi')
@section('heading', 'Laporan okupansi')

@section('content')
<form method="GET" class="mb-6 flex flex-wrap items-end gap-3">
    <div><label for="dari" class="lbl">Dari tanggal</label><input id="dari" type="date" name="dari" value="{{ $dari->toDateString() }}" class="inp"></div>
    <div><label for="sampai" class="lbl">Sampai tanggal</label><input id="sampai" type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="inp"></div>
    <button class="btn btn-primary">Tampilkan</button>
    <div class="ml-auto flex gap-2">
        <a href="{{ route('staff.laporan.pdf', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]) }}" class="btn btn-ghost">Cetak PDF</a>
        <a href="{{ route('staff.laporan.excel', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]) }}" class="btn btn-ghost">Ekspor Excel</a>
    </div>
</form>

<div class="grid divide-y divide-brand-100 rounded-2xl border border-brand-100 bg-ivory sm:grid-cols-4 sm:divide-x sm:divide-y-0">
    @foreach([
        ['Okupansi rata-rata', $ringkas['persen'].'%', $ringkas['malam_terjual'].' dari '.$ringkas['kapasitas'].' malam-kamar'],
        ['Reservasi', $ringkas['reservasi'], $ringkas['dibatalkan'].' dibatalkan'],
        ['Kamar aktif', $totalKamar, $ringkas['hari'].' hari dalam periode'],
        ['Pendapatan terverifikasi', 'Rp '.number_format($ringkas['pendapatan'], 0, ',', '.'), 'dari pembayaran yang diverifikasi'],
    ] as [$l, $v, $s])
        <div class="p-5"><p class="text-sm text-brand-600">{{ $l }}</p><p class="mt-1 font-display text-3xl font-bold">{{ $v }}</p><p class="text-xs text-brand-500">{{ $s }}</p></div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-[22rem_1fr]">
    <section class="panel h-fit">
        <h2 class="font-display text-lg font-bold">Per tipe kamar</h2>
        <ul class="mt-4 space-y-4 text-sm">
            @foreach($perTipe as $t)
                <li>
                    <div class="flex justify-between"><span class="font-semibold">{{ $t['nama'] }} <span class="font-normal text-brand-500">({{ $t['kamar'] }} kamar)</span></span><span>{{ $t['persen'] }}%</span></div>
                    <div class="mt-1 h-2 overflow-hidden rounded-full bg-brand-100"><div class="h-full rounded-full bg-brand-600" style="width: {{ min(100, $t['persen']) }}%"></div></div>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="overflow-hidden rounded-2xl border border-brand-100 bg-ivory">
        <div class="max-h-[32rem] overflow-y-auto">
            <table class="min-w-full divide-y divide-brand-100">
                <thead class="sticky top-0 bg-brand-50"><tr><th class="th">Tanggal</th><th class="th">Terisi</th><th class="th w-1/2">Okupansi</th></tr></thead>
                <tbody class="divide-y divide-brand-50">
                    @foreach($harian as $h)
                        <tr>
                            <td class="td whitespace-nowrap">{{ $h['tanggal']->translatedFormat('D, d M Y') }}</td>
                            <td class="td">{{ $h['terisi'] }} / {{ $totalKamar }}</td>
                            <td class="td"><div class="flex items-center gap-3"><div class="h-2 flex-1 overflow-hidden rounded-full bg-brand-100"><div class="h-full rounded-full bg-gold-500" style="width: {{ min(100, $h['persen']) }}%"></div></div><span class="w-12 text-right text-xs">{{ $h['persen'] }}%</span></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
