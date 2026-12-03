@extends('layouts.site')
@section('title', 'Cek ketersediaan kamar')

@section('hero')
<section class="mx-auto max-w-7xl px-3 pt-3 sm:px-5">
    <div class="relative isolate overflow-hidden rounded-[2rem] bg-brand-900 shadow-lift">
        <x-foto name="hero.jpg" alt="Morrissey Hotel Residences" class="absolute inset-0 -z-20 h-full w-full scale-105" />
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-900/90 via-brand-900/55 to-brand-900/10"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-900/80 via-transparent to-brand-900/30"></div>

        <div class="grid min-h-[36rem] items-end gap-8 px-6 pb-32 pt-24 sm:px-10 lg:grid-cols-[1fr_auto] lg:px-14">
            <div class="max-w-2xl">
                <span class="eyebrow !text-gold-300 before:!bg-gold-300">Hotel &amp; Residensi</span>
                <h1 class="mt-4 font-display text-4xl font-bold leading-[1.05] text-white sm:text-6xl">
                    Menginap tenang,<br><span class="text-gold-300">pulang berkesan.</span>
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-brand-100 sm:text-lg">Selamat datang di {{ config('app.name') }}. Empat tipe kamar nyaman, cek ketersediaan, pesan online, dan bayar lewat transfer atau QRIS.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#reservasi" class="btn btn-sun">Cek ketersediaan</a>
                    <a href="#kamar" class="btn border border-white/40 bg-white/10 text-white backdrop-blur hover:bg-white/20">Lihat tipe kamar</a>
                </div>
            </div>

            <div class="hidden gap-3 lg:grid">
                @foreach($types->take(4) as $t)
                    <a href="#tipe-{{ \Illuminate\Support\Str::slug($t->nama) }}" class="group flex w-72 items-center gap-3 rounded-2xl border border-white/20 bg-white/10 p-2.5 text-white backdrop-blur-md transition hover:-translate-x-1 hover:bg-white/20">
                        <x-foto name="tipe-{{ \Illuminate\Support\Str::slug($t->nama) }}.jpg" alt="{{ $t->nama }}" class="h-14 !w-16 shrink-0 rounded-xl" />
                        <span class="min-w-0 flex-1 text-sm leading-tight">
                            <span class="block truncate font-bold">{{ $t->nama }}</span>
                            <span class="block truncate text-xs text-brand-100">mulai @rp($t->harga_per_malam)</span>
                        </span>
                        <svg class="h-4 w-4 text-gold-300 transition group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
{{-- Bar reservasi melayang --}}
<section id="reservasi" class="glass scroll-mt-28 rounded-3xl p-4 sm:p-5">
    <form method="GET" action="{{ route('home') }}#kamar" class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_10rem_auto]">
        <div><label for="check_in" class="lbl">Check-in</label><input id="check_in" type="date" name="check_in" min="{{ today()->toDateString() }}" value="{{ $search['check_in'] ?? today()->toDateString() }}" required class="inp"></div>
        <div><label for="check_out" class="lbl">Check-out</label><input id="check_out" type="date" name="check_out" min="{{ today()->addDay()->toDateString() }}" value="{{ $search['check_out'] ?? today()->addDay()->toDateString() }}" required class="inp"></div>
        <div><label for="tamu" class="lbl">Jumlah tamu</label><input id="tamu" type="number" name="tamu" min="1" max="10" value="{{ $search['tamu'] ?? 2 }}" class="inp"></div>
        <button class="btn btn-primary w-full sm:col-span-2 lg:col-span-1 lg:w-auto lg:px-8">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            Cek ketersediaan
        </button>
    </form>
</section>

{{-- Keunggulan layanan --}}
<section class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4">
    @foreach([
        ['Check-in 14.00', 'Masuk kamar mulai pukul 14.00', 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['Check-out 12.00', 'Keluar kamar sebelum pukul 12.00', 'M9 12l2 2 4-4M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['Transfer & QRIS', 'Bayar lewat transfer bank atau QRIS', 'M2 10h20M5 5h14a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3Z'],
        ['Terverifikasi', 'Resepsionis memverifikasi bukti bayar', 'M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3Z'],
    ] as $i => [$judul, $isi, $ikon])
        <div class="reveal flex items-start gap-3 rounded-2xl border border-brand-200/80 bg-ivory/80 p-4 shadow-soft" style="--d: {{ $i * 0.08 }}s">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-600 to-brand-800 text-gold-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}"/></svg>
            </span>
            <span class="min-w-0 text-sm leading-snug"><b class="block text-brand-900">{{ $judul }}</b><span class="text-brand-700">{{ $isi }}</span></span>
        </div>
    @endforeach
</section>

{{-- Sambutan --}}
<section class="reveal mt-14 grid items-center gap-8 lg:grid-cols-[1fr_1.1fr]">
    <div>
        <span class="eyebrow">Tentang kami</span>
        <h2 class="section-title">Selamat datang di {{ config('app.name') }}</h2>
    </div>
    <p class="text-base leading-relaxed text-brand-800">Kami menyediakan kamar bersih dan nyaman untuk liburan, perjalanan dinas, maupun keluarga. Pilih tanggal di kolom reservasi, lihat kamar yang masih kosong, lalu pesan tanpa antre.</p>
</section>

{{-- Tipe kamar --}}
<section id="kamar" class="mt-16 scroll-mt-28">
    <span class="eyebrow">Akomodasi</span>
    @if($search)
        <h2 class="section-title">Kamar untuk {{ \Carbon\Carbon::parse($search['check_in'])->translatedFormat('d M') }} sampai {{ \Carbon\Carbon::parse($search['check_out'])->translatedFormat('d M Y') }}</h2>
        <p class="mt-2 text-brand-700">{{ \Carbon\Carbon::parse($search['check_in'])->diffInDays(\Carbon\Carbon::parse($search['check_out'])) }} malam untuk {{ $search['tamu'] }} tamu. Titik hijau menunjukkan kamar yang masih kosong.</p>
    @else
        <h2 class="section-title">Tipe kamar kami</h2>
        <p class="mt-2 text-brand-700">Isi tanggal di kolom reservasi untuk melihat sisa kamar.</p>
    @endif

    <div class="mt-8 grid gap-6 md:grid-cols-2">
        @forelse($types as $type)
            @php
                $penuh = $search && $type->tersisa === 0;
                $muat = $search ? $type->kapasitas >= $search['tamu'] : true;
                $params = $search ? ['room_type_id' => $type->id] + $search : [];
                $lembur = $search ? \Carbon\Carbon::parse($search['check_in'])->diffInDays(\Carbon\Carbon::parse($search['check_out'])) : 0;
                $total = $type->rooms_count;
                $kosong = $search ? $type->tersisa : $total;
            @endphp
            <article id="tipe-{{ \Illuminate\Support\Str::slug($type->nama) }}" class="keytag reveal group scroll-mt-28 flex flex-col overflow-hidden hover:-translate-y-1 hover:shadow-lift {{ $penuh || ! $muat ? 'opacity-70' : '' }}" style="--d: {{ ($loop->index % 2) * 0.08 }}s">
                <div class="relative h-60 overflow-hidden">
                    <x-foto name="tipe-{{ \Illuminate\Support\Str::slug($type->nama) }}.jpg" alt="Kamar {{ $type->nama }}" class="h-full w-full transition duration-700 group-hover:scale-110" />
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-900/70 via-transparent to-transparent"></div>
                    <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-brand-900/70 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                        <svg class="h-3.5 w-3.5 text-gold-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                        Maks. {{ $type->kapasitas }} tamu
                    </span>
                    @if($search)
                        <span class="absolute right-4 top-4 rounded-full px-3 py-1 text-xs font-bold {{ $penuh ? 'bg-rose-600 text-white' : ($muat ? 'bg-gold-400 text-brand-900' : 'bg-amber-500 text-white') }}">{{ $penuh ? 'Penuh' : ($muat ? 'Tersedia' : 'Kapasitas kurang') }}</span>
                    @endif
                    <h3 class="absolute bottom-4 left-5 font-display text-3xl font-bold text-white drop-shadow">{{ $type->nama }}</h3>
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex flex-wrap items-center gap-1">
                        @for($i = 1; $i <= $total; $i++)<span class="h-2.5 w-2.5 rounded-full {{ $i <= $kosong ? 'bg-brand-500' : 'bg-brand-200' }}"></span>@endfor
                        <span class="ml-2 text-xs font-semibold text-brand-600">{{ $total }} kamar</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-brand-800">{{ $type->deskripsi }}</p>
                    <ul class="mb-6 mt-4 flex flex-wrap gap-1.5">@foreach($type->fasilitas_list as $f)<li class="rounded-full border border-brand-200 bg-mint px-3 py-1 text-xs font-semibold text-brand-700">{{ $f }}</li>@endforeach</ul>
                    <div class="mt-auto border-t border-brand-200/80 pt-5">
                        <p class="font-display text-2xl font-bold text-brand-800">@rp($type->harga_per_malam)<span class="font-sans text-sm font-medium text-brand-600"> / malam</span></p>
                        @if($search)
                            @if($penuh)<p class="mt-2 text-sm font-semibold text-rose-700">Penuh pada tanggal ini</p>
                            @elseif(! $muat)<p class="mt-2 text-sm font-semibold text-amber-700">Kapasitas kurang untuk {{ $search['tamu'] }} tamu</p>
                            @else
                                <p class="mt-2 text-sm text-brand-700">Sisa {{ $type->tersisa }} kamar. Total <b>@rp($type->harga_per_malam * $lembur)</b></p>
                                @auth
                                    <a href="{{ auth()->user()->isStaff() ? route('staff.reservasi.create', $params) : route('reservasi.create', $params) }}" class="btn btn-primary mt-4 w-full">{{ auth()->user()->isStaff() ? 'Buat reservasi walk-in' : 'Pesan kamar ini' }}</a>
                                @else
                                    <a href="{{ route('reservasi.create', $params) }}" class="btn btn-primary mt-4 w-full">Pesan kamar ini</a>
                                @endauth
                            @endif
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full text-brand-700">Belum ada tipe kamar. Admin dapat menambahkannya di panel staf.</p>
        @endforelse
    </div>
</section>

{{-- Fasilitas --}}
<section id="fasilitas" class="mt-20 scroll-mt-28">
    <span class="eyebrow">Kenyamanan</span>
    <h2 class="section-title">Fasilitas</h2>
    <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['fasilitas-wifi.jpg', 'Wi-Fi cepat', 'M5 12.55a11 11 0 0 1 14 0M8.5 16a6 6 0 0 1 7 0M2 8.8a15 15 0 0 1 20 0M12 20h.01'],
            ['fasilitas-ac.jpg', 'AC di semua kamar', 'M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2M9.6 4.6A2 2 0 1 1 11 8H2M12.6 19.4A2 2 0 1 0 14 16H2'],
            ['fasilitas-sarapan.jpg', 'Sarapan pagi', 'M17 8h1a4 4 0 1 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4ZM6 2v2M10 2v2M14 2v2'],
            ['fasilitas-resepsionis.jpg', 'Resepsionis', 'M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0'],
        ] as $i => [$foto, $nama, $ikon])
            <div class="reveal group relative h-64 overflow-hidden rounded-2xl shadow-soft" style="--d: {{ $i * 0.08 }}s">
                <x-foto name="{{ $foto }}" alt="{{ $nama }}" class="absolute inset-0 h-full w-full transition duration-700 group-hover:scale-110" />
                <div class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/25 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 flex items-center gap-3 p-4 text-white">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-400 text-brand-900 shadow-lg transition group-hover:-translate-y-1">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}"/></svg>
                    </span>
                    <span class="text-sm font-bold leading-tight">{{ $nama }}</span>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Galeri --}}
<section id="galeri" class="mt-20 scroll-mt-28">
    <span class="eyebrow">Momen</span>
    <h2 class="section-title">Galeri foto</h2>
    <div class="mt-8 grid grid-cols-2 gap-3 md:auto-rows-[11rem] md:grid-cols-4">
        @foreach([
            ['galeri-1.jpg', 'Lobi hotel', 'col-span-2 row-span-2 h-72 md:h-auto'],
            ['galeri-2.jpg', 'Restoran', 'h-40 md:h-auto'],
            ['galeri-3.jpg', 'Kolam renang', 'h-40 md:h-auto'],
            ['galeri-4.jpg', 'Tampak hotel malam hari', 'h-40 md:h-auto'],
            ['galeri-5.jpg', 'Kamar mandi', 'h-40 md:h-auto'],
            ['galeri-6.jpg', 'Lorong hotel', 'h-40 md:h-auto'],
            ['galeri-7.jpg', 'Taman hotel', 'h-40 md:h-auto'],
            ['galeri-8.jpg', 'Area santai', 'col-span-2 h-40 md:h-auto'],
        ] as $i => [$foto, $alt, $kelas])
            <figure class="reveal group relative overflow-hidden rounded-2xl shadow-soft {{ $kelas }}" style="--d: {{ ($i % 4) * 0.06 }}s">
                <x-foto name="{{ $foto }}" alt="{{ $alt }}" class="absolute inset-0 h-full w-full transition duration-700 group-hover:scale-110" />
                <div class="absolute inset-0 bg-gradient-to-t from-brand-900/80 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></div>
                <figcaption class="absolute bottom-3 left-4 translate-y-2 text-sm font-semibold text-white opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">{{ $alt }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endsection
