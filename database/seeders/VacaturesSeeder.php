<?php

namespace Database\Seeders;

use App\Models\Bedrijf;
use App\Models\Branche;
use App\Models\Vacature;
use Illuminate\Database\Seeder;

class VacaturesSeeder extends Seeder
{
    public function run(): void
    {
        // Branches en bedrijven opzoeken via hun naam (zoals in ProductsSeeder, H2)
        $horeca = Branche::where('naam', 'Horeca')->first();
        $retail = Branche::where('naam', 'Retail')->first();
        $bezorging = Branche::where('naam', 'Bezorging')->first();
        $zorg = Branche::where('naam', 'Zorg')->first();
        $sport = Branche::where('naam', 'Sport')->first();

        $spaarnezicht = Bedrijf::where('naam', 'Grand Café Spaarnezicht')->first();
        $lunchroomDeZoeteInval = Bedrijf::where('naam', 'Lunchroom De Zoete Inval')->first();
        $supermarktBuurtvers = Bedrijf::where('naam', 'Supermarkt Buurtvers')->first();
        $boekhandelHetLeesteken = Bedrijf::where('naam', 'Boekhandel Het Leesteken')->first();
        $fietskoerierHaarlem = Bedrijf::where('naam', 'FietsKoerier Haarlem')->first();
        $pizzeriaBellaVista = Bedrijf::where('naam', 'Pizzeria Bella Vista')->first();
        $zorgcentrumDeLinde = Bedrijf::where('naam', 'Zorgcentrum De Linde')->first();
        $thuiszorgSamenThuis = Bedrijf::where('naam', 'Thuiszorg Samen Thuis')->first();
        $sportschoolFitplein = Bedrijf::where('naam', 'Sportschool FitPlein')->first();
        $zwembadDeGolfslag = Bedrijf::where('naam', 'Zwembad De Golfslag')->first();

        // uurloon in centen: 1150 = € 11,50. null = uurloon in overleg
        Vacature::insert([
            [
                'titel' => 'Bediening weekend',
                'beschrijving' => 'Je neemt bestellingen op en brengt drankjes en gerechten naar de tafels op het terras aan het Spaarne.',
                'uren_per_week' => 12,
                'minimumleeftijd' => 16,
                'uurloon' => 1150,
                'branche_id' => $horeca?->id,
                'bedrijf_id' => $spaarnezicht?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Afwasser',
                'beschrijving' => 'Je houdt de keuken schoon en zorgt dat er altijd schoon servies klaarstaat. Vooral avonden.',
                'uren_per_week' => 10,
                'minimumleeftijd' => 15,
                'uurloon' => 800,
                'branche_id' => $horeca?->id,
                'bedrijf_id' => $spaarnezicht?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Hulp lunchroom',
                'beschrijving' => 'Broodjes smeren, koffie zetten en afrekenen met klanten in een gezellige lunchroom.',
                'uren_per_week' => 8,
                'minimumleeftijd' => 15,
                'uurloon' => null,
                'branche_id' => $horeca?->id,
                'bedrijf_id' => $lunchroomDeZoeteInval?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Pizzabezorger',
                'beschrijving' => 'Je bezorgt pizza’s in Haarlem-Noord op een elektrische scooter van de zaak. Rijbewijs AM nodig.',
                'uren_per_week' => 15,
                'minimumleeftijd' => 16,
                'uurloon' => 1050,
                'branche_id' => $bezorging?->id,
                'bedrijf_id' => $pizzeriaBellaVista?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Vakkenvuller',
                'beschrijving' => 'Je vult ’s avonds de schappen en zorgt dat de winkel er netjes uitziet voor de volgende dag.',
                'uren_per_week' => 9,
                'minimumleeftijd' => 15,
                'uurloon' => 725,
                'branche_id' => $retail?->id,
                'bedrijf_id' => $supermarktBuurtvers?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Caissière zaterdag',
                'beschrijving' => 'Je helpt klanten bij de kassa en de zelfscanners. Vriendelijk en klantgericht zijn is belangrijk.',
                'uren_per_week' => 8,
                'minimumleeftijd' => 16,
                'uurloon' => 880,
                'branche_id' => $retail?->id,
                'bedrijf_id' => $supermarktBuurtvers?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Winkelhulp boekhandel',
                'beschrijving' => 'Je helpt klanten een boek te kiezen, pakt cadeaus in en zet nieuwe boeken in de kast.',
                'uren_per_week' => 10,
                'minimumleeftijd' => 16,
                'uurloon' => null,
                'branche_id' => $retail?->id,
                'bedrijf_id' => $boekhandelHetLeesteken?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Fietskoerier',
                'beschrijving' => 'Je brengt pakketjes rond door de binnenstad op een bakfiets. Goede conditie is een pre.',
                'uren_per_week' => 16,
                'minimumleeftijd' => 18,
                'uurloon' => 1320,
                'branche_id' => $bezorging?->id,
                'bedrijf_id' => $fietskoerierHaarlem?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Maaltijdhulp',
                'beschrijving' => 'Je brengt maaltijden rond bij de bewoners en helpt met afruimen. Je werkt in een vast team.',
                'uren_per_week' => 12,
                'minimumleeftijd' => 16,
                'uurloon' => 950,
                'branche_id' => $zorg?->id,
                'bedrijf_id' => $zorgcentrumDeLinde?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Activiteitenbegeleider',
                'beschrijving' => 'Je helpt bij spelletjesmiddagen, wandelingen en knutselactiviteiten met de bewoners.',
                'uren_per_week' => 6,
                'minimumleeftijd' => 17,
                'uurloon' => null,
                'branche_id' => $zorg?->id,
                'bedrijf_id' => $zorgcentrumDeLinde?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Huishoudelijke hulp',
                'beschrijving' => 'Je helpt ouderen thuis met lichte klusjes zoals stofzuigen en boodschappen doen.',
                'uren_per_week' => 8,
                'minimumleeftijd' => 18,
                'uurloon' => 1250,
                'branche_id' => $zorg?->id,
                'bedrijf_id' => $thuiszorgSamenThuis?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Receptiemedewerker sportschool',
                'beschrijving' => 'Je ontvangt leden, beantwoordt vragen en houdt de sportzaal opgeruimd.',
                'uren_per_week' => 10,
                'minimumleeftijd' => 16,
                'uurloon' => 900,
                'branche_id' => $sport?->id,
                'bedrijf_id' => $sportschoolFitplein?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Zweminstructeur assistent',
                'beschrijving' => 'Je helpt de zweminstructeur bij zwemlessen voor kinderen. Zwemdiploma’s A, B en C nodig.',
                'uren_per_week' => 6,
                'minimumleeftijd' => 17,
                'uurloon' => 1100,
                'branche_id' => $sport?->id,
                'bedrijf_id' => $zwembadDeGolfslag?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Kassa en kiosk zwembad',
                'beschrijving' => 'Je verkoopt kaartjes, snacks en drankjes in het zwembad in het weekend.',
                'uren_per_week' => 8,
                'minimumleeftijd' => 14,
                'uurloon' => 650,
                'branche_id' => $sport?->id,
                'bedrijf_id' => $zwembadDeGolfslag?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
