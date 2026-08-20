<?php

namespace App\Http\Controllers\API;

use App\Models\Facture;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FactureController extends Controller
{
    public function index()
    {
        return response()->json(Facture::all());
    }

    public function store(Request $request)
    {
        $facture = Facture::create($request->all());
        return response()->json($facture, 201);
    }

    public function show($id)
    {
        $facture = Facture::findOrFail($id);
        return response()->json($facture);
    }

    public function update(Request $request, $id)
    {
        $facture = Facture::findOrFail($id);
        $facture->update($request->all());
        return response()->json($facture);
    }

    public function destroy($id)
    {
        Facture::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}