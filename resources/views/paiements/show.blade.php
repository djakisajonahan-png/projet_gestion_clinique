@extends('layouts.admin')

@section('title', 'Détail du paiement')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center no-print">
                    <h4 class="mb-0">Détail du paiement</h4>
                    <button onclick="window.print();" class="btn btn-light btn-sm">Imprimer</button>
                </div>
                <div class="card-body p-4" id="print-area">
                    <div class="text-center mb-4">
                        <h3>🏥 Clinique Médicale</h3>
                        <p>123 Avenue de la Santé, Douala<br>Tél: +237 6 95 45 22 64</p>
                        <h4>REÇU DE PAIEMENT</h4>
                        <p>N° {{ $paiement->id }}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Facture :</strong> {{ $paiement->facture->numero_facture }}<br>
                        <strong>Patient :</strong> {{ $paiement->facture->consultation->patient->nom ?? '' }} {{ $paiement->facture->consultation->patient->prenom ?? '' }}<br>
                        <strong>Montant payé :</strong> {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA<br>
                        <strong>Date :</strong> {{ date('d/m/Y', strtotime($paiement->date_paiement)) }}<br>
                        <strong>Mode :</strong> {{ ucfirst($paiement->mode) }}<br>
                        @if($paiement->reference) <strong>Référence :</strong> {{ $paiement->reference }}<br> @endif
                    </div>
                    <div class="text-center mt-4">
                        <p>Merci de votre règlement.</p>
                    </div>
                </div>
                <div class="card-footer no-print">
                    <a href="{{ route('paiements.index') }}" class="btn btn-secondary">Retour</a>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    @media print {
        .no-print { display: none !important; }
        .card { border: none; box-shadow: none; }
        body { background: white; }
        .container { padding: 0; margin: 0; }
    }
</style>
@endsection