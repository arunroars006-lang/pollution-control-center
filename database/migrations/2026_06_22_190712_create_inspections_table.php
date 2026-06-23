<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('industry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('inspection_date');
            $table->string('inspection_type', 30)->default('routine'); // routine, surprise, complaint, follow_up
            $table->string('status', 20)->default('scheduled');        // scheduled, in_progress, completed, cancelled
            $table->enum('compliance_status', ['compliant', 'non_compliant', 'partially_compliant', 'pending'])
                  ->default('pending');
            $table->text('findings')->nullable();
            $table->text('violations')->nullable();
            $table->text('action_required')->nullable();
            $table->date('action_deadline')->nullable();
            $table->string('report_number')->nullable()->unique();
            $table->boolean('follow_up_required')->default(false);
            $table->date('follow_up_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
