<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'gallery'; // singular, sesuai yang kamu pakai

    protected $fillable = [
        'title',
        'image',
        'category',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Event model: hapus file gambar saat record gallery dihapus
     */
    protected static function booted()
    {
        static::deleting(function (Gallery $gallery) {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }
        });
    }

    // Scope untuk filter berdasarkan kategori
    public function scopeKegiatan($query)
    {
        return $query->where('category', 'kegiatan');
    }

    public function scopePrestasi($query)
    {
        return $query->where('category', 'prestasi');
    }

    // Accessor untuk full image URL
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image);
    }
}
