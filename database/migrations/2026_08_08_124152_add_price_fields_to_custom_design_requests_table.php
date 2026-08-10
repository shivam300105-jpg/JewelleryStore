<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->decimal('weight_grams', 8, 2)->after('reference_image');
            $table->decimal('metal_value', 10, 2)->nullable()->after('weight_grams');
            $table->decimal('making_charges', 10, 2)->nullable()->after('metal_value');
            $table->decimal('stone_value', 10, 2)->nullable()->after('making_charges');
            $table->decimal('gst_amount', 10, 2)->nullable()->after('stone_value');
            $table->decimal('grand_total', 10, 2)->nullable()->after('gst_amount');
        });
    }

    public function down(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->dropColumn(['weight_grams', 'metal_value', 'making_charges', 'stone_value', 'gst_amount', 'grand_total']);
        });
    }
};