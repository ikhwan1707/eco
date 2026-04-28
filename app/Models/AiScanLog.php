<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiScanLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_url',
        'detected_label',
        'mapped_waste_type',
        'confidence',
    ];

    protected $casts = [
        'confidence' => 'decimal:4',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}