<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Proyek extends Model
{
    protected $table = 'proyek';

    protected $fillable = [
        'user_id',
        'judul',
        'nama_siswa',
        'kelas',
        'nis',
        'deskripsi_singkat',
        'deskripsi',
        'link_demo',
        'thumbnail',
        'status',
        'is_published',
        'slug',
        // 'source', // ❗hapus kalau kolomnya memang tidak ada di tabel
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ hanya yang boleh tampil publik
    public function scopePublic(Builder $q): Builder
    {
        return $q->where('status', 'diterima')->where('is_published', 1);
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('status', 'pending');
    }
}
