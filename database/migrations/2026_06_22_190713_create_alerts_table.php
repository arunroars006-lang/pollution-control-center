<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->nullable()->constrained('monitoring_stations')->nullOnDelete();
            $table->foreignId('pollution_record_id')->nullable()->constrained('pollution_records')->nullOnDelete();
            $table->foreignId('industry_id')->nullable()->constrained('industries')->nullOnDelete();
            $table->string('alert_type', 30)->default('threshold_breach'); // threshold_breach, equipment_fault, maintenance_due, compliance_violation
            $table->string('pollutant', 20)->nullable();        // pm25, pm10, aqi, etc.
            $table->decimal('measured_value', 10, 2)->nullable();
            $table->decimal('threshold_value', 10, 2)->nullable();
            $table->string('severity', 20)->default('medium'); // low, medium, high, critical
            $table->string('status', 20)->default('open');     // open, acknowledged, resolved
            $table->text('message');
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('acknowledged_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('resolved_at')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
