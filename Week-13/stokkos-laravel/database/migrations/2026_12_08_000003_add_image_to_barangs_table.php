<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Week 12 - Task 01: Add Image Field (Sprint 10)
 * Menambahkan kolom 'image' (nullable) pada tabel barangs untuk menyimpan path file storage.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('image')->nullable()->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
