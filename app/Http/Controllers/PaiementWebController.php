<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Facture;
use Illuminate\Http\Request;

class PaiementWebController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('facture.consultation.patient')->get();
        return view('paiements.index', compact('paiements'));
    }

    public function create()
    {
        $factures = Facture::where('statut', '!=', 'payee')->get();
        return view('paiements.create', compact('factures'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'facture_id' => 'required|exists:factures,id',
            'montant' => 'required|numeric|min:0',
            'mode' => 'required|in:especes,carte,cheque,virement',
            'reference' => 'nullable|string'
        ]);

        $paiement = Paiement::create([
            'facture_id' => $request->facture_id,
            'montant' => $request->montant,
            'date_paiement' => now(),
            'mode' => $request->mode,
            'reference' => $request->reference
        ]);

        $facture = $paiement->facture;
        $totalPaye = $facture->paiements()->sum('montant');

        if ($totalPaye >= $facture->montant_total) {
            $facture->update(['statut' => 'payee']);
        } elseif ($totalPaye > 0) {
            $facture->update(['statut' => 'partielle']);
        }

        return redirect()->route('paiements.index')->with('success', 'Paiement enregistré.');
    }

    public function show($id)
    {
        $paiement = Paiement::with('facture.consultation.patient')->findOrFail($id);
        return view('paiements.show', compact('paiement'));
    }

    public function destroy($id)
    {
        $paiement = Paiement::findOrFail($id);
        $facture = $paiement->facture;
        $paiement->delete();

        $totalPaye = $facture->paiements()->sum('montant');
        if ($totalPaye == 0) {
            $facture->update(['statut' => 'impayee']);
        } elseif ($totalPaye < $facture->montant_total) {
            $facture->update(['statut' => 'partielle']);
        } else {
            $facture->update(['statut' => 'payee']);
        }

        return redirect()->route('paiements.index')->with('success', 'Paiement supprimé.');
    }
}