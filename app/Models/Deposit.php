<?php

namespace App\Models;

use App\Models\User;
use App\Models\WasteType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bank_id',
        'waste_type_id',
        'weight_kg',
        'deposit_date',
        'photo_url',
        'notes',
        'status',
        'ai_scanned',
        'bank_id',
        'co2_saved',   
        'points',  
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'deposit_date' => 'date',
        'ai_scanned' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wasteType()
    {
        return $this->belongsTo(WasteType::class);
    }

    public function getCo2SavedAttribute()
    {
        return $this->weight_kg * $this->wasteType->co2_factor;
    }
    public function getPointsAttribute()
    {
        return $this->weight_kg * $this->wasteType->reward_per_kg;
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
}