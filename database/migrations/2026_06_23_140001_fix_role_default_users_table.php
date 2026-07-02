<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan role yang tidak terisi default buyer
        if (!Schema::hasColumn('users', 'role')) {
            return;
        }

        DB::statement("UPDATE users SET role = 'buyer' WHERE role IS NULL");
    }

    public function down(): void
    {
        // tidak perlu rollback data
    }
};



