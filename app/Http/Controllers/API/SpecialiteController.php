<?php

namespace App\Http\Controllers\API;

use App\Models\Specialite;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SpecialiteController extends Controller
{
    public function index()
    {
        return response()->json(Specialite::all());
    }

    public function store(Request $request)
    {
        $specialite = Specialite::create($request->all());
        return response()->json($specialite, 201);
    }

    public function show($id)
    {
        $specialite = Specialite::findOrFail($id);
        return response()->json($specialite);
    }

    public function update(Request $request, $id)
    {
        $specialite = Specialite::findOrFail($id);
        $specialite->update($request->all());
        return response()->json($specialite);
    }

    public function destroy($id)
    {
        Specialite::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}