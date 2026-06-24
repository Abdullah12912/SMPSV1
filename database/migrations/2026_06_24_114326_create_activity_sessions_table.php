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
        Schema::create('activity_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_template_id')->constrained('activity_templates')->cascadeOnDelete();
            $table->date('date');
            $table->string('notes')->nullable();
            $table->timestamps();

            // Prevent duplicate sessions for the same activity on the same date
            $table->unique(['activity_template_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_sessions');
    }
};
