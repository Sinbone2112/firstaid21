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
        Schema::create('accident_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
            $table->enum('accident_type', [
                'road_accident',
                'burns',
                'bleeding',
                'electric_shock',
                'fracture',
                'drowning'
            ]);
            $table->text('description');
            $table->enum('severity_level', ['low', 'medium', 'high', 'critical']);
            $table->dateTime('accident_date_time');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('location_text')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('video_path')->nullable();
            $table->enum('status', ['pending', 'under_review', 'dispatched', 'resolved'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accident_reports');
    }
};
