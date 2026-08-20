<?php

namespace App\Http\Controllers\API;

use App\Models\Paiement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PaiementController extends Controller
{
    public function index()
    {
        return response()->json(Paiement::all());
    }

    public function store(Request $request)
    {
        $paiement = Paiement::create($request->all());
        return response()->json($paiement, 201);
    }

    public function show($id)
    {
        $paiement = Paiement::findOrFail($id);
        return response()->json($paiement);
    }

    public function update(Request $request, $id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->update($request->all());
        return response()->json($paiement);
    }

    public function destroy($id)
    {
        Paiement::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}