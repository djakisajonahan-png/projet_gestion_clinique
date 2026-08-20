@extends('layouts.admin')

@section('title', 'Modifier une consultation')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">✏️ Modifier la consultation</h1>
            <p class="text-muted">Modifier les informations de la consultation</p>
        </div>
        <a href="{{ route('consultations.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Retour
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            <form action="{{ route('consultations.update', $consultation->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rendez-vous <span class="text-danger"></span></label>
                        <select name="rendez_vous_id" class="form-control @error('rendez_vous_id') is-invalid @enderror" required>
                            @foreach($rendez_vous as $rdv)
                                <option value="{{ $rdv->id }}" {{ old('rendez_vous_id', $consultation->rendez_vous_id) == $rdv->id ? 'selected' : '' }}>
                                    {{ $rdv->patient->nom ?? '' }} {{ $rdv->patient->prenom ?? '' }} - Dr. {{ $rdv->medecin->nom ?? '' }} ({{ date('d/m/Y', strtotime($rdv->date)) }})
                                </option>
                            @endforeach
                        </select>
                        @error('rendez_vous_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Poids (kg)</label>
                        <input type="number" step="0.1" name="poids" class="form-control @error('poids') is-invalid @enderror" value="{{ old('poids', $consultation->poids) }}" placeholder="Ex: 70.5">
                        @error('poids') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Taille (cm)</label>
                        <input type="number" step="0.1" name="taille" class="form-control @error('taille') is-invalid @enderror" value="{{ old('taille', $consultation->taille) }}" placeholder="Ex: 175">
                        @error('taille') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pression artérielle</label>
                        <input type="text" name="pression_arterielle" class="form-control @error('pression_arterielle') is-invalid @enderror" value="{{ old('pression_arterielle', $consultation->pression_arterielle) }}" placeholder="Ex: 120/80">
                        @error('pression_arterielle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Diagnostic<span class="text-danger"></span></label>
                    <textarea name="diagnostic" rows="3" class="form-control @error('diagnostic') is-invalid @enderror" required placeholder="Résultat du diagnostic...">{{ old('diagnostic', $consultation->diagnostic) }}</textarea>
                    @error('diagnostic') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Traitement prescrit</label>
                    <textarea name="traitement_prescrit" rows="3" class="form-control @error('traitement_prescrit') is-invalid @enderror" placeholder="Médicaments et traitements prescrits...">{{ old('traitement_prescrit', $consultation->traitement_prescrit) }}</textarea>
                    @error('traitement_prescrit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">💾 Mettre à jour</button>
                    <a href="{{ route('consultations.index') }}" class="btn btn-secondary rounded-pill px-4">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection