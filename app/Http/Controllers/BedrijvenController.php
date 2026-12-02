<?php

namespace App\Http\Controllers;

use App\Models\Bedrijf;

class BedrijvenController extends Controller
{
    public function index()
    {
        $bedrijven = Bedrijf::all();

        return view('bedrijven.index', compact('bedrijven'));
    }

    public function show(Bedrijf $bedrijf)
    {
        // vacatures van dit bedrijf meeladen, en per vacature ook de branche
        $bedrijf->load('vacatures.branche');

        return view('bedrijven.show', compact('bedrijf'));
    }
}