<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga_per_malam', 'kapasitas', 'fasilitas'];

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function getFasilitasListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->fasilitas))));
    }
}
