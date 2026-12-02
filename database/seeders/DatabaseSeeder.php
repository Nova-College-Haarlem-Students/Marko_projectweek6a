<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Volgorde is belangrijk: vacatures verwijzen naar branches en bedrijven
        $this->call([
            BranchesSeeder::class,
            BedrijvenSeeder::class,
            VacaturesSeeder::class,
        ]);
    }
}
