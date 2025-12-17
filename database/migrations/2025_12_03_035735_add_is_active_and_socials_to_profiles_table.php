<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // tambahkan tanpa `after()` supaya tidak tergantung kolom lain
            if (!Schema::hasColumn('profiles', 'is_active')) {
                $table->boolean('is_active')->default(false);
            }

            if (!Schema::hasColumn('profiles', 'socials')) {
                // JSON type, compatible MySQL 5.7+; pake TEXT jika older MySQL
                $table->json('socials')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('profiles', 'socials')) {
                $table->dropColumn('socials');
            }
        });
    }
};
