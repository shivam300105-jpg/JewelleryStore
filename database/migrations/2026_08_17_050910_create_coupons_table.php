<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['percentage', 'fixed']); // percentage off, ya fixed rupee amount off
            $table->decimal('value', 10, 2); // 10 (%) ya 500 (₹) — type ke hisab se
            $table->decimal('min_order_amount', 10, 2)->nullable(); // kam se kam order value tabhi apply hoga
            $table->decimal('max_discount', 10, 2)->nullable(); // percentage type ke liye discount ki upper limit
            $table->integer('usage_limit')->nullable(); // total kitni baar use ho sakta hai, null = unlimited
            $table->integer('used_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};