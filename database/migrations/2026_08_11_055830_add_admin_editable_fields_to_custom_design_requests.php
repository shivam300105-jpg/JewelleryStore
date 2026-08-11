<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->string('metal_colour')->nullable()->after('metal_type');
            $table->decimal('earring_height', 8, 2)->nullable()->after('size');
            $table->decimal('earring_width', 8, 2)->nullable()->after('earring_height');
            $table->decimal('stone_weight_carat', 8, 2)->nullable()->after('stone_carat');
        });

        Schema::create('custom_design_request_stones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_design_request_id')->constrained()->cascadeOnDelete();
            $table->string('stone_type');
            $table->string('stone_count')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_design_request_stones');
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->dropColumn(['metal_colour', 'earring_height', 'earring_width', 'stone_weight_carat']);
        });
    }
};