<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Jika sudah ada (hasil migration sebelumnya), maka abaikan dengan check sederhana
            // (Laravel tidak menyediakan conditional schema yang rapi, jadi gunakan asumsi migration belum jalan.)
            $table->string('role')->default('buyer')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};

