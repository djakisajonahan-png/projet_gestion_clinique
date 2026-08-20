<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Consultation;
use Illuminate\Http\Request;

class FactureWebController extends Controller
{
    public function index()
    {
        $factures = Facture::with('consultation.patient')->get();
        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $consultations = Consultation::with('patient')->get();
        return view('factures.create', compact('consultations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'montant_total' => 'required|numeric|min:0',
            'statut' => 'required|in:payee,impayee,partielle'
        ]);

        $numero = 'FACT-' . date('Ymd') . '-' . str_pad(Facture::count() + 1, 4, '0', STR_PAD_LEFT);

        Facture::create([
            'consultation_id' => $request->consultation_id,
            'numero_facture' => $numero,
            'montant_total' => $request->montant_total,
            'date_emission' => now(),
            'statut' => $request->statut
        ]);

        return redirect()->route('factures.index')->with('success', 'Facture créée.');
    }

    public function show($id)
    {
        $facture = Facture::with(['consultation.patient', 'consultation.medecin', 'paiements'])->findOrFail($id);
        return view('factures.show', compact('facture'));
    }

    public function edit($id)
    {
        $facture = Facture::findOrFail($id);
        $consultations = Consultation::all();
        return view('factures.edit', compact('facture', 'consultations'));
    }

    public function update(Request $request, $id)
    {
        $facture = Facture::findOrFail($id);
        $request->validate([
            'montant_total' => 'required|numeric|min:0',
            'statut' => 'required|in:payee,impayee,partielle'
        ]);
        $facture->update($request->only('montant_total', 'statut'));
        return redirect()->route('factures.index')->with('success', 'Facture mise à jour.');
    }

    public function destroy($id)
    {
        Facture::findOrFail($id)->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée.');
    }
}