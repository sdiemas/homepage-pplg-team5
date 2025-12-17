<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('news', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->string('cover_image')->nullable();
        $table->string('excerpt')->nullable();
        $table->longText('content')->nullable();
        $table->timestamp('published_at')->nullable();
        $table->timestamps();
    });
}

};
