<?php

namespace App\Http\Controllers\API;

use App\Models\LigneOrdonnance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LigneOrdonnanceController extends Controller
{
    public function index()
    {
        return response()->json(LigneOrdonnance::all());
    }

    public function store(Request $request)
    {
        $ligne = LigneOrdonnance::create($request->all());
        return response()->json($ligne, 201);
    }

    public function show($id)
    {
        $ligne = LigneOrdonnance::findOrFail($id);
        return response()->json($ligne);
    }

    public function update(Request $request, $id)
    {
        $ligne = LigneOrdonnance::findOrFail($id);
        $ligne->update($request->all());
        return response()->json($ligne);
    }

    public function destroy($id)
    {
        LigneOrdonnance::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}