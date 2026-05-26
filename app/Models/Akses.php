<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Akses extends Model
{
    use SoftDeletes;

    protected $table = 'aksess';
    protected $primaryKey = 'id_akses';
    public $incrementing = false;

    protected $fillable = [
        'id_akses',
        'id_role',
        'modul',
        'allowed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }
}
