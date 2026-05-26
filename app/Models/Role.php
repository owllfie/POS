<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'role';
    protected $primaryKey = 'id_role';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_role',
        'role',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'id_role', 'id_role');
    }

    public function permissions()
    {
        return $this->hasMany(Akses::class, 'id_role', 'id_role');
    }
}
