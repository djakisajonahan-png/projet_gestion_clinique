@extends('layouts.admin')

@section('title', 'Modifier un patient')

@section('content')
<div class="card">
    <div class="card-header bg-warning">
        <h4 class="mb-0"><i class="fas fa-user-edit"></i> Modifier le patient</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('patients.update', $patient->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nom *</label>
                    <input type="text" name="nom" class="form-control" value="{{ $patient->nom }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" class="form-control" value="{{ $patient->prenom }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control" value="{{ $patient->date_naissance }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="{{ $patient->telephone }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $patient->email }}">
                </div>
            </div>
            <div class="mb-3">
                <label>Adresse</label>
                <textarea name="adresse" rows="2" class="form-control" required>{{ $patient->adresse }}</textarea>
            </div>
            <div class="mb-3">
                <label>Mutuelle</label>
                <input type="text" name="mutuelle" class="form-control" value="{{ $patient->mutuelle }}">
            </div>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('patients.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
@endsection