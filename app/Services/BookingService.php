<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Membuat reservasi. Kamar dipilih otomatis dari kamar kosong tipe tersebut.
     * Dibungkus transaksi + lockForUpdate supaya dua orang tidak dapat kamar yang sama.
     */
    public function book(
        User $guest,
        int $roomTypeId,
        string $checkIn,
        string $checkOut,
        int $jumlahTamu,
        ?string $catatan = null,
        ?User $creator = null,
        string $status = 'pending',
    ): Reservation {
        return DB::transaction(function () use ($guest, $roomTypeId, $checkIn, $checkOut, $jumlahTamu, $catatan, $creator, $status) {
            $type = RoomType::findOrFail($roomTypeId);

            if ($jumlahTamu > $type->kapasitas) {
                throw ValidationException::withMessages([
                    'jumlah_tamu' => "Tipe {$type->nama} maksimal {$type->kapasitas} tamu.",
                ]);
            }

            $room = Room::where('room_type_id', $type->id)
                ->available($checkIn, $checkOut)
                ->orderBy('nomor')
                ->lockForUpdate()
                ->first();

            if (! $room) {
                throw ValidationException::withMessages([
                    'room_type_id' => "Maaf, kamar {$type->nama} sudah penuh pada tanggal tersebut. Coba tanggal atau tipe lain.",
                ]);
            }

            $malam = (int) Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));

            return Reservation::create([
                'kode' => $this->generateCode(),
                'user_id' => $guest->id,
                'room_id' => $room->id,
                'dibuat_oleh' => $creator?->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'jumlah_tamu' => $jumlahTamu,
                'malam' => $malam,
                'total_harga' => $malam * $type->harga_per_malam,
                'status' => $status,
                'catatan' => $catatan,
            ]);
        });
    }

    private function generateCode(): string
    {
        do {
            $kode = 'RSV-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (Reservation::where('kode', $kode)->exists());

        return $kode;
    }
}
