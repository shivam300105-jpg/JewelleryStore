<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();   // e.g. 'diamond_rate_per_carat', 'stone_rate_ruby'
            $table->string('label');           // e.g. 'Diamond Rate (per carat)', 'Ruby Rate (per carat)'
            $table->decimal('value', 10, 2);   // the actual rate
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_settings');
    }
};