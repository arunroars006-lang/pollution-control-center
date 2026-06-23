<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pollution_tests', function (Blueprint $table) {
            $table->string('payment_type', 20)->nullable()->after('remarks');   // cash, card, upi, online, free
            $table->decimal('payment_amount', 10, 2)->nullable()->after('payment_type');
        });
    }

    public function down(): void
    {
        Schema::table('pollution_tests', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'payment_amount']);
        });
    }
};
