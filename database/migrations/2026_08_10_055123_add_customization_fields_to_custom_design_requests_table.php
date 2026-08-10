<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->string('metal_type')->nullable()->after('weight_grams');

            $table->boolean('wants_diamond')->default(false)->after('metal_type');
            $table->decimal('diamond_carat', 8, 2)->nullable()->after('wants_diamond');
            $table->integer('diamond_count')->nullable()->after('diamond_carat');
            $table->decimal('diamond_value', 10, 2)->nullable()->after('diamond_count');

            $table->boolean('wants_stone')->default(false)->after('diamond_value');
            $table->string('stone_type')->nullable()->after('wants_stone');
            $table->decimal('stone_carat', 8, 2)->nullable()->after('stone_type');
        });
    }

    public function down(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->dropColumn([
                'metal_type',
                'wants_diamond', 'diamond_carat', 'diamond_count', 'diamond_value',
                'wants_stone', 'stone_type', 'stone_carat',
            ]);
        });
    }
};