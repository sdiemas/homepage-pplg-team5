<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('profiles', 'title')) {
                $table->string('title')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'about')) {
                $table->longText('about')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'hero_image')) {
                $table->string('hero_image')->nullable();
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
            if (!Schema::hasColumn('profiles', 'banner_title')) {
                $table->string('banner_title')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'banner_image')) {
                $table->string('banner_image')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'prospek_title')) {
                $table->string('prospek_title')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'prospek_subtitle')) {
                $table->string('prospek_subtitle')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'prospects')) {
                $table->json('prospects')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'staff_title')) {
                $table->string('staff_title')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'staff_subtitle')) {
                $table->string('staff_subtitle')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'about',
                'hero_image',
                'vision',
                'mission',
                'goal',
                'banner_title',
                'banner_image',
                'prospek_title',
                'prospek_subtitle',
                'prospects',
                'staff_title',
                'staff_subtitle',
            ]);
        });
    }
};
