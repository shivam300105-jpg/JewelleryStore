<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_stones', function (Blueprint $table) {
            $table->string('stone_count')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('product_stones', function (Blueprint $table) {
            $table->unsignedInteger('stone_count')->nullable()->change();
        });
    }
};