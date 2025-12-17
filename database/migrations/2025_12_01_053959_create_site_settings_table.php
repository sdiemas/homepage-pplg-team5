<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('site_settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique();
        $table->text('value')->nullable();
        $table->timestamps();
    });

    // seed default
    DB::table('site_settings')->insert([
        ['key'=>'social_instagram','value'=>'username_','created_at'=>now(),'updated_at'=>now()],
        ['key'=>'social_tiktok','value'=>'username_','created_at'=>now(),'updated_at'=>now()],
        ['key'=>'social_youtube','value'=>'username_','created_at'=>now(),'updated_at'=>now()],
        ['key'=>'contact_email','value'=>'sekolah@gmail.com','created_at'=>now(),'updated_at'=>now()],
        ['key'=>'contact_phone','value'=>'(089) 001-009-098','created_at'=>now(),'updated_at'=>now()],
    ]);
}

};
