<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $kamarAktif = Room::where('status', 'tersedia')->count();
        $menginap = Reservation::where('status', 'checked_in')->count();

        return view('staff.dashboard', [
            'kamarAktif' => $kamarAktif,
            'menginap' => $menginap,
            'okupansi' => $kamarAktif ? round($menginap / $kamarAktif * 100) : 0,
            'masukHariIni' => Reservation::with('user', 'room.type')
                ->whereIn('status', ['pending', 'confirmed'])->whereDate('check_in', $today)->get(),
            'keluarHariIni' => Reservation::with('user', 'room.type')
                ->where('status', 'checked_in')->whereDate('check_out', '<=', $today)->get(),
            'pembayaran' => Payment::with('reservation.user')->where('status', 'menunggu')->latest()->get(),
        ]);
    }
}
