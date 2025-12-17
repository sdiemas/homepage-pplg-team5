<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beranda extends Model
{
    protected $table = 'berandas';

    protected $fillable = [
        'title',
        'is_active',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'about',
        'footer_address',
        'footer_email',
        'footer_phone',
        'socials',
        'logo_navbar',
        'logo_footer',
    ];

    protected $casts = [
        'socials'   => 'array',
        'is_active' => 'boolean',
    ];
}
