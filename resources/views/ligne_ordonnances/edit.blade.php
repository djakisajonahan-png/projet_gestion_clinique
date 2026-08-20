@extends('layouts.admin')

@section('title', 'Modifier une prescription')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">✏️ Modifier la prescription</h1>
            <p class="text-muted">Mettre à jour les informations du médicament prescrit</p>
        </div>
        <a href="{{ route('ligne_ordonnances.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Retour
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Édition de la prescription</h5>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                        </div>
                    @endif

                    <form action="{{ route('ligne_ordonnances.update', $ligne->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">📄 Ordonnance <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-file-prescription"></i></span>
                                    <select name="ordonnance_id" class="form-select @error('ordonnance_id') is-invalid @enderror" required>
                                        @foreach($ordonnances as $ordonnance)
                                            <option value="{{ $ordonnance->id }}" {{ old('ordonnance_id', $ligne->ordonnance_id) == $ordonnance->id ? 'selected' : '' }}>
                                                Ordonnance #{{ $ordonnance->id }} (Consultation #{{ $ordonnance->consultation_id }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('ordonnance_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">💊 Médicament <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-capsules"></i></span>
                                    <select name="medicament_id" class="form-select @error('medicament_id') is-invalid @enderror" required>
                                        @foreach($medicaments as $medicament)
                                            <option value="{{ $medicament->id }}" {{ old('medicament_id', $ligne->medicament_id) == $medicament->id ? 'selected' : '' }}>
                                                {{ $medicament->nom }} ({{ $medicament->forme }}) - {{ number_format($medicament->prix_unitaire, 0, ',', ' ') }} FCFA
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('medicament_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">⚖️ Dosage <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-balance-scale"></i></span>
                                    <input type="text" name="dosage" class="form-control @error('dosage') is-invalid @enderror" value="{{ old('dosage', $ligne->dosage) }}" required>
                                </div>
                                @error('dosage') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">⏱️ Durée <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-hourglass-half"></i></span>
                                    <input type="text" name="duree" class="form-control @error('duree') is-invalid @enderror" value="{{ old('duree', $ligne->duree) }}" required>
                                </div>
                                @error('duree') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">📝 Instructions</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-notes-medical"></i></span>
                                <textarea name="instructions" rows="3" class="form-control @error('instructions') is-invalid @enderror">{{ old('instructions', $ligne->instructions) }}</textarea>
                            </div>
                            @error('instructions') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('ligne_ordonnances.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5">💾 Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
    }
    .input-group-text {
        width: 42px;
        justify-content: center;
    }
</style>
@endsection