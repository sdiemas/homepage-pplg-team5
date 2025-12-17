<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';

    protected $fillable = [
        'about',
        'hero_image',
        'vision',
        'mission',
        'goal',
        'prospects_title',
        'prospects_subtitle',
        'staff_title',
        'staff_subtitle',
    ];
}
