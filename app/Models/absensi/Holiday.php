<?php

namespace App\Models\absensi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $table = 'holidays'; // Nama tabel
    protected $primaryKey = 'id'; // Primary key
    public $incrementing = true; // Primary key auto-increment
    protected $keyType = 'int'; // Tipe data primary key

    protected $guarded = [];

    public function user()
    {
        return $this->hasMany(User::class, 'user_id', 'id');
    }
}
