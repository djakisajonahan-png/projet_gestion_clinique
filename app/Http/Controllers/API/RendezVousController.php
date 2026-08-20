<?php

namespace App\Http\Controllers\API;

use App\Models\RendezVous;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RendezVousController extends Controller
{
    public function index()
    {
        return response()->json(RendezVous::all());
    }

    public function store(Request $request)
    {
        $rendezVous = RendezVous::create($request->all());
        return response()->json($rendezVous, 201);
    }

    public function show($id)
    {
        $rendezVous = RendezVous::findOrFail($id);
        return response()->json($rendezVous);
    }

    public function update(Request $request, $id)
    {
        $rendezVous = RendezVous::findOrFail($id);
        $rendezVous->update($request->all());
        return response()->json($rendezVous);
    }

    public function destroy($id)
    {
        RendezVous::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}