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
        Schema::create('emergency_dispatches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('accident_report_id')->constrained('accident_reports')->onDelete('cascade');
            $table->foreignId('dispatched_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('assigned_team_member_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', [
                'pending',
                'dispatched',
                'on_the_way',
                'arrived',
                'resolved'
            ])->default('pending');
            $table->dateTime('dispatched_at')->nullable();
            $table->dateTime('arrived_at')->nullable();
            $table->dateTime('resolved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_dispatches');
    }
};
