<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/** Reservasi dari sisi tamu. */
class ReservationController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'tamu' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $type = RoomType::findOrFail($data['room_type_id']);
        $tersisa = Room::where('room_type_id', $type->id)->available($data['check_in'], $data['check_out'])->count();

        if ($tersisa === 0) {
            return redirect()->route('home', $request->only('check_in', 'check_out', 'tamu'))
                ->with('error', "Kamar {$type->nama} sudah penuh pada tanggal itu.");
        }

        $malam = (int) Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));

        return view('reservasi.create', [
            'type' => $type,
            'checkIn' => Carbon::parse($data['check_in']),
            'checkOut' => Carbon::parse($data['check_out']),
            'malam' => $malam,
            'total' => $malam * $type->harga_per_malam,
            'tamu' => (int) ($data['tamu'] ?? 1),
        ]);
    }

    public function store(Request $request, BookingService $booking)
    {
        $data = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'jumlah_tamu' => ['required', 'integer', 'min:1', 'max:10'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $reservation = $booking->book(
            $request->user(), (int) $data['room_type_id'], $data['check_in'], $data['check_out'],
            (int) $data['jumlah_tamu'], $data['catatan'] ?? null,
        );

        return redirect()->route('reservasi.show', $reservation)
            ->with('success', 'Reservasi dibuat. Selesaikan pembayaran dengan mengunggah bukti bayar.');
    }

    public function index(Request $request)
    {
        $reservations = $request->user()->reservations()
            ->with('room.type', 'payments')->latest()->paginate(10);

        return view('reservasi.index', compact('reservations'));
    }

    public function show(Request $request, Reservation $reservation)
    {
        $this->ownedBy($request, $reservation);
        $reservation->load('room.type', 'payments');

        return view('reservasi.show', compact('reservation'));
    }

    public function pay(Request $request, Reservation $reservation)
    {
        $this->ownedBy($request, $reservation);
        $reservation->load('payments');

        if (! in_array($reservation->status, ['pending', 'confirmed']) || $reservation->sisa <= 0) {
            return back()->with('error', 'Reservasi ini tidak memerlukan pembayaran lagi.');
        }
        if ($reservation->menunggu_verifikasi) {
            return back()->with('error', 'Bukti bayar sebelumnya masih menunggu verifikasi.');
        }

        $data = $request->validate([
            'metode' => ['required', 'in:transfer,qris'],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        Payment::create([
            'reservation_id' => $reservation->id,
            'jumlah' => $reservation->sisa,
            'metode' => $data['metode'],
            'bukti' => $request->file('bukti')->store('bukti-bayar', 'public'),
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Bukti bayar terkirim. Resepsionis akan memverifikasinya.');
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        $this->ownedBy($request, $reservation);

        if (! in_array($reservation->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Reservasi ini tidak bisa dibatalkan.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservasi dibatalkan.');
    }

    /** Cegah tamu membuka reservasi milik orang lain (IDOR). */
    private function ownedBy(Request $request, Reservation $reservation): void
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);
    }
}
