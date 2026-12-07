<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alamat extends Model
{
    protected $table = 'alamat';

    public $timestamps = false;

    protected $fillable = [
        'santri_id',
        'jalan',
        'desa',
        'kecamatan',
        'kabupaten',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
