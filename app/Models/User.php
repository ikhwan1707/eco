<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\AiScanLog;
use App\Models\Deposit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'email', 'password', 'role', 'address', 'phone', 'rw_name', 'is_approved'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role'  => 'string',
        'is_approved' => 'boolean',
    ];

    public function isWarga()
    {
        return $this->role === 'warga';
    }
    public function isBank()
    {
        return $this->role === 'mitra';
    }
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function aiScanLogs()
    {
        return $this->hasMany(AiScanLog::class);
    }

    public function getRedirectRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'mitra'  => route('mitra.dashboard'),
            default => route('dashboard'),
        };
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
}