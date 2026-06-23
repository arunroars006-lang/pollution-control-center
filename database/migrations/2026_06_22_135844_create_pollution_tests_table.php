<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pollution_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('center_id')->constrained()->cascadeOnDelete();
            $table->foreignId('analyser_id')->nullable()->constrained('analysers')->nullOnDelete();
            $table->foreignId('tested_by')->nullable()->constrained('users')->nullOnDelete();

            $table->date('test_date');
            $table->time('test_time')->nullable();
            $table->unsignedInteger('odometer_reading')->nullable();  // km

            // ── Petrol / CNG / LPG readings ───────────────────────────
            $table->decimal('co_percentage', 6, 3)->nullable();    // CO at idle (%)
            $table->decimal('hc_ppm', 8, 1)->nullable();           // Hydrocarbons (ppm)
            $table->decimal('co2_percentage', 6, 3)->nullable();   // CO2 (%)
            $table->decimal('o2_percentage', 6, 3)->nullable();    // O2 (%)
            $table->decimal('lambda', 6, 4)->nullable();           // Air-fuel ratio (λ)
            $table->decimal('co_high_idle', 6, 3)->nullable();     // CO at high idle (%)
            $table->decimal('hc_high_idle', 8, 1)->nullable();     // HC at high idle (ppm)

            // ── Diesel readings ───────────────────────────────────────
            $table->decimal('smoke_opacity', 6, 2)->nullable();    // Smoke opacity (HSU or %)
            $table->string('smoke_unit', 10)->nullable();          // HSU or %

            // ── Limits applied (snapshot at test time) ────────────────
            $table->decimal('co_limit', 6, 3)->nullable();
            $table->decimal('hc_limit', 8, 1)->nullable();
            $table->decimal('smoke_limit', 6, 2)->nullable();

            // ── Result ────────────────────────────────────────────────
            $table->enum('result', ['pass', 'fail'])->default('pass');
            $table->text('failure_reason')->nullable();
            $table->string('certificate_number')->unique()->nullable();
            $table->date('valid_until')->nullable();              // 1 year from test date if pass
            $table->text('remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pollution_tests');
    }
};
