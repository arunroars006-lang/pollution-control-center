<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('industry_type', 50); // factory, power_plant, chemical, textile, cement, paper, etc.
            $table->string('registration_number')->nullable()->unique();
            $table->string('gst_number', 20)->nullable();
            $table->text('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->foreignId('center_id')->nullable()->constrained()->nullOnDelete();
            $table->string('consent_number')->nullable();          // Pollution consent number
            $table->date('consent_issued_at')->nullable();
            $table->date('consent_valid_until')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->string('contact_email')->nullable();
            $table->enum('compliance_status', ['compliant', 'non_compliant', 'under_review', 'exempted'])
                  ->default('under_review');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('industries');
    }
};
