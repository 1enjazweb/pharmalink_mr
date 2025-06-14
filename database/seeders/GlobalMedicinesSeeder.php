<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GlobalMedicinesSeeder extends Seeder
{
    public function run()
    {
        $path = database_path('/data/medicines.csv');

        if (!File::exists($path)) {
            $this->command->error("Fichier CSV non trouvé: $path");
            return;
        }

        $rows = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $data = array_map('str_getcsv', $rows);
        $header = array_map('trim', array_shift($data));

        foreach ($data as $row) {
            $row = array_combine($header, $row);

            DB::table('global_medicines')->insert([
                'name' => $row['name'] ?? '',
                'description' => $row['description'] ?? '',
                'manufacturer' => $row['manufacturer'] ?? '',
                'category' => $row['category'] ?? '',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info("✅ Les médicaments ont été insérés avec succès !");
    }
}
