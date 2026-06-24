<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update violation_types table
        Schema::table('violation_types', function (Blueprint $table) {
            $table->integer('discipline_points')->default(0);
            $table->integer('sdi_penalty')->default(0);
        });

        // 2. Create sanksis table
        Schema::create('sanksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->string('kategori'); // Ringan, Sedang, Pemanggilan Wali
            $table->date('tanggal');
            $table->text('keterangan');
            $table->foreignId('musyrif_id')->constrained('users');
            $table->timestamps();
        });

        // 3. Update violations table to link with sanksis
        Schema::table('violations', function (Blueprint $table) {
            $table->foreignId('sanksi_id')->nullable()->constrained('sanksis')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->dropForeign(['sanksi_id']);
            $table->dropColumn('sanksi_id');
        });

        Schema::dropIfExists('sanksis');

        Schema::table('violation_types', function (Blueprint $table) {
            $table->dropColumn(['discipline_points', 'sdi_penalty']);
        });
    }
};
