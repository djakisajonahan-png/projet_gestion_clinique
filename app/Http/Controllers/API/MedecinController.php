<?php

namespace App\Http\Controllers\API;

use App\Models\Medecin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MedecinController extends Controller
{
    public function index()
    {
        return response()->json(Medecin::all());
    }

    public function store(Request $request)
    {
        $medecin = Medecin::create($request->all());
        return response()->json($medecin, 201);
    }

    public function show($id)
    {
        $medecin = Medecin::findOrFail($id);
        return response()->json($medecin);
    }

    public function update(Request $request, $id)
    {
        $medecin = Medecin::findOrFail($id);
        $medecin->update($request->all());
        return response()->json($medecin);
    }

    public function destroy($id)
    {
        Medecin::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}