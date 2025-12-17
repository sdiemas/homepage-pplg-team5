<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('vision_missions', function (Blueprint $table) {
        $table->id();
        $table->string('type'); // 'visi' | 'misi' | 'tujuan' atau custom
        $table->string('title');
        $table->text('content')->nullable();
        $table->string('icon')->nullable();
        $table->timestamps();
    });
}

};
