<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('earring_height', 6, 2)->nullable()->after('size');
            $table->decimal('earring_width', 6, 2)->nullable()->after('earring_height');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['earring_height', 'earring_width']);
        });
    }
};