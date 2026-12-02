<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['is_published', 'published_at']);
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('eyebrow')->nullable();
            $table->text('description')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('link_url', 2048)->nullable();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->unsignedTinyInteger('rating');
            $table->text('message');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
            $table->index(['is_approved', 'created_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_number')->nullable()->index();
            $table->timestamp('shipped_at')->nullable();
        });

        DB::table('customers')->select(['id', 'email'])->orderBy('id')->chunk(100, function ($customers): void {
            foreach ($customers as $customer) {
                DB::table('orders')
                    ->whereNull('customer_id')
                    ->where('customer_email', $customer->email)
                    ->update(['customer_id' => $customer->id]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tracking_number', 'shipped_at']);
        });

        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('articles');
    }
};
