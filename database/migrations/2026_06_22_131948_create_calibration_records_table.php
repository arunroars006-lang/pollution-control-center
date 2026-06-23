<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calibration_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('analyser_id')->constrained()->cascadeOnDelete();
            $table->foreignId('calibrated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('calibration_date');
            $table->string('calibration_type');            // zero, span, multi-point, full, performance-check
            $table->string('technician_name')->nullable();
            $table->string('reference_gas')->nullable();
            $table->decimal('reading_before', 10, 4)->nullable();
            $table->decimal('reading_after', 10, 4)->nullable();
            $table->decimal('expected_value', 10, 4)->nullable();
            $table->decimal('tolerance_limit', 8, 4)->nullable();
            $table->decimal('drift_percentage', 8, 4)->nullable();
            $table->enum('result', ['pass', 'fail', 'conditional'])->default('pass');
            $table->date('next_due_date')->nullable();
            $table->string('certificate_number')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calibration_records');
    }
};
