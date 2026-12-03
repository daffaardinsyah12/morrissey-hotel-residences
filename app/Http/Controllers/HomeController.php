<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = null;

        if ($request->filled('check_in') || $request->filled('check_out')) {
            $request->validate([
                'check_in' => ['required', 'date', 'after_or_equal:today'],
                'check_out' => ['required', 'date', 'after:check_in'],
                'tamu' => ['nullable', 'integer', 'min:1', 'max:10'],
            ]);
            $search = [
                'check_in' => $request->query('check_in'),
                'check_out' => $request->query('check_out'),
                'tamu' => (int) $request->query('tamu', 1),
            ];
        }

        $types = RoomType::withCount('rooms')->orderBy('harga_per_malam')->get();
        $jumlahKamar = Room::count();

        if ($search) {
            foreach ($types as $type) {
                $type->tersisa = Room::where('room_type_id', $type->id)
                    ->available($search['check_in'], $search['check_out'])
                    ->count();
            }
        }

        return view('home', compact('types', 'search', 'jumlahKamar'));
    }
}
