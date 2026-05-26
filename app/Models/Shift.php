<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shift extends Model
{
    use SoftDeletes;

    protected $table = 'shift';
    protected $primaryKey = 'id_shift';
    public $incrementing = false;

    protected $fillable = [
        'id_shift',
        'id_user',
        'jam_mulai',
        'jam_selesai',
        'cash_masuk',
        'qris_masuk',
        'total_masuk',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
