<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUS = [
        'menunggu'      => ['Menunggu verifikasi', 'amber'],
        'terverifikasi' => ['Terverifikasi', 'emerald'],
        'ditolak'       => ['Ditolak', 'rose'],
    ];

    protected $fillable = ['reservation_id', 'jumlah', 'metode', 'bukti', 'status', 'catatan', 'diverifikasi_oleh'];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'slate';
    }

    public function getMetodeLabelAttribute(): string
    {
        return ['transfer' => 'Transfer bank', 'qris' => 'QRIS', 'tunai' => 'Tunai'][$this->metode] ?? $this->metode;
    }
}
