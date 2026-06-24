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
        Schema::create('log_pembinaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kasus_pembinaan_id')->constrained('kasus_pembinaans')->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('tindakan');
            $table->text('hasil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_pembinaans');
    }
};
