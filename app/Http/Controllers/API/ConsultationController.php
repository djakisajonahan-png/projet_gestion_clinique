<?php

namespace App\Http\Controllers\API;

use App\Models\Consultation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ConsultationController extends Controller
{
    public function index()
    {
        return response()->json(Consultation::all());
    }

    public function store(Request $request)
    {
        $consultation = Consultation::create($request->all());
        return response()->json($consultation, 201);
    }

    public function show($id)
    {
        $consultation = Consultation::findOrFail($id);
        return response()->json($consultation);
    }

    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->update($request->all());
        return response()->json($consultation);
    }

    public function destroy($id)
    {
        Consultation::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}