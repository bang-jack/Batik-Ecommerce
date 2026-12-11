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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('reference')->nullable()->unique()->after('order_id');   // dikirim sebagai order_id
            $table->string('channel_code', 20)->nullable()->after('method');
            $table->string('va_number')->nullable();
            $table->text('qr_string')->nullable();
            $table->string('payment_url')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->decimal('merchant_receives', 14, 2)->nullable();                // nilai bersih setelah biaya gateway
            $table->json('gateway_response')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            //
        });
    }
};
