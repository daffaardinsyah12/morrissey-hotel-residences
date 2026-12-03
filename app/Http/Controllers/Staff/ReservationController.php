<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = Reservation::with('user', 'room.type')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kw = $request->q;
                $q->where(fn ($w) => $w->where('kode', 'like', "%{$kw}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$kw}%")));
            })
            ->latest()->paginate(15)->withQueryString();

        return view('staff.reservasi.index', compact('reservations'));
    }

    public function create(Request $request)
    {
        return view('staff.reservasi.create', [
            'types' => RoomType::orderBy('harga_per_malam')->get(),
            'pref' => $request->only('room_type_id', 'check_in', 'check_out', 'tamu'),
        ]);
    }

    /** Reservasi walk-in: dibuat resepsionis untuk tamu di lokasi. */
    public function store(Request $request, BookingService $booking)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'jumlah_tamu' => ['required', 'integer', 'min:1', 'max:10'],
            'metode' => ['required', 'in:tunai,transfer,qris'],
            'sudah_bayar' => ['nullable', 'boolean'],
            'langsung_checkin' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('langsung_checkin') && $data['check_in'] !== today()->toDateString()) {
            throw ValidationException::withMessages(['langsung_checkin' => 'Check-in langsung hanya untuk tamu yang menginap mulai hari ini.']);
        }

        // Pakai akun tamu yang sudah ada (berdasarkan email), kalau tidak buat baru.
        $guest = $data['email'] ? User::where('email', $data['email'])->first() : null;
        if ($guest && $guest->role !== 'tamu') {
            throw ValidationException::withMessages(['email' => 'Email ini milik akun staf. Gunakan email tamu lain.']);
        }
        $guest ??= User::create([
            'name' => $data['name'],
            'email' => $data['email'] ?: 'walkin-'.Str::lower(Str::random(8)).'@walkin.local',
            'phone' => $data['phone'],
            'role' => 'tamu',
            'password' => Str::random(24),
        ]);

        $reservation = $booking->book(
            $guest, (int) $data['room_type_id'], $data['check_in'], $data['check_out'],
            (int) $data['jumlah_tamu'], 'Reservasi walk-in', $request->user(),
        );

        if ($request->boolean('sudah_bayar')) {
            Payment::create([
                'reservation_id' => $reservation->id,
                'jumlah' => $reservation->total_harga,
                'metode' => $data['metode'],
                'status' => 'terverifikasi',
                'diverifikasi_oleh' => $request->user()->id,
            ]);
            $reservation->update(['status' => 'confirmed']);
        }

        if ($request->boolean('langsung_checkin')) {
            $reservation->update(['status' => 'checked_in', 'checked_in_at' => now()]);
        }

        return redirect()->route('staff.reservasi.show', $reservation)->with('success', 'Reservasi walk-in tersimpan.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('user', 'room.type', 'payments.verifier', 'creator');

        return view('staff.reservasi.show', compact('reservation'));
    }

    public function confirm(Reservation $reservation)
    {
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Hanya reservasi berstatus menunggu yang bisa dikonfirmasi.');
        }
        $reservation->update(['status' => 'confirmed']);

        return back()->with('success', 'Reservasi dikonfirmasi.');
    }

    public function checkIn(Reservation $reservation)
    {
        if ($reservation->status !== 'confirmed') {
            return back()->with('error', 'Reservasi harus berstatus terkonfirmasi sebelum check-in.');
        }
        if ($reservation->check_in->isFuture() && ! $reservation->check_in->isToday()) {
            return back()->with('error', 'Tanggal check-in belum tiba.');
        }
        $reservation->update(['status' => 'checked_in', 'checked_in_at' => now()]);

        return back()->with('success', 'Check-in berhasil dicatat.');
    }

    public function checkOut(Reservation $reservation)
    {
        $reservation->load('payments');

        if ($reservation->status !== 'checked_in') {
            return back()->with('error', 'Hanya tamu yang sedang menginap yang bisa check-out.');
        }
        if ($reservation->sisa > 0) {
            return back()->with('error', 'Masih ada sisa tagihan. Lunasi dulu sebelum check-out.');
        }
        $reservation->update(['status' => 'checked_out', 'checked_out_at' => now()]);

        return back()->with('success', 'Check-out berhasil dicatat.');
    }

    public function cancel(Reservation $reservation)
    {
        if (! in_array($reservation->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Reservasi ini tidak bisa dibatalkan.');
        }
        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservasi dibatalkan.');
    }

    /** Catat pembayaran yang diterima langsung di resepsionis. */
    public function recordPayment(Request $request, Reservation $reservation)
    {
        $reservation->load('payments');
        $data = $request->validate([
            'metode' => ['required', 'in:tunai,transfer,qris'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:'.max(1, $reservation->sisa)],
        ]);

        if (in_array($reservation->status, ['cancelled', 'checked_out']) || $reservation->sisa <= 0) {
            return back()->with('error', 'Reservasi ini tidak memiliki tagihan yang bisa dibayar.');
        }

        Payment::create($data + [
            'reservation_id' => $reservation->id,
            'status' => 'terverifikasi',
            'diverifikasi_oleh' => $request->user()->id,
        ]);

        if ($reservation->status === 'pending') {
            $reservation->update(['status' => 'confirmed']);
        }

        return back()->with('success', 'Pembayaran dicatat.');
    }
}
