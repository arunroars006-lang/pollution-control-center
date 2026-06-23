<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pollution_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('monitoring_stations')->cascadeOnDelete();
            $table->dateTime('recorded_at');
            // Pollutant readings
            $table->decimal('pm25', 8, 2)->nullable();       // µg/m³
            $table->decimal('pm10', 8, 2)->nullable();       // µg/m³
            $table->decimal('no2', 8, 2)->nullable();        // µg/m³
            $table->decimal('so2', 8, 2)->nullable();        // µg/m³
            $table->decimal('co', 8, 2)->nullable();         // mg/m³
            $table->decimal('o3', 8, 2)->nullable();         // µg/m³
            $table->decimal('nh3', 8, 2)->nullable();        // µg/m³
            $table->decimal('pb', 8, 4)->nullable();         // µg/m³ (Lead)
            // AQI
            $table->unsignedSmallInteger('aqi')->nullable();
            $table->string('aqi_category', 20)->nullable();  // good/satisfactory/moderate/poor/very_poor/severe
            // Weather conditions
            $table->decimal('temperature', 5, 2)->nullable();   // °C
            $table->decimal('humidity', 5, 2)->nullable();       // %
            $table->decimal('wind_speed', 6, 2)->nullable();     // km/h
            $table->string('wind_direction', 10)->nullable();
            // Meta
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source', 20)->default('manual'); // manual, automatic
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pollution_records');
    }
};
