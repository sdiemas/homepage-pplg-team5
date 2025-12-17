<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    protected $table = 'berita';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'description_1',
        'description_2',
        'description_3',
        'photo_landscape',
        'photo_square',
        'thumbnail',
        'featured',
    ];

    /**
     * Event model: hapus semua file foto terkait saat berita dihapus
     */
    protected static function booted()
    {
        static::deleting(function (Berita $berita) {
            // Kumpulin semua path foto yang mungkin ada
            $paths = collect([
                $berita->photo_landscape,
                $berita->photo_square,
                $berita->thumbnail,
            ])->filter()->unique(); // unique biar kalau path-nya sama, nggak di-delete dua kali

            foreach ($paths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        });
    }
}
