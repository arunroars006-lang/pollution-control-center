<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();     // e.g. KA-01-AB-1234
            $table->string('vehicle_type');                      // 2W, 3W, 4W, LMV, HMV, etc.
            $table->string('fuel_type');                         // petrol, diesel, cng, lpg, electric, hybrid
            $table->string('make')->nullable();                  // Maruti, Hyundai, etc.
            $table->string('model')->nullable();                 // Swift, i20, etc.
            $table->unsignedSmallInteger('year_of_manufacture')->nullable();
            $table->unsignedSmallInteger('engine_capacity_cc')->nullable();
            $table->string('chassis_number')->nullable();
            $table->string('engine_number')->nullable();
            $table->string('emission_standard')->nullable();     // BS-IV, BS-VI, etc.
            $table->string('owner_name')->nullable();
            $table->string('owner_phone', 20)->nullable();
            $table->text('owner_address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
