<?php

namespace Database\Seeders;

use App\Models\Branche;
use Illuminate\Database\Seeder;

class BranchesSeeder extends Seeder
{
    public function run(): void
    {
        Branche::insert([
            [
                'naam' => 'Horeca',
                'uitleg' => 'Werken in restaurants, cafés, lunchrooms en snackbars. Denk aan bedienen, afwassen en helpen in de keuken.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Retail',
                'uitleg' => 'Werken in winkels en supermarkten. Je vult vakken, helpt klanten en zit achter de kassa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Bezorging',
                'uitleg' => 'Pakketjes, boodschappen of maaltijden rondbrengen in Haarlem, op de fiets of scooter.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Zorg',
                'uitleg' => 'Helpen in verzorgingshuizen en bij thuiszorg, bijvoorbeeld met eten rondbrengen of activiteiten begeleiden.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Sport',
                'uitleg' => 'Werken bij sportscholen, zwembaden en sportclubs, zoals training geven, de bar of de receptie.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}