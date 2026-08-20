@extends('layouts.admin')

@section('title', 'Modifier un médicament')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">✏️ Modifier le médicament</h1>
            <p class="text-muted">Modifier les informations du médicament</p>
        </div>
        <a href="{{ route('medicaments.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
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

            <form action="{{ route('medicaments.update', $medicament->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom du médicament <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $medicament->nom) }}" required>
                        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $medicament->code) }}" required>
                        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Forme <span class="text-danger">*</span></label>
                        <select name="forme" class="form-control @error('forme') is-invalid @enderror" required>
                            <option value="Comprimé" {{ old('forme', $medicament->forme) == 'Comprimé' ? 'selected' : '' }}>Comprimé</option>
                            <option value="Gélule" {{ old('forme', $medicament->forme) == 'Gélule' ? 'selected' : '' }}>Gélule</option>
                            <option value="Sirop" {{ old('forme', $medicament->forme) == 'Sirop' ? 'selected' : '' }}>Sirop</option>
                            <option value="Injection" {{ old('forme', $medicament->forme) == 'Injection' ? 'selected' : '' }}>Injection</option>
                            <option value="Pommade" {{ old('forme', $medicament->forme) == 'Pommade' ? 'selected' : '' }}>Pommade</option>
                            <option value="Collyre" {{ old('forme', $medicament->forme) == 'Collyre' ? 'selected' : '' }}>Collyre</option>
                            <option value="Suppositoire" {{ old('forme', $medicament->forme) == 'Suppositoire' ? 'selected' : '' }}>Suppositoire</option>
                        </select>
                        @error('forme') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prix unitaire (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" step="10" name="prix_unitaire" class="form-control @error('prix_unitaire') is-invalid @enderror" value="{{ old('prix_unitaire', $medicament->prix_unitaire) }}" required>
                        @error('prix_unitaire') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $medicament->stock) }}">
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Indications</label>
                    <textarea name="indications" rows="3" class="form-control @error('indications') is-invalid @enderror" placeholder="Indications thérapeutiques...">{{ old('indications', $medicament->indications) }}</textarea>
                    @error('indications') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">💾 Mettre à jour</button>
                    <a href="{{ route('medicaments.index') }}" class="btn btn-secondary rounded-pill px-4">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection