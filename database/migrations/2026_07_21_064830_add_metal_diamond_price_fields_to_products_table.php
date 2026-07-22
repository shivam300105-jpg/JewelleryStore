<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'metal_colour')) {
                $table->string('metal_colour')->nullable();
            }
            if (!Schema::hasColumn('products', 'size')) {
                $table->string('size')->nullable();
            }
            if (!Schema::hasColumn('products', 'diamond_clarity')) {
                $table->string('diamond_clarity')->nullable();
            }
            if (!Schema::hasColumn('products', 'diamond_colour')) {
                $table->string('diamond_colour')->nullable();
            }
            if (!Schema::hasColumn('products', 'diamond_count')) {
                $table->unsignedInteger('diamond_count')->nullable();
            }
            if (!Schema::hasColumn('products', 'diamond_setting')) {
                $table->string('diamond_setting')->nullable();
            }
            if (!Schema::hasColumn('products', 'diamond_shape')) {
                $table->string('diamond_shape')->nullable();
            }
            if (!Schema::hasColumn('products', 'metal_weight')) {
                $table->decimal('metal_weight', 8, 3)->nullable();
            }
            if (!Schema::hasColumn('products', 'metal_rate_per_gram')) {
                $table->decimal('metal_rate_per_gram', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('products', 'stone_value')) {
                $table->decimal('stone_value', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('products', 'making_charges')) {
                $table->decimal('making_charges', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('products', 'gst_percentage')) {
                $table->decimal('gst_percentage', 5, 2)->default(3.00);
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'gst_percentage')) {
                $table->dropColumn('gst_percentage');
            }
        });
    }
};