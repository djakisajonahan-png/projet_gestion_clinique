@extends('layouts.admin')

@section('title', 'Modifier la facture')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-warning text-white">Modifier la facture</div>
                <div class="card-body">
                    <form action="{{ route('factures.update', $facture->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label>Montant total (FCFA)</label>
                            <input type="number" step="100" name="montant_total" class="form-control" value="{{ $facture->montant_total }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Statut</label>
                            <select name="statut" class="form-control">
                                <option value="impayee" {{ $facture->statut == 'impayee' ? 'selected' : '' }}>Impayée</option>
                                <option value="partielle" {{ $facture->statut == 'partielle' ? 'selected' : '' }}>Partielle</option>
                                <option value="payee" {{ $facture->statut == 'payee' ? 'selected' : '' }}>Payée</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('factures.index') }}" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection