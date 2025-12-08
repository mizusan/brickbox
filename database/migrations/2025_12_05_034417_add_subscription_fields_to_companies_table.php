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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('payment_status')->default('pending')->after('logo');
            $table->timestamp('subscription_expiry')->nullable()->after('payment_status');
            $table->string('razorpay_customer_id')->nullable()->after('subscription_expiry');
            $table->string('razorpay_subscription_id')->nullable()->after('razorpay_customer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'subscription_expiry', 'razorpay_customer_id', 'razorpay_subscription_id']);
        });
    }
};
