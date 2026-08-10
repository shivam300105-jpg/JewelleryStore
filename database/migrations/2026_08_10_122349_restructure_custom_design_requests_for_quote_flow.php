<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // enum ko string me convert karo taaki naye status values (pending_review, quoted, ordered, rejected) chal sakein
        DB::statement("ALTER TABLE custom_design_requests MODIFY status VARCHAR(30) NOT NULL DEFAULT 'pending_review'");

        // Purane kisi bhi galat/legacy status ko normalize kar do
        DB::table('custom_design_requests')->where('status', 'pending')->orWhere('status', 'draft')->orWhere('status', 'approved')->update(['status' => 'pending_review']);

        Schema::table('custom_design_requests', function (Blueprint $table) {
            // Admin quote-time pricing fields (Product ke pricing structure jaisa)
            $table->decimal('admin_metal_weight', 8, 3)->nullable()->after('gross_weight');
            $table->decimal('admin_metal_rate_per_gram', 10, 2)->nullable()->after('admin_metal_weight');
            $table->decimal('admin_discount_amount', 10, 2)->nullable()->after('grand_total');
            $table->timestamp('quoted_at')->nullable()->after('admin_discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->dropColumn(['admin_metal_weight', 'admin_metal_rate_per_gram', 'admin_discount_amount', 'quoted_at']);
        });

        DB::statement("ALTER TABLE custom_design_requests MODIFY status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
    }
};