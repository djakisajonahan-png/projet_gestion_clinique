<?php

namespace App\Http\Controllers\API;

use App\Models\Ordonnance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrdonnanceController extends Controller
{
    public function index()
    {
        return response()->json(Ordonnance::all());
    }

    public function store(Request $request)
    {
        $ordonnance = Ordonnance::create($request->all());
        return response()->json($ordonnance, 201);
    }

    public function show($id)
    {
        $ordonnance = Ordonnance::findOrFail($id);
        return response()->json($ordonnance);
    }

    public function update(Request $request, $id)
    {
        $ordonnance = Ordonnance::findOrFail($id);
        $ordonnance->update($request->all());
        return response()->json($ordonnance);
    }

    public function destroy($id)
    {
        Ordonnance::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}