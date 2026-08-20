<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Specialite;
use Illuminate\Http\Request;

class MedecinWebController extends Controller
{
    public function index()
    {
        $medecins = Medecin::with('specialite')->get();
        return view('medecins.index', compact('medecins'));
    }

    public function create()
    {
        $specialites = Specialite::all();
        return view('medecins.create', compact('specialites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite_id' => 'required|exists:specialites,id',
            'telephone' => 'required|string|unique:medecins,telephone',
            'email' => 'required|email|unique:medecins,email',
            'diplome' => 'required|string|max:255',
            'annee_experience' => 'required|integer|min:0'
        ]);

        Medecin::create($request->all());
        return redirect()->route('medecins.index')->with('success', 'Médecin ajouté avec succès.');
    }

    public function edit($id)
    {
        $medecin = Medecin::findOrFail($id);
        $specialites = Specialite::all();
        return view('medecins.edit', compact('medecin', 'specialites'));
    }

    public function update(Request $request, $id)
    {
        $medecin = Medecin::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite_id' => 'required|exists:specialites,id',
            'telephone' => 'required|string|unique:medecins,telephone,' . $medecin->id,
            'email' => 'required|email|unique:medecins,email,' . $medecin->id,
            'diplome' => 'required|string|max:255',
            'annee_experience' => 'required|integer|min:0'
        ]);

        $medecin->update($request->all());
        return redirect()->route('medecins.index')->with('success', 'Médecin modifié avec succès.');
    }

    public function destroy($id)
    {
        $medecin = Medecin::findOrFail($id);
        $medecin->delete();
        return redirect()->route('medecins.index')->with('success', 'Médecin supprimé avec succès.');
    }
}