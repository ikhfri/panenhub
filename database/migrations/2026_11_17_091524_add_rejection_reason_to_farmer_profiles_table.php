<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('farmer_profiles', 'rejection_reason')) {
            Schema::table('farmer_profiles', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Kolom mungkin sudah ada sebelum migration ini dibuat.
        // Jangan menghapusnya secara otomatis.
    }
};
