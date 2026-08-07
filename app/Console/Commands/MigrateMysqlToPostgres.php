<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateMysqlToPostgres extends Command
{
    protected $signature = 'app:migrate-mysql-to-postgres';
    protected $description = 'Copy data from mysql_source connection into pgsql connection (data-only)';

    // Order matters - parents pehle, phir children (foreign key order)
    protected $tables = [
        'users',
        'categories',
        'products',
        'product_images',
        'product_stones',
        'orders',
        'order_items',
        'cart_items',
        'wishlists',
    ];

    // Jo columns Postgres me boolean type ke hain, unhe explicitly cast karna hoga
    protected $booleanColumns = [
        'products'   => ['is_featured', 'is_daily_wear', 'is_active'],
        'categories' => ['is_active'],
    ];

    public function handle()
    {
        foreach ($this->tables as $table) {
            $this->info("Migrating: {$table}");

            $count = DB::connection('mysql_source')->table($table)->count();

            if ($count === 0) {
                $this->warn("  Skip - no rows in {$table}");
                continue;
            }

            $bar = $this->output->createProgressBar($count);
            $booleanCols = $this->booleanColumns[$table] ?? [];

            DB::connection('mysql_source')->table($table)->orderBy('id')
                ->chunk(500, function ($rows) use ($table, $booleanCols, $bar) {
                    $insertRows = [];

                    foreach ($rows as $row) {
                        $row = (array) $row;

                        foreach ($booleanCols as $col) {
                            if (isset($row[$col])) {
                                $row[$col] = (bool) $row[$col];
                            }
                        }

                        $insertRows[] = $row;
                    }

                    DB::connection('pgsql')->table($table)->insert($insertRows);
                    $bar->advance(count($insertRows));
                });

            $bar->finish();
            $this->newLine();

            // Postgres me id column ka sequence reset karo warna next insert par
            // "duplicate key value violates unique constraint" error aayega
            $hasId = DB::connection('pgsql')->getSchemaBuilder()->hasColumn($table, 'id');
            if ($hasId) {
                DB::connection('pgsql')->statement("
                    SELECT setval(
                        pg_get_serial_sequence('{$table}', 'id'),
                        COALESCE((SELECT MAX(id) FROM {$table}), 1)
                    )
                ");
            }

            $this->info("  Done: {$table}");
        }

        $this->info('All tables migrated successfully!');
    }
}