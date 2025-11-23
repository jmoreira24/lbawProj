<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TechFlowSeeder extends Seeder
{
    public function run(): void
    {
        $schema = env('DB_SCHEMA');
        
        $schemaPath = base_path('database/schema.sql');
        if (file_exists($schemaPath)) {
            $schemaSql = file_get_contents($schemaPath);
            DB::unprepared($schemaSql);
            $this->command->info('Schema created successfully!');
        }

        $populatePath = base_path('database/populate.sql');
        if (file_exists($populatePath)) {
            $populateSql = file_get_contents($populatePath);
            DB::unprepared($populateSql);
            $this->command->info('Database populated successfully!');
        }
    }
}
