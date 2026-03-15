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
        Schema::create('clinical_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('accident_report_id')->constrained('accident_reports')->onDelete('cascade');
            $table->foreignId('healthcare_professional_id')->constrained('users')->onDelete('cascade');
            $table->text('clinical_statement');
            $table->text('medical_guidance');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinical_reviews');
    }
};
