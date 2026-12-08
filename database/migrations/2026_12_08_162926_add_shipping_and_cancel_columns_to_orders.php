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
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('destination_id')->nullable()->after('shipping_address');
            $table->string('recipient_name')->nullable()->after('customer_phone');
            $table->string('shipping_courier', 50)->nullable()->after('shipping_cost');
            $table->string('shipping_service', 50)->nullable()->after('shipping_courier');
            $table->decimal('shipping_cashback', 12, 2)->default(0)->after('shipping_service');
            $table->string('shipping_etd', 50)->nullable()->after('shipping_cashback');
            $table->dateTime('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('weight_gram')->nullable();   // kosong = pakai berat default
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
