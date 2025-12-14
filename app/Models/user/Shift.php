<?php

namespace App\Models\user;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $table = 'shifts'; // Nama tabel
    protected $primaryKey = 'id'; // Primary key
    public $incrementing = true; // Primary key auto-increment
    protected $keyType = 'int'; // Tipe data primary key

    protected $guarded = [];

    public function userShift()
    {
        return $this->belongsTo(UserShift::class, 'shift_id', 'id');
    }
}
