<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use Illuminate\Http\Request;

class SpecialiteWebController extends Controller
{
    public function index()
    {
        $specialites = Specialite::all();
        return view('specialites.index', compact('specialites'));
    }

    public function create()
    {
        return view('specialites.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:specialites,nom',
            'description' => 'nullable|string'
        ]);

        Specialite::create($request->all());
        return redirect()->route('specialites.index')->with('success', 'Spécialité ajoutée.');
    }


    public function edit($id)
    {
        $specialite = Specialite::findOrFail($id);
        return view('specialites.edit', compact('specialite'));
    }

    public function update(Request $request, $id)
    {
        $specialite = Specialite::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255|unique:specialites,nom,' . $specialite->id,
            'description' => 'nullable|string'
        ]);
        $specialite->update($request->all());
        return redirect()->route('specialites.index')->with('success', 'Spécialité modifiée.');
    }

    public function destroy($id)
    {
        $specialite = Specialite::findOrFail($id);
        $specialite->delete();
        return redirect()->route('specialites.index')->with('success', 'Spécialité supprimée.');
    }
}