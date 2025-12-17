<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            // hanya tambahkan jika belum ada (menghindari error)
            if (!Schema::hasColumn('profiles', 'title')) {
                $table->string('title')->nullable()->after('id');
            }

            if (!Schema::hasColumn('profiles', 'hero_title')) {
                $table->string('hero_title')->nullable()->after('title');
            }

            if (!Schema::hasColumn('profiles', 'hero_subtitle')) {
                $table->string('hero_subtitle')->nullable()->after('hero_title');
            }

            if (!Schema::hasColumn('profiles', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('hero_subtitle');
            }

            if (!Schema::hasColumn('profiles', 'about')) {
                $table->text('about')->nullable()->after('hero_image');
            }

            if (!Schema::hasColumn('profiles', 'content')) {
                $table->text('content')->nullable()->after('about');
            }

            if (!Schema::hasColumn('profiles', 'footer_address')) {
                $table->text('footer_address')->nullable()->after('content');
            }

            if (!Schema::hasColumn('profiles', 'footer_email')) {
                $table->string('footer_email')->nullable()->after('footer_address');
            }

            if (!Schema::hasColumn('profiles', 'footer_phone')) {
                $table->string('footer_phone')->nullable()->after('footer_email');
            }

            if (!Schema::hasColumn('profiles', 'socials')) {
                $table->json('socials')->nullable()->after('footer_phone');
            }

            if (!Schema::hasColumn('profiles', 'logo_navbar')) {
                $table->string('logo_navbar')->nullable()->after('socials');
            }

            if (!Schema::hasColumn('profiles', 'logo_footer')) {
                $table->string('logo_footer')->nullable()->after('logo_navbar');
            }

            if (!Schema::hasColumn('profiles', 'is_active')) {
                $table->boolean('is_active')->default(false)->after('logo_footer');
            }
        });
    }

    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            // jangan drop kalau lo ragu — tapi sediakan undo
            if (Schema::hasColumn('profiles', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('profiles', 'logo_footer')) {
                $table->dropColumn('logo_footer');
            }
            if (Schema::hasColumn('profiles', 'logo_navbar')) {
                $table->dropColumn('logo_navbar');
            }
            if (Schema::hasColumn('profiles', 'socials')) {
                $table->dropColumn('socials');
            }
            if (Schema::hasColumn('profiles', 'footer_phone')) {
                $table->dropColumn('footer_phone');
            }
            if (Schema::hasColumn('profiles', 'footer_email')) {
                $table->dropColumn('footer_email');
            }
            if (Schema::hasColumn('profiles', 'footer_address')) {
                $table->dropColumn('footer_address');
            }
            if (Schema::hasColumn('profiles', 'content')) {
                $table->dropColumn('content');
            }
            if (Schema::hasColumn('profiles', 'about')) {
                $table->dropColumn('about');
            }
            if (Schema::hasColumn('profiles', 'hero_image')) {
                $table->dropColumn('hero_image');
            }
            if (Schema::hasColumn('profiles', 'hero_subtitle')) {
                $table->dropColumn('hero_subtitle');
            }
            if (Schema::hasColumn('profiles', 'hero_title')) {
                $table->dropColumn('hero_title');
            }
            if (Schema::hasColumn('profiles', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};
