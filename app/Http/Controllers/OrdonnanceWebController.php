<?php

namespace App\Http\Controllers;

use App\Models\Ordonnance;
use App\Models\Consultation;
use Illuminate\Http\Request;

class OrdonnanceWebController extends Controller
{
    public function index()
    {
        $ordonnances = Ordonnance::with('consultation.patient')->get();
        return view('ordonnances.index', compact('ordonnances'));
    }

    public function create()
    {
        $consultations = Consultation::with(['patient', 'medecin'])->get();
        return view('ordonnances.create', compact('consultations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
        ]);

        $ordonnance = Ordonnance::create([
            'consultation_id' => $request->consultation_id,
            'date_emission' => now(),
        ]);

        return redirect()->route('ordonnances.show', $ordonnance->id)
                         ->with('success', 'Ordonnance créée. Vous pouvez maintenant ajouter des médicaments.');
    }

    public function show($id)
    {
        $ordonnance = Ordonnance::with(['consultation.patient', 'consultation.medecin.specialite', 'lignes.medicament'])->findOrFail($id);
        return view('ordonnances.show', compact('ordonnance'));
    }

    public function edit($id)
    {
        $ordonnance = Ordonnance::findOrFail($id);
        $consultations = Consultation::all();
        return view('ordonnances.edit', compact('ordonnance', 'consultations'));
    }

    public function update(Request $request, $id)
    {
        $ordonnance = Ordonnance::findOrFail($id);
        $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
        ]);
        $ordonnance->update($request->only('consultation_id'));
        return redirect()->route('ordonnances.show', $ordonnance->id)
                         ->with('success', 'Ordonnance mise à jour.');
    }

    public function destroy($id)
    {
        $ordonnance = Ordonnance::findOrFail($id);
        $ordonnance->delete();
        return redirect()->route('ordonnances.index')
                         ->with('success', 'Ordonnance supprimée.');
    }
}