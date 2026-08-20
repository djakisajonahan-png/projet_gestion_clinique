@extends('layouts.admin')

@section('title', 'Nouveau paiement')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white">Enregistrer un paiement</div>
                <div class="card-body">
                    <form action="{{ route('paiements.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Facture (impayée ou partielle)</label>
                            <select name="facture_id" class="form-control" required>
                                @foreach($factures as $f)
                                    <option value="{{ $f->id }}">{{ $f->numero_facture }} - {{ number_format($f->montant_total, 0, ',', ' ') }} FCFA ({{ $f->statut }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Montant versé (FCFA)</label>
                            <input type="number" step="100" name="montant" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mode de paiement</label>
                            <select name="mode" class="form-control">
                                <option value="especes">Espèces</option>
                                <option value="carte">Carte bancaire</option>
                                <option value="cheque">Chèque</option>
                                <option value="virement">Virement</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Référence (optionnel)</label>
                            <input type="text" name="reference" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                        <a href="{{ route('paiements.index') }}" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection