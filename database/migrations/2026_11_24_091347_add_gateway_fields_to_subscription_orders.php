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
        Schema::table('subscription_orders', function (Blueprint $table) {
            $table->string('payment_provider', 30)->nullable()->after('payment_method');
            $table->string('gateway_reference')->nullable()->unique()->after('payment_provider');
            $table->timestamp('paid_at')->nullable()->after('gateway_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_orders', function (Blueprint $table) {
            $table->dropColumn(['payment_provider', 'gateway_reference', 'paid_at']);
        });
    }
};
