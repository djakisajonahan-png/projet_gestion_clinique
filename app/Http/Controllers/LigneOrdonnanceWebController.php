<?php

namespace App\Http\Controllers;

use App\Models\LigneOrdonnance;
use App\Models\Ordonnance;
use App\Models\Medicament;
use Illuminate\Http\Request;

class LigneOrdonnanceWebController extends Controller
{
    public function index()
    {
        $lignes = LigneOrdonnance::with(['ordonnance', 'medicament'])->get();
        return view('ligne_ordonnances.index', compact('lignes'));
    }

    public function create()
    {
        $ordonnances = Ordonnance::all();
        $medicaments = Medicament::all();
        return view('ligne_ordonnances.create', compact('ordonnances', 'medicaments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ordonnance_id' => 'required|exists:ordonnances,id',
            'medicament_id' => 'required|exists:medicaments,id',
            'dosage' => 'required|string|max:255',
            'duree' => 'required|string|max:255',
            'instructions' => 'nullable|string'
        ]);

        LigneOrdonnance::create($request->all());
        return redirect()->route('ligne_ordonnances.index')->with('success', 'Ligne d\'ordonnance ajoutée.');
    }

    public function edit($id)
    {
        $ligne = LigneOrdonnance::findOrFail($id);
        $ordonnances = Ordonnance::all();
        $medicaments = Medicament::all();
        return view('ligne_ordonnances.edit', compact('ligne', 'ordonnances', 'medicaments'));
    }

    public function update(Request $request, $id)
    {
        $ligne = LigneOrdonnance::findOrFail($id);
        $request->validate([
            'ordonnance_id' => 'required|exists:ordonnances,id',
            'medicament_id' => 'required|exists:medicaments,id',
            'dosage' => 'required|string|max:255',
            'duree' => 'required|string|max:255',
            'instructions' => 'nullable|string'
        ]);

        $ligne->update($request->all());
        return redirect()->route('ligne_ordonnances.index')->with('success', 'Ligne d\'ordonnance modifiée.');
    }

    public function destroy($id)
    {
        $ligne = LigneOrdonnance::findOrFail($id);
        $ligne->delete();
        return redirect()->route('ligne_ordonnances.index')->with('success', 'Ligne d\'ordonnance supprimée.');
    }

    public function show($id)
    {
        $ligne = LigneOrdonnance::with(['ordonnance', 'medicament'])->findOrFail($id);
        return view('ligne_ordonnances.show', compact('ligne'));
    }
}