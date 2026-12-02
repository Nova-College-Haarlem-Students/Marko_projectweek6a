<?php

namespace App\Http\Controllers;

use App\Models\Branche;

class BrancheController extends Controller
{
    public function index()
    {
        $branches = Branche::all();

        return view('branches.index', compact('branches'));
    }

    public function show(Branche $branche)
    {
        // vacatures van deze branche meeladen, en per vacature ook het bedrijf
        $branche->load('vacatures.bedrijf');

        return view('branches.show', compact('branche'));
    }
}
