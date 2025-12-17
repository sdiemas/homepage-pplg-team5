<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // kalau sudah ada, hapus barisnya
            if (!Schema::hasColumn('profiles', 'about')) {
                $table->longText('about')->nullable()->after('id');
            }

            if (!Schema::hasColumn('profiles', 'hero_image')) {
                $table->string('hero_image')->nullable()->after('about');
            }

            if (!Schema::hasColumn('profiles', 'vision')) {
                $table->text('vision')->nullable()->after('hero_image');
            }

            if (!Schema::hasColumn('profiles', 'mission')) {
                $table->text('mission')->nullable()->after('vision');
            }

            if (!Schema::hasColumn('profiles', 'goal')) {
                $table->text('goal')->nullable()->after('mission');
            }

            // Section PROJECT SISWA
            if (!Schema::hasColumn('profiles', 'project_title')) {
                $table->string('project_title')->nullable()->after('goal');
            }
            if (!Schema::hasColumn('profiles', 'project_subtitle')) {
                $table->text('project_subtitle')->nullable()->after('project_title');
            }
            if (!Schema::hasColumn('profiles', 'project_background_image')) {
                $table->string('project_background_image')->nullable()->after('project_subtitle');
            }

            // PROSPEK
            if (!Schema::hasColumn('profiles', 'prospects_title')) {
                $table->string('prospects_title')->nullable()->after('project_background_image');
            }
            if (!Schema::hasColumn('profiles', 'prospects_subtitle')) {
                $table->text('prospects_subtitle')->nullable()->after('prospects_title');
            }
            if (!Schema::hasColumn('profiles', 'prospects')) {
                $table->json('prospects')->nullable()->after('prospects_subtitle');
            }

            // STAFF SECTION
            if (!Schema::hasColumn('profiles', 'staff_title')) {
                $table->string('staff_title')->nullable()->after('prospects');
            }
            if (!Schema::hasColumn('profiles', 'staff_subtitle')) {
                $table->text('staff_subtitle')->nullable()->after('staff_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'about',
                'hero_image',
                'vision',
                'mission',
                'goal',
                'project_title',
                'project_subtitle',
                'project_background_image',
                'prospects_title',
                'prospects_subtitle',
                'prospects',
                'staff_title',
                'staff_subtitle',
            ]);
        });
    }
};
