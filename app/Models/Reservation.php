<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    public const STATUS = [
        'pending'     => ['Menunggu pembayaran', 'amber'],
        'confirmed'   => ['Terkonfirmasi', 'sky'],
        'checked_in'  => ['Sedang menginap', 'violet'],
        'checked_out' => ['Selesai', 'emerald'],
        'cancelled'   => ['Dibatalkan', 'slate'],
    ];

    protected $fillable = [
        'kode', 'user_id', 'room_id', 'dibuat_oleh', 'check_in', 'check_out', 'jumlah_tamu',
        'malam', 'total_harga', 'status', 'catatan', 'checked_in_at', 'checked_out_at',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->whereIn('status', ['pending', 'confirmed', 'checked_in']);
    }

    public function scopeOverlapping(Builder $q, $checkIn, $checkOut): Builder
    {
        return $q->where('check_in', '<', $checkOut)->where('check_out', '>', $checkIn);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'slate';
    }

    public function getTerbayarAttribute(): int
    {
        return (int) $this->payments->where('status', 'terverifikasi')->sum('jumlah');
    }

    public function getSisaAttribute(): int
    {
        return max(0, $this->total_harga - $this->terbayar);
    }

    public function getMenungguVerifikasiAttribute(): bool
    {
        return $this->payments->where('status', 'menunggu')->isNotEmpty();
    }
}
