<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('profiles', function (Blueprint $table) {
        if (!Schema::hasColumn('profiles', 'about')) {
            $table->longText('about')->nullable();
        }

        if (!Schema::hasColumn('profiles', 'vision')) {
            $table->text('vision')->nullable();
        }

        if (!Schema::hasColumn('profiles', 'mission')) {
            $table->text('mission')->nullable();
        }

        if (!Schema::hasColumn('profiles', 'goal')) {
            $table->text('goal')->nullable();
        }

        if (!Schema::hasColumn('profiles', 'hero_image')) {
            $table->string('hero_image')->nullable();
        }

        if (!Schema::hasColumn('profiles', 'banner_title')) {
            $table->string('banner_title')->nullable();
        }

        if (!Schema::hasColumn('profiles', 'banner_image')) {
            $table->string('banner_image')->nullable();
        }

        if (!Schema::hasColumn('profiles', 'prospects')) {
            $table->json('prospects')->nullable();
        }
    });
}

};
