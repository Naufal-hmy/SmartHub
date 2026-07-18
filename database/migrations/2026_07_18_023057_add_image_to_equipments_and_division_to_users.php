<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah image_path di equipments
        Schema::table('equipments', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('description');
        });

        // 2. Tambah division di users
        Schema::table('users', function (Blueprint $table) {
            $table->string('division')->nullable()->after('email');
        });

        // 3. Modifikasi enum role di postgres: drop constraint, alter type (Postgres-specific or Doctrine Dbal)
        // Since enum modification in Laravel with DBAL can be tricky, the easiest way 
        // to change enum constraint is to drop it or change type to string, then redefine.
        // Wait, for Postgres, changing enum in Laravel without DBAL is usually done by dropping and recreating or running raw SQL.
        DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check");
        Schema::table('users', function (Blueprint $table) {
            // Kita drop kolom lama, tambah baru agar bersih (krn data sedikit & ini demo)
            // Tapi agar tidak error krn kita butuh 'admin', kita biarkan role menjadi string saja.
        });
        
        // Let's use a simpler approach for the schema update.
        // Drop the old column and create a new one with the new enum.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['superadmin', 'admin', 'member'])->default('member')->after('division');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipments', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('division');
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'member'])->default('member')->after('email');
        });
    }
};
