<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientWebController extends Controller
{
    /**
     * Affiche la liste des patients avec recherche et pagination.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $patients = Patient::when($search, function ($query) use ($search) {
            return $query->where('nom', 'like', "%$search%")
                         ->orWhere('prenom', 'like', "%$search%")
                         ->orWhere('telephone', 'like', "%$search%")
                         ->orWhere('email', 'like', "%$search%");
        })->paginate(10);

        return view('patients.index', compact('patients', 'search'));
    }

    /**
     * Affiche le formulaire d'ajout d'un patient.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Enregistre un nouveau patient.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom'            => 'required|string|max:255',
                'prenom'         => 'required|string|max:255',
                'date_naissance' => 'required|date',
                'telephone'      => 'required|string|unique:patients,telephone',
                'email'          => 'nullable|email|unique:patients,email',
                'adresse'        => 'required|string',
                'mutuelle'       => 'nullable|string',
            ]);

            $patient = Patient::create($validated);

            return redirect()->route('patients.index')
                             ->with('success', "Patient ajouté (ID {$patient->id})");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * Affiche le formulaire d'édition d'un patient.
     */
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    /**
     * Met à jour les informations d'un patient.
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'telephone'      => 'required|string|unique:patients,telephone,' . $patient->id,
            'email'          => 'nullable|email|unique:patients,email,' . $patient->id,
            'adresse'        => 'required|string',
            'mutuelle'       => 'nullable|string',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.index')
                         ->with('success', 'Patient modifié avec succès.');
    }

    /**
     * Supprime un patient.
     */
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->route('patients.index')
                         ->with('success', 'Patient supprimé avec succès.');
    }

    
}
