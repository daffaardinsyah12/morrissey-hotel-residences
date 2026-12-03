<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        return view('admin.kamar.index', ['rooms' => Room::with('type')->orderBy('nomor')->get()]);
    }

    public function create()
    {
        return view('admin.kamar.form', ['room' => new Room(), 'types' => RoomType::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Room::create($this->validated($request));

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.kamar.form', ['room' => $room, 'types' => RoomType::orderBy('nama')->get()]);
    }

    public function update(Request $request, Room $room)
    {
        $room->update($this->validated($request, $room));

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->exists()) {
            return back()->with('error', 'Kamar ini punya riwayat reservasi. Ubah statusnya menjadi perawatan saja.');
        }
        $room->delete();

        return back()->with('success', 'Kamar dihapus.');
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'nomor' => ['required', 'string', 'max:10', Rule::unique('rooms', 'nomor')->ignore($room?->id)],
            'lantai' => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['required', 'in:tersedia,perawatan'],
        ]);
    }
}
