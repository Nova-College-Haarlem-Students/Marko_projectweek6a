<?php

use App\Models\Bedrijf;
use App\Models\Branche;
use App\Models\Vacature;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders vacancies with their company and branch', function () {
    $branche = Branche::create([
        'naam' => 'Horeca',
        'uitleg' => 'Werk in de horeca.',
    ]);

    $bedrijf = Bedrijf::create([
        'naam' => 'Grand Café Spaarnezicht',
        'adres' => 'Spaarne 42, Haarlem',
        'website' => null,
    ]);

    Vacature::create([
        'titel' => 'Bediening weekend',
        'beschrijving' => 'Bedien gasten in het weekend.',
        'uren_per_week' => 12,
        'minimumleeftijd' => 16,
        'uurloon' => 1150,
        'branche_id' => $branche->id,
        'bedrijf_id' => $bedrijf->id,
    ]);

    $response = $this->get(route('vacatures.index'));

    $response
        ->assertOk()
        ->assertSee('Bediening weekend')
        ->assertSee('Grand Café Spaarnezicht')
        ->assertSee('Horeca');
});
