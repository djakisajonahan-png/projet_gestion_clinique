@extends('layouts.admin')

@section('title', 'Modifier un médecin')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-warning text-white rounded-top-4">
        <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier le médecin</h4>
    </div>
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form action="{{ route('medecins.update', $medecin->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $medecin->nom) }}" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom', $medecin->prenom) }}" required>
                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Spécialité <span class="text-danger"></span></label>
                    <select name="specialite_id" class="form-control @error('specialite_id') is-invalid @enderror" required>
                        <option value="">Sélectionner une spécialité</option>
                        @foreach($specialites as $specialite)
                            <option value="{{ $specialite->id }}" {{ old('specialite_id', $medecin->specialite_id) == $specialite->id ? 'selected' : '' }}>
                                {{ $specialite->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('specialite_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Téléphone <span class="text-danger"></span></label>
                    <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $medecin->telephone) }}" required>
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger"></span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $medecin->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Diplôme <span class="text-danger"></span></label>
                    <input type="text" name="diplome" class="form-control @error('diplome') is-invalid @enderror" value="{{ old('diplome', $medecin->diplome) }}" required>
                    @error('diplome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Années d'expérience <span class="text-danger"></span></label>
                <input type="number" name="annee_experience" class="form-control @error('annee_experience') is-invalid @enderror" value="{{ old('annee_experience', $medecin->annee_experience) }}" required>
                @error('annee_experience') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4">💾 Mettre à jour</button>
                <a href="{{ route('medecins.index') }}" class="btn btn-secondary rounded-pill px-4">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection