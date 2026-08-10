<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropUnique('wishlists_user_id_product_id_unique');

            $table->foreignId('custom_design_request_id')
                ->nullable()
                ->after('product_id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropForeign(['custom_design_request_id']);
            $table->dropColumn('custom_design_request_id');
            $table->unique(['user_id', 'product_id']);
        });
    }
};