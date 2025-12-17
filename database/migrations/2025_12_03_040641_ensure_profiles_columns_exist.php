<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('profiles', 'title')) {
                $table->string('title')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'hero_title')) {
                $table->string('hero_title')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'hero_subtitle')) {
                $table->string('hero_subtitle')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'about')) {
                $table->longText('about')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'content')) {
                $table->longText('content')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'hero_image')) {
                $table->string('hero_image')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'footer_address')) {
                $table->text('footer_address')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'footer_email')) {
                $table->string('footer_email')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'footer_phone')) {
                $table->string('footer_phone')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'socials')) {
                // If your MySQL < 5.7, change this to ->text('socials')
                $table->json('socials')->nullable();
            }
            if (!Schema::hasColumn('profiles', 'is_active')) {
                $table->boolean('is_active')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'title')) {
                $table->dropColumn('title');
            }
            if (Schema::hasColumn('profiles', 'hero_title')) {
                $table->dropColumn('hero_title');
            }
            if (Schema::hasColumn('profiles', 'hero_subtitle')) {
                $table->dropColumn('hero_subtitle');
            }
            if (Schema::hasColumn('profiles', 'about')) {
                $table->dropColumn('about');
            }
            if (Schema::hasColumn('profiles', 'content')) {
                $table->dropColumn('content');
            }
            if (Schema::hasColumn('profiles', 'hero_image')) {
                $table->dropColumn('hero_image');
            }
            if (Schema::hasColumn('profiles', 'footer_address')) {
                $table->dropColumn('footer_address');
            }
            if (Schema::hasColumn('profiles', 'footer_email')) {
                $table->dropColumn('footer_email');
            }
            if (Schema::hasColumn('profiles', 'footer_phone')) {
                $table->dropColumn('footer_phone');
            }
            if (Schema::hasColumn('profiles', 'socials')) {
                $table->dropColumn('socials');
            }
            if (Schema::hasColumn('profiles', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
