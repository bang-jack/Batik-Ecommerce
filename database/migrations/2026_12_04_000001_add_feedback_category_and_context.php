<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('category', 20)->default('umum')->after('rating');
            $table->foreignId('order_id')->nullable()->after('category')->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->after('order_id')->constrained()->nullOnDelete();
            $table->index(['category', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['product_id']);
            $table->dropIndex(['category', 'created_at']);
            $table->dropColumn(['category', 'order_id', 'product_id']);
        });
    }
};
