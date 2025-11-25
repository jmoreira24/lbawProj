<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DatabaseSeeder extends Seeder
{
    // Seed the database with schema and sample data
    public function run(): void
    {
        $schema = env('DB_SCHEMA');
        
        $schemaPath = base_path('database/schema.sql');
        if (file_exists($schemaPath)) {
            $schemaSql = file_get_contents($schemaPath);
            // Raw SQL execution
            DB::unprepared($schemaSql);
            $this->command->info('Schema created successfully!');
        }

        $populatePath = base_path('database/populate.sql');
        if (file_exists($populatePath)) {
            $populateSql = file_get_contents($populatePath);
            // Raw SQL execution
            DB::unprepared($populateSql);
            $this->command->info('Database populated successfully!');
        }
    }
}
