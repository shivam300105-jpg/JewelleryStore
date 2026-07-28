<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_stones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('stone_type');
            $table->unsignedInteger('stone_count')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        // Copy any old single stone_type/stone_count value into the new table
        // so existing products don't lose their current stone data.
        $products = DB::table('products')
            ->whereNotNull('stone_type')
            ->where('stone_type', '!=', '')
            ->get(['id', 'stone_type', 'stone_count']);

        foreach ($products as $product) {
            DB::table('product_stones')->insert([
                'product_id' => $product->id,
                'stone_type' => $product->stone_type,
                'stone_count' => $product->stone_count,
                'order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_stones');
    }
};