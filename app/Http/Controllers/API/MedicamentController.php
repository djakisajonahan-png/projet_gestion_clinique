<?php

namespace App\Http\Controllers\API;

use App\Models\Medicament;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MedicamentController extends Controller
{
    public function index()
    {
        return response()->json(Medicament::all());
    }

    public function store(Request $request)
    {
        $medicament = Medicament::create($request->all());
        return response()->json($medicament, 201);
    }

    public function show($id)
    {
        $medicament = Medicament::findOrFail($id);
        return response()->json($medicament);
    }

    public function update(Request $request, $id)
    {
        $medicament = Medicament::findOrFail($id);
        $medicament->update($request->all());
        return response()->json($medicament);
    }

    public function destroy($id)
    {
        Medicament::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}