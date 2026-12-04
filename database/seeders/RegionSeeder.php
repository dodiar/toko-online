<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['provinces', 'cities', 'districts'] as $table) {
            // Keep foreign keys enabled and retain existing region data on reruns.
            $sql = file_get_contents(database_path('seeders/Unprepared/'.$table.'.sql'));
            DB::unprepared(str_replace('INSERT INTO', 'INSERT IGNORE INTO', $sql));
        }
    }
}
