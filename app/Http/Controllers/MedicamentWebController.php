<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Services\OpenFDAService;
use Illuminate\Http\Request;

class MedicamentWebController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::all();
        return view('medicaments.index', compact('medicaments'));
    }

    public function create()
    {
        return view('medicaments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:medicaments,code',
            'forme' => 'required|string|max:255',
            'indications' => 'nullable|string',
            'prix_unitaire' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        Medicament::create($request->all());
        return redirect()->route('medicaments.index')->with('success', 'Médicament ajouté avec succès.');
    }

    public function edit($id)
    {
        $medicament = Medicament::findOrFail($id);
        return view('medicaments.edit', compact('medicament'));
    }

    public function update(Request $request, $id)
    {
        $medicament = Medicament::findOrFail($id);
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:medicaments,code,' . $medicament->id,
            'forme' => 'required|string|max:255',
            'indications' => 'nullable|string',
            'prix_unitaire' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $medicament->update($request->all());
        return redirect()->route('medicaments.index')->with('success', 'Médicament modifié avec succès.');
    }

    public function destroy($id)
    {
        $medicament = Medicament::findOrFail($id);
        $medicament->delete();
        return redirect()->route('medicaments.index')->with('success', 'Médicament supprimé avec succès.');
    }

    public function show($id)
    {
        $medicament = Medicament::findOrFail($id);
        return view('medicaments.show', compact('medicament'));
    }

    public function searchApi($name, OpenFDAService $fdaService)
    {
        $data = $fdaService->searchDrug($name);
        return response()->json($data);
    }
}