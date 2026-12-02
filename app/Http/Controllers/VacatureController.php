<?php

namespace App\Http\Controllers;

use App\Models\Vacature;

class VacatureController extends Controller
{
    public function index()
    {
        // eager loading: branche en bedrijf in één keer meeladen (H5)
        $vacatures = Vacature::with(['branche', 'bedrijf'])->get();

        return view('vacatures.index', compact('vacatures'));
    }

    public function show(Vacature $vacature)
    {
        $vacature->load(['branche', 'bedrijf']);

        return view('vacatures.show', compact('vacature'));
    }
}
