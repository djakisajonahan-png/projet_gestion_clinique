<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\Medecin;
use Illuminate\Http\Request;

class ConsultationWebController extends Controller
{
    public function index()
    {
        $consultations = Consultation::with(['rendezVous.patient', 'rendezVous.medecin'])->get();
        return view('consultations.index', compact('consultations'));
    }

    public function create()
    {
        $rendez_vous = RendezVous::with(['patient', 'medecin'])->where('statut', '!=', 'annule')->get();
        return view('consultations.create', compact('rendez_vous'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rendez_vous_id' => 'required|exists:rendez_vous,id|unique:consultations,rendez_vous_id',
            'diagnostic' => 'required|string',
            'traitement_prescrit' => 'nullable|string',
            'poids' => 'nullable|numeric|min:0|max:300',
            'taille' => 'nullable|numeric|min:0|max:250',
            'pression_arterielle' => 'nullable|string'
        ]);

        Consultation::create($request->all());

        // Mettre à jour le statut du rendez-vous
        $rdv = RendezVous::find($request->rendez_vous_id);
        $rdv->update(['statut' => 'termine']);

        return redirect()->route('consultations.index')->with('success', 'Consultation ajoutée avec succès.');
    }

    public function edit($id)
    {
        $consultation = Consultation::findOrFail($id);
        $rendez_vous = RendezVous::with(['patient', 'medecin'])->get();
        return view('consultations.edit', compact('consultation', 'rendez_vous'));
    }

    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);
        $request->validate([
            'rendez_vous_id' => 'required|exists:rendez_vous,id|unique:consultations,rendez_vous_id,' . $consultation->id,
            'diagnostic' => 'required|string',
            'traitement_prescrit' => 'nullable|string',
            'poids' => 'nullable|numeric|min:0|max:300',
            'taille' => 'nullable|numeric|min:0|max:250',
            'pression_arterielle' => 'nullable|string'
        ]);

        $consultation->update($request->all());
        return redirect()->route('consultations.index')->with('success', 'Consultation modifiée avec succès.');
    }

    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();
        return redirect()->route('consultations.index')->with('success', 'Consultation supprimée avec succès.');
    }

    public function show($id)
    {
        $consultation = Consultation::with(['rendezVous.patient', 'rendezVous.medecin'])->findOrFail($id);
        return view('consultations.show', compact('consultation'));
    }
}