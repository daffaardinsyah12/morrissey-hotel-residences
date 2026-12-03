<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        return view('admin.tipe-kamar.index', ['types' => RoomType::withCount('rooms')->orderBy('harga_per_malam')->get()]);
    }

    public function create()
    {
        return view('admin.tipe-kamar.form', ['type' => new RoomType()]);
    }

    public function store(Request $request)
    {
        RoomType::create($this->validated($request));

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe kamar ditambahkan.');
    }

    public function edit(RoomType $roomType)
    {
        return view('admin.tipe-kamar.form', ['type' => $roomType]);
    }

    public function update(Request $request, RoomType $roomType)
    {
        $roomType->update($this->validated($request));

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe kamar diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return back()->with('error', 'Tipe ini masih punya kamar. Hapus atau pindahkan kamarnya dulu.');
        }
        $roomType->delete();

        return back()->with('success', 'Tipe kamar dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'harga_per_malam' => ['required', 'integer', 'min:10000', 'max:100000000'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:10'],
            'fasilitas' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
