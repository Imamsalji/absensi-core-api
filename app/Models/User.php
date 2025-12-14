<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\absensi\Absensi;
use App\Models\absensi\Holiday;
use App\Models\absensi\Izin;
use App\Models\user\Departement;
use App\Models\user\UserShift;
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
    protected $fillable = [
        'name',
        'email',
        'password',
        'nip',
        'role',
        'jabatan',
        'department_id',
        'status',

    ];

    public function departemen()
    {
        return $this->hasMany(Departement::class, 'department_id', 'id');
    }


    public function userShift()
    {
        return $this->belongsTo(UserShift::class, 'shift_id', 'id');
    }

    public function izin()
    {
        return $this->belongsTo(Izin::class, 'shift_id', 'id');
    }

    public function holiday()
    {
        return $this->belongsTo(Holiday::class, 'shift_id', 'id');
    }

    public function absensi()
    {
        return $this->belongsTo(Absensi::class, 'shift_id', 'id');
    }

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
    ];
}
