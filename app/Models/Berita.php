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
        'description',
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
            $paths = collect([
                $berita->photo_landscape,
                $berita->photo_square,
                $berita->thumbnail,
            ])->filter()->unique();

            foreach ($paths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        });
    }
}
