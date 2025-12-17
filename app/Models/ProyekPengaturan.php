<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyekPengaturan extends Model
{
    protected $table = 'proyek_pengaturan';

    protected $fillable = [
        'hero_judul',
        'hero_subjudul',
        'hero_background',
    ];
}
