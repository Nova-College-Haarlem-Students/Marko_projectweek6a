<?php

namespace App\Http\Controllers;

use App\Models\Bedrijf;
use App\Models\Branche;
use App\Models\Vacature;
use Illuminate\Http\Request;

class VacatureController extends Controller
{
    public function index(Request $request)
    {
        // eager loading: branche en bedrijf in één keer meeladen (H5)
        $query = Vacature::with(['branche', 'bedrijf']);

        // zoeken op titel (H7 opdracht 5)
        if ($request->filled('zoek')) {
            $query->where('titel', 'like', '%' . $request->zoek . '%');
        }

        $vacatures = $query->get();

        return view('vacatures.index', compact('vacatures'));
    }

    public function create()
    {
        $branches = Branche::all();
        $bedrijven = Bedrijf::all();

        return view('vacatures.create', compact('branches', 'bedrijven'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titel'           => 'required|string|max:255',
            'beschrijving'    => 'required|string|max:2000',
            'uren_per_week'   => 'required|integer|min:1|max:40',
            'minimumleeftijd' => 'required|integer|min:13|max:21',
            'uurloon'         => 'nullable|numeric|min:0',
            'branche_id'      => 'required|exists:branches,id',
            'bedrijf_id'      => 'required|exists:bedrijven,id',
        ]);

        // uurloon in euro's omrekenen naar centen; leeg = in overleg (NULL)
        $validated['uurloon'] = $request->filled('uurloon')
            ? (int) round($validated['uurloon'] * 100)
            : null;

        Vacature::create($validated);

        return redirect()->route('vacatures.index')
            ->with('success', 'Vacature succesvol toegevoegd!');
    }

    public function show(Vacature $vacature)
    {
        $vacature->load(['branche', 'bedrijf']);

        return view('vacatures.show', compact('vacature'));
    }

    public function edit(Vacature $vacature)
    {
        $branches = Branche::all();
        $bedrijven = Bedrijf::all();

        return view('vacatures.edit', compact('vacature', 'branches', 'bedrijven'));
    }

    public function update(Request $request, Vacature $vacature)
    {
        $validated = $request->validate([
            'titel'           => 'required|string|max:255',
            'beschrijving'    => 'required|string|max:2000',
            'uren_per_week'   => 'required|integer|min:1|max:40',
            'minimumleeftijd' => 'required|integer|min:13|max:21',
            'uurloon'         => 'nullable|numeric|min:0',
            'branche_id'      => 'required|exists:branches,id',
            'bedrijf_id'      => 'required|exists:bedrijven,id',
        ]);

        $validated['uurloon'] = $request->filled('uurloon')
            ? (int) round($validated['uurloon'] * 100)
            : null;

        $vacature->update($validated);

        return redirect()->route('vacatures.show', $vacature)
            ->with('success', 'Vacature succesvol bijgewerkt!');
    }

    public function destroy(Vacature $vacature)
    {
        $vacature->delete();

        return redirect()->route('vacatures.index')
            ->with('success', 'Vacature succesvol verwijderd.');
    }
}