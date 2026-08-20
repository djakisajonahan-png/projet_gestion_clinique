@extends('layouts.admin')

@section('title', 'Nouvelle facture')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white">Créer une facture</div>
                <div class="card-body">
                    <form action="{{ route('factures.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Consultation</label>
                            <select name="consultation_id" class="form-control" required>
                                @foreach($consultations as $c)
                                    <option value="{{ $c->id }}">{{ $c->patient->nom }} {{ $c->patient->prenom }} ({{ date('d/m/Y', strtotime($c->created_at)) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Montant total (FCFA)</label>
                            <input type="number" step="100" name="montant_total" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Statut</label>
                            <select name="statut" class="form-control">
                                <option value="impayee">Impayée</option>
                                <option value="partielle">Partielle</option>
                                <option value="payee">Payée</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">Créer la facture</button>
                        <a href="{{ route('factures.index') }}" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection