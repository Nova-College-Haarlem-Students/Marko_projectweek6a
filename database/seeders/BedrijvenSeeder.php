<?php

namespace Database\Seeders;

use App\Models\Bedrijf;
use Illuminate\Database\Seeder;

class BedrijvenSeeder extends Seeder
{
    public function run(): void
    {
        // website = null: dit bedrijf heeft geen website
        Bedrijf::insert([
            [
                'naam' => 'Grand Café Spaarnezicht',
                'adres' => 'Spaarne 42, 2011 CH Haarlem',
                'website' => 'https://www.spaarnezicht.example',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Lunchroom De Zoete Inval',
                'adres' => 'Zijlstraat 15, 2011 TK Haarlem',
                'website' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Supermarkt Buurtvers',
                'adres' => 'Rijksstraatweg 210, 2022 DG Haarlem',
                'website' => 'https://www.buurtvers.example',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Boekhandel Het Leesteken',
                'adres' => 'Gierstraat 8, 2011 GA Haarlem',
                'website' => 'https://www.hetleesteken.example',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'FietsKoerier Haarlem',
                'adres' => 'Amsterdamsevaart 120, 2032 EK Haarlem',
                'website' => 'https://www.fietskoerier-haarlem.example',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Pizzeria Bella Vista',
                'adres' => 'Schoterweg 55, 2021 HZ Haarlem',
                'website' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Zorgcentrum De Linde',
                'adres' => 'Kleverlaan 300, 2023 JR Haarlem',
                'website' => 'https://www.zorgcentrum-delinde.example',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Thuiszorg Samen Thuis',
                'adres' => 'Rustenburgerlaan 12, 2025 HA Haarlem',
                'website' => 'https://www.samenthuis.example',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Sportschool FitPlein',
                'adres' => 'Grote Markt 2, 2011 RD Haarlem',
                'website' => 'https://www.fitplein.example',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'naam' => 'Zwembad De Golfslag',
                'adres' => 'Planetenlaan 1, 2024 EN Haarlem',
                'website' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
