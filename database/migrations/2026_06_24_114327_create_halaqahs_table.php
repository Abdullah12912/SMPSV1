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
        Schema::create('halaqahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->string('jenis'); // Pagi, Sore
            $table->date('tanggal');
            $table->decimal('ziyadah_pages', 4, 2)->default(0.00);
            $table->decimal('murajaah_pages', 4, 2)->default(0.00);
            $table->text('catatan')->nullable();
            $table->foreignId('musyrif_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // A student can only have one halaqah entry of a specific type per date
            $table->unique(['santri_id', 'jenis', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halaqahs');
    }
};
