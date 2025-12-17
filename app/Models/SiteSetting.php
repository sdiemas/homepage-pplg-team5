<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key','value'];
    public $timestamps = true;

    public static function get($key, $default = null)
    {
        $v = static::where('key', $key)->first();
        return $v ? $v->value : $default;
    }
}

