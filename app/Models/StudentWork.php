<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentWork extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'type',       // prestasi | proyek
        'description',
        'status',     // pending | ditolak | disetujui
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
