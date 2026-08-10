<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->string('purity')->nullable()->after('metal_type'); // 18K, 22K, 24K
            $table->string('size')->nullable()->after('purity');
            $table->decimal('gross_weight', 8, 2)->nullable()->after('weight_grams');
            $table->string('gender')->nullable()->after('gross_weight'); // Men, Women, Unisex, Kids

            $table->string('diamond_clarity')->nullable()->after('diamond_count');
            $table->string('diamond_colour')->nullable()->after('diamond_clarity');
            $table->string('diamond_shape')->nullable()->after('diamond_colour');
            $table->string('diamond_setting')->nullable()->after('diamond_shape');
        });
    }

    public function down(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->dropColumn([
                'purity', 'size', 'gross_weight', 'gender',
                'diamond_clarity', 'diamond_colour', 'diamond_shape', 'diamond_setting',
            ]);
        });
    }
};