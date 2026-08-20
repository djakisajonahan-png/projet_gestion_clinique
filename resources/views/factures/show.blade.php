@extends('layouts.admin')

@section('title', 'Facture ' . $facture->numero_facture)

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center no-print">
                    <h4 class="mb-0">Facture {{ $facture->numero_facture }}</h4>
                    <div>
                        <a href="{{ route('factures.index') }}" class="btn btn-light btn-sm me-1">Retour</a>
                        <button onclick="window.print();" class="btn btn-light btn-sm">Imprimer</button>
                    </div>
                </div>
                <div class="card-body p-4" id="print-area">
                    <div class="text-center mb-4">
                        <h2>🏥 Clinique Médicale</h2>
                        <p>123 Avenue de la Santé, Douala<br>Tél : +237 6 95 45 22 64</p>
                        <h4>FACTURE N° {{ $facture->numero_facture }}</h4>
                        <p>Date : {{ date('d/m/Y', strtotime($facture->date_emission)) }}</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <strong>Patient :</strong> {{ $facture->consultation->patient->nom ?? '' }} {{ $facture->consultation->patient->prenom ?? '' }}<br>
                            <strong>Tél :</strong> {{ $facture->consultation->patient->telephone ?? 'N/A' }}
                        </div>
                        <div class="col-md-6 text-md-end">
                            <strong>Consultation du :</strong> {{ date('d/m/Y', strtotime($facture->consultation->created_at)) }}
                        </div>
                    </div>

                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr><th>Description</th><th>Montant (FCFA)</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Consultation médicale</td><td>{{ number_format($facture->montant_total, 0, ',', ' ') }}</td></tr>
                        </tbody>
                        <tfoot>
                            <tr><th class="text-end">TOTAL</th><th>{{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</th></tr>
                        </tfoot>
                    </table>

                    <div class="mt-4">
                        <h5>Paiements effectués</h5>
                        @if($facture->paiements->count())
                            <table class="table table-sm table-bordered">
                                <thead class="table-secondary">
                                    <tr><th>Date</th><th>Montant</th><th>Mode</th><th>Référence</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($facture->paiements as $paiement)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($paiement->date_paiement)) }}</td>
                                        <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                                        <td>{{ $paiement->mode }}</td>
                                        <td>{{ $paiement->reference ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                    <tr class="table-info">
                                        <td colspan="3"><strong>Total réglé</strong></td>
                                        <td><strong>{{ number_format($facture->paiements->sum('montant'), 0, ',', ' ') }} FCFA</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3"><strong>Reste à payer</strong></td>
                                        <td><strong>{{ number_format($facture->montant_total - $facture->paiements->sum('montant'), 0, ',', ' ') }} FCFA</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted">Aucun paiement enregistré.</p>
                        @endif
                    </div>

                    <div class="text-center mt-4">
                        <p><strong>Statut :</strong>
                            @if($facture->statut == 'payee')
                                <span class="badge bg-success">Payée</span>
                            @elseif($facture->statut == 'partielle')
                                <span class="badge bg-warning">Partielle</span>
                            @else
                                <span class="badge bg-danger">Impayée</span>
                            @endif
                        </p>
                        <p>Merci de votre confiance.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print, .btn, .card-header, .alert, footer, .navbar, .sidebar, .top-nav {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        body {
            background: white;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100% !important;
            padding: 0 !important;
        }
        .table, .table th, .table td {
            border: 1px solid black !important;
            border-collapse: collapse !important;
        }
    }
</style>
@endsection