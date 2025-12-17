<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('footers', function (Blueprint $table) {
        $table->id();
        $table->text('content')->nullable(); // alamat, kontak, dsb (html)
        $table->string('logo')->nullable();
        $table->timestamps();
    });
}

};
