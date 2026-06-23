<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analysers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');                        // CO, NOx, SO2, PM2.5, etc.
            $table->string('model')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('serial_number')->unique();
            $table->foreignId('center_id')->constrained()->cascadeOnDelete();
            $table->string('location')->nullable();        // Location within center
            $table->date('installation_date')->nullable();
            $table->date('last_calibrated_at')->nullable();
            $table->date('calibration_due_at')->nullable();
            $table->unsignedSmallInteger('calibration_interval_days')->default(90);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysers');
    }
};
