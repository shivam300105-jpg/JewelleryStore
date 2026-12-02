<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            // Remove the old PostgreSQL CHECK constraint
            DB::statement("
                ALTER TABLE custom_design_requests
                DROP CONSTRAINT IF EXISTS custom_design_requests_status_check
            ");

            // Convert status column to VARCHAR
            DB::statement("
                ALTER TABLE custom_design_requests
                ALTER COLUMN status TYPE VARCHAR(30),
                ALTER COLUMN status SET NOT NULL,
                ALTER COLUMN status SET DEFAULT 'pending_review'
            ");
        } else {
            Schema::table('custom_design_requests', function (Blueprint $table) {
                $table->string('status', 30)->default('pending_review')->nullable(false)->change();
            });
        }

        // Normalize legacy status values
        DB::table('custom_design_requests')
            ->whereIn('status', ['pending', 'draft', 'approved'])
            ->update(['status' => 'pending_review']);

        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->decimal('admin_metal_weight', 8, 3)
                ->nullable()
                ->after('gross_weight');

            $table->decimal('admin_metal_rate_per_gram', 10, 2)
                ->nullable()
                ->after('admin_metal_weight');

            $table->decimal('admin_discount_amount', 10, 2)
                ->nullable()
                ->after('grand_total');

            $table->timestamp('quoted_at')
                ->nullable()
                ->after('admin_discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('custom_design_requests', function (Blueprint $table) {
            $table->dropColumn([
                'admin_metal_weight',
                'admin_metal_rate_per_gram',
                'admin_discount_amount',
                'quoted_at'
            ]);
        });

        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement("
                ALTER TABLE custom_design_requests
                ALTER COLUMN status TYPE VARCHAR(20),
                ALTER COLUMN status SET NOT NULL,
                ALTER COLUMN status SET DEFAULT 'pending'
            ");
        } else {
            Schema::table('custom_design_requests', function (Blueprint $table) {
                $table->string('status', 20)->default('pending')->nullable(false)->change();
            });
        }
    }
};