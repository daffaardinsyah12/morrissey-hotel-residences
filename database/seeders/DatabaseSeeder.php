<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Akun contoh (kata sandi semua: password) ----
        $admin = User::create(['name' => 'Admin Morrissey', 'email' => 'admin@hotel.test', 'phone' => '081200000001', 'role' => 'admin', 'password' => 'password']);
        User::create(['name' => 'Rina Resepsionis', 'email' => 'resepsionis@hotel.test', 'phone' => '081200000002', 'role' => 'resepsionis', 'password' => 'password']);
        $budi = User::create(['name' => 'Budi Santoso', 'email' => 'tamu@hotel.test', 'phone' => '081200000003', 'role' => 'tamu', 'password' => 'password']);

        $tamu = collect([$budi]);
        foreach ([['Siti Aminah', 'siti@mail.test'], ['Agus Prasetyo', 'agus@mail.test'], ['Dewi Lestari', 'dewi@mail.test'], ['Rizky Ramadhan', 'rizky@mail.test']] as $i => [$n, $e]) {
            $tamu->push(User::create(['name' => $n, 'email' => $e, 'phone' => '0813000000'.$i, 'role' => 'tamu', 'password' => 'password']));
        }

        // ---- Tipe & kamar ----
        $types = [
            ['Standard', 'Kamar nyaman untuk menginap singkat, dengan jendela menghadap taman.', 350000, 2, 'AC, Wi-Fi, TV, Kamar mandi dalam', [101, 102, 103, 104, 105], 1],
            ['Deluxe', 'Lebih luas, ada balkon kecil dan sarapan untuk dua orang.', 550000, 2, 'AC, Wi-Fi, Smart TV, Sarapan, Balkon', [201, 202, 203, 204], 2],
            ['Family', 'Dua tempat tidur dan dapur kecil, cocok untuk keluarga.', 800000, 4, 'AC, Wi-Fi, 2 tempat tidur, Sarapan, Dapur kecil', [301, 302, 303], 3],
            ['Suite', 'Ruang tamu terpisah dan pemandangan kota dari lantai teratas.', 1200000, 3, 'AC, Wi-Fi, Ruang tamu, Bathtub, Sarapan, Pemandangan kota', [401, 402], 4],
        ];
        foreach ($types as [$nama, $desk, $harga, $kap, $fas, $nomor, $lantai]) {
            $t = RoomType::create(['nama' => $nama, 'deskripsi' => $desk, 'harga_per_malam' => $harga, 'kapasitas' => $kap, 'fasilitas' => $fas]);
            foreach ($nomor as $n) {
                Room::create(['room_type_id' => $t->id, 'nomor' => (string) $n, 'lantai' => $lantai, 'status' => $n === 105 ? 'perawatan' : 'tersedia']);
            }
        }

        // ---- Data demo reservasi (supaya laporan langsung ada isinya) ----
        $svc = new BookingService();
        $metode = ['transfer', 'qris', 'tunai'];
        $k = 0;

        // [tipe, offset check-in dari hari ini, malam, status, status bayar]
        $demo = [
            ['Standard', -26, 2, 'checked_out', 'terverifikasi'], ['Deluxe', -24, 3, 'checked_out', 'terverifikasi'],
            ['Standard', -21, 2, 'checked_out', 'terverifikasi'], ['Family', -20, 4, 'checked_out', 'terverifikasi'],
            ['Suite', -18, 2, 'checked_out', 'terverifikasi'], ['Deluxe', -15, 2, 'checked_out', 'terverifikasi'],
            ['Standard', -12, 3, 'checked_out', 'terverifikasi'], ['Family', -9, 2, 'checked_out', 'terverifikasi'],
            ['Deluxe', -7, 2, 'checked_out', 'terverifikasi'], ['Standard', -5, 2, 'checked_out', 'terverifikasi'],
            ['Suite', -3, 2, 'checked_out', 'terverifikasi'], ['Deluxe', -1, 3, 'checked_in', 'terverifikasi'],
            ['Standard', 0, 2, 'confirmed', 'terverifikasi'], ['Family', 2, 3, 'confirmed', 'terverifikasi'],
            ['Standard', 4, 2, 'pending', 'menunggu'], ['Deluxe', 6, 2, 'pending', null],
            ['Standard', -10, 2, 'cancelled', null],
        ];

        // Tahap 1: semua dipesan sebagai "pending" agar tiap kamar tidak ditumpuk. Tahap 2: status diatur.
        $created = [];
        foreach ($demo as [$tipe, $off, $malam, $status, $bayar]) {
            $in = now()->addDays($off)->toDateString();
            $out = now()->addDays($off + $malam)->toDateString();
            $typeId = RoomType::where('nama', $tipe)->value('id');
            $guest = $tamu[$k % $tamu->count()];
            $k++;

            $r = $svc->book($guest, $typeId, $in, $out, 2, null, null, 'pending');
            $created[] = [$r, $in, $out, $off, $status, $bayar];
        }

        foreach ($created as $k => [$r, $in, $out, $off, $status, $bayar]) {
            $update = ['status' => $status];
            if (in_array($status, ['checked_in', 'checked_out'])) {
                $update['checked_in_at'] = $in.' 14:00:00';
            }
            if ($status === 'checked_out') {
                $update['checked_out_at'] = $out.' 11:00:00';
            }
            $r->update($update);

            if ($bayar) {
                Payment::unguarded(fn () => Payment::create([
                    'reservation_id' => $r->id,
                    'jumlah' => $r->total_harga,
                    'metode' => $metode[$k % 3],
                    'status' => $bayar,
                    'diverifikasi_oleh' => $bayar === 'terverifikasi' ? $admin->id : null,
                    'created_at' => now()->addDays($off - 1),
                ]));
            }
        }
    }
}
