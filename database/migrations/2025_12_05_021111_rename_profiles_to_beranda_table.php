<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('profiles') && ! Schema::hasTable('beranda')) {
            Schema::rename('profiles', 'beranda');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('beranda') && ! Schema::hasTable('profiles')) {
            Schema::rename('beranda', 'profiles');
        }
    }
};
