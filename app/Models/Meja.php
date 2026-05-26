<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meja extends Model
{
    use SoftDeletes;

    protected $table = 'meja';
    protected $primaryKey = 'id_meja';
    public $incrementing = false;

    protected $fillable = [
        'id_meja',
        'nomor_meja',
        'qrcode_token',
        'status',
    ];
}
