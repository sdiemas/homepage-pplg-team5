<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model
{
    protected $fillable = ['title','slug','cover_image','excerpt','content','published_at'];

    public static function boot()
    {
        parent::boot();
        static::creating(function($model){
            if(empty($model->slug)){
                $model->slug = \Illuminate\Support\Str::slug($model->title).'_'.time();
            }
        });
    }
}
