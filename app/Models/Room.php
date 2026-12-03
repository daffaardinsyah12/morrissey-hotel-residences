<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['room_type_id', 'nomor', 'lantai', 'status'];

    public function type(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Kamar yang bisa dipesan pada rentang tanggal: tidak sedang perawatan
     * dan tidak punya reservasi aktif yang bentrok (anti double-booking).
     */
    public function scopeAvailable(Builder $query, $checkIn, $checkOut): Builder
    {
        return $query->where('status', 'tersedia')
            ->whereDoesntHave('reservations', fn ($r) => $r->active()->overlapping($checkIn, $checkOut));
    }
}
