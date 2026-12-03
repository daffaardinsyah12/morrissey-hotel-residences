<table>
    <tr><th colspan="4">Laporan Okupansi {{ config('app.name') }}</th></tr>
    <tr><td colspan="4">Periode: {{ $dari->translatedFormat('d F Y') }} sampai {{ $sampai->translatedFormat('d F Y') }}</td></tr>
    <tr><td colspan="4"></td></tr>

    <tr><th colspan="4">Ringkasan</th></tr>
    <tr><td colspan="2">Jumlah kamar aktif</td><td colspan="2">{{ $totalKamar }}</td></tr>
    <tr><td colspan="2">Jumlah hari</td><td colspan="2">{{ $ringkas['hari'] }}</td></tr>
    <tr><td colspan="2">Malam-kamar terjual</td><td colspan="2">{{ $ringkas['malam_terjual'] }} dari {{ $ringkas['kapasitas'] }}</td></tr>
    <tr><td colspan="2">Okupansi rata-rata</td><td colspan="2">{{ $ringkas['persen'] }}%</td></tr>
    <tr><td colspan="2">Jumlah reservasi</td><td colspan="2">{{ $ringkas['reservasi'] }}</td></tr>
    <tr><td colspan="2">Reservasi dibatalkan</td><td colspan="2">{{ $ringkas['dibatalkan'] }}</td></tr>
    <tr><td colspan="2">Pendapatan (terverifikasi)</td><td colspan="2">Rp {{ number_format($ringkas['pendapatan'], 0, ',', '.') }}</td></tr>
    <tr><td colspan="4"></td></tr>

    <tr><th colspan="4">Okupansi per tipe kamar</th></tr>
    <tr><th>Tipe kamar</th><th>Jumlah kamar</th><th>Malam terjual</th><th>Okupansi (%)</th></tr>
    @foreach($perTipe as $t)
        <tr><td>{{ $t['nama'] }}</td><td>{{ $t['kamar'] }}</td><td>{{ $t['malam'] }}</td><td>{{ $t['persen'] }}</td></tr>
    @endforeach
    <tr><td colspan="4"></td></tr>

    <tr><th colspan="4">Okupansi harian</th></tr>
    <tr><th>Tanggal</th><th>Kamar terisi</th><th>Total kamar</th><th>Okupansi (%)</th></tr>
    @foreach($harian as $h)
        <tr><td>{{ $h['tanggal']->translatedFormat('d M Y') }}</td><td>{{ $h['terisi'] }}</td><td>{{ $totalKamar }}</td><td>{{ $h['persen'] }}</td></tr>
    @endforeach
</table>
