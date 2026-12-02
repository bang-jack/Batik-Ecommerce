<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('subtitle')->nullable();
            $table->string('motif')->nullable();
            $table->string('origin')->nullable();
            $table->text('material')->nullable();
            $table->string('fit')->nullable();
            $table->text('care')->nullable();
            $table->json('tags')->nullable();
            $table->json('colorways')->nullable();
            $table->json('sizes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle',
                'motif',
                'origin',
                'material',
                'fit',
                'care',
                'tags',
                'colorways',
                'sizes',
            ]);
        });
    }
};
