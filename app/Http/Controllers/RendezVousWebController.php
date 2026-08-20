<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\Medecin;
use Illuminate\Http\Request;

class RendezVousWebController extends Controller
{
    public function index()
    {
        $rendez_vous = RendezVous::with(['patient', 'medecin'])->get();
        return view('rendez_vous.index', compact('rendez_vous'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('rendez_vous.create', compact('patients', 'medecins'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'date' => 'required|date',
            'heure' => 'required',
            'statut' => 'required|in:programme,confirme,annule,termine',
            'motif' => 'nullable|string'
        ]);

        // Vérifier doublon
        $existe = RendezVous::where('medecin_id', $request->medecin_id)
                            ->where('date', $request->date)
                            ->where('heure', $request->heure)
                            ->exists();

        if ($existe) {
            return back()->withInput()->with('error', '❌ Ce médecin a déjà un rendez-vous à cette date et heure.');
        }

        RendezVous::create($request->all());
        return redirect()->route('rendez_vous.index')->with('success', 'Rendez-vous ajouté avec succès.');
    }

    public function edit($id)
    {
        $rendez_vous = RendezVous::findOrFail($id);
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('rendez_vous.edit', compact('rendez_vous', 'patients', 'medecins'));
    }

    public function update(Request $request, $id)
    {
        $rendez_vous = RendezVous::findOrFail($id);
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'date' => 'required|date',
            'heure' => 'required',
            'statut' => 'required|in:programme,confirme,annule,termine',
            'motif' => 'nullable|string'
        ]);

        // Vérifier doublon (sauf ce rendez-vous)
        $existe = RendezVous::where('medecin_id', $request->medecin_id)
                            ->where('date', $request->date)
                            ->where('heure', $request->heure)
                            ->where('id', '!=', $id)
                            ->exists();

        if ($existe) {
            return back()->withInput()->with('error', '❌ Ce médecin a déjà un rendez-vous à cette date et heure.');
        }

        $rendez_vous->update($request->all());
        return redirect()->route('rendez_vous.index')->with('success', 'Rendez-vous modifié avec succès.');
    }

    public function destroy($id)
    {
        $rendez_vous = RendezVous::findOrFail($id);
        $rendez_vous->delete();
        return redirect()->route('rendez_vous.index')->with('success', 'Rendez-vous supprimé avec succès.');
    }

        public function show($id)
    {
        $rendez_vous = RendezVous::with(['patient', 'medecin'])->findOrFail($id);
        return view('rendez_vous.show', compact('rendez_vous'));
    }
}