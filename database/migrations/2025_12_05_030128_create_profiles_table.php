<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
       Schema::create('profiles', function (Blueprint $table) {
    $table->id();

    $table->longText('about')->nullable();
    $table->string('hero_image')->nullable();

    $table->longText('vision')->nullable();
    $table->longText('mission')->nullable();
    $table->longText('goal')->nullable();

    $table->longText('banner_title')->nullable();
    $table->string('banner_image')->nullable();

    $table->longText('prospects')->nullable(); // json list pekerjaan

    $table->timestamps();
});

    }

    public function down()
    {
        Schema::dropIfExists('profiles');
    }
};
