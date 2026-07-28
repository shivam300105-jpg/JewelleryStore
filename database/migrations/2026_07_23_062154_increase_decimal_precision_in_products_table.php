<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('weight_grams', 10, 3)->nullable()->change();
            $table->decimal('metal_weight', 10, 3)->nullable()->change();
            $table->decimal('stone_weight_carat', 10, 3)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('weight_grams', 8, 2)->nullable()->change();
            $table->decimal('metal_weight', 8, 2)->nullable()->change();
            $table->decimal('stone_weight_carat', 8, 2)->nullable()->change();
        });
    }
};