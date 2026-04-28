<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'co2_factor',
        'reward_per_kg',
        'is_active',
    ];

    protected $casts = [
        'co2_factor' => 'decimal:2',
        'reward_per_kg' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relasi
    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }
}