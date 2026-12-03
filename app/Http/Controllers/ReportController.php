<?php

namespace App\Http\Controllers;

use App\Exports\OccupancyExport;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\Room;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('staff.laporan.index', $this->data($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->data($request);

        return Pdf::loadView('staff.laporan.pdf', $data)->setPaper('a4')
            ->download('laporan-okupansi-'.$data['dari']->format('Ymd').'-'.$data['sampai']->format('Ymd').'.pdf');
    }

    public function excel(Request $request)
    {
        $data = $this->data($request);

        return Excel::download(new OccupancyExport($data),
            'laporan-okupansi-'.$data['dari']->format('Ymd').'-'.$data['sampai']->format('Ymd').'.xlsx');
    }

    /** Menghitung okupansi harian dan ringkasan untuk rentang tanggal. */
    private function data(Request $request): array
    {
        $v = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $dari = Carbon::parse($v['dari'] ?? now()->startOfMonth())->startOfDay();
        $sampai = Carbon::parse($v['sampai'] ?? now()->endOfMonth())->startOfDay();
        if ($dari->diffInDays($sampai) > 365) {
            $sampai = $dari->copy()->addDays(365);
        }

        $totalKamar = Room::where('status', 'tersedia')->count();

        $reservations = Reservation::with('room')
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->where('check_in', '<=', $sampai->toDateString())
            ->where('check_out', '>', $dari->toDateString())
            ->get();

        $tipe = RoomType::withCount(['rooms as aktif' => fn ($q) => $q->where('status', 'tersedia')])->orderBy('nama')->get();
        $malamPerTipe = $tipe->pluck('id')->mapWithKeys(fn ($id) => [$id => 0])->all();

        $harian = [];
        for ($d = $dari->copy(); $d->lte($sampai); $d->addDay()) {
            $aktif = $reservations->filter(fn ($r) => $r->check_in->lte($d) && $r->check_out->gt($d));
            foreach ($aktif as $r) {
                $malamPerTipe[$r->room->room_type_id] = ($malamPerTipe[$r->room->room_type_id] ?? 0) + 1;
            }
            $harian[] = [
                'tanggal' => $d->copy(),
                'terisi' => $aktif->count(),
                'persen' => $totalKamar ? round($aktif->count() / $totalKamar * 100, 1) : 0,
            ];
        }

        $hari = count($harian);
        $terjual = array_sum(array_column($harian, 'terisi'));
        $kapasitas = $totalKamar * $hari;

        $perTipe = $tipe->map(fn ($t) => [
            'nama' => $t->nama,
            'kamar' => $t->aktif,
            'malam' => $malamPerTipe[$t->id] ?? 0,
            'persen' => $t->aktif && $hari ? round(($malamPerTipe[$t->id] ?? 0) / ($t->aktif * $hari) * 100, 1) : 0,
        ]);

        $ringkas = [
            'hari' => $hari,
            'malam_terjual' => $terjual,
            'kapasitas' => $kapasitas,
            'persen' => $kapasitas ? round($terjual / $kapasitas * 100, 1) : 0,
            'reservasi' => $reservations->count(),
            'dibatalkan' => Reservation::where('status', 'cancelled')
                ->whereBetween('updated_at', [$dari, $sampai->copy()->endOfDay()])->count(),
            'pendapatan' => (int) Payment::where('status', 'terverifikasi')
                ->whereBetween('created_at', [$dari, $sampai->copy()->endOfDay()])->sum('jumlah'),
        ];

        return compact('dari', 'sampai', 'totalKamar', 'harian', 'perTipe', 'ringkas');
    }
}
