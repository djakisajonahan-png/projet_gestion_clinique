@extends('layouts.admin')

@section('title', 'Modifier l\'ordonnance')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">✏️ Modifier l'ordonnance</h1>
            <p class="text-muted">Ordonnance #{{ $ordonnance->id }}</p>
        </div>
        <a href="{{ route('ordonnances.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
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

            <form action="{{ route('ordonnances.update', $ordonnance->id) }}" method="POST" id="ordonnanceForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="consultation_id" value="{{ $ordonnance->consultation_id }}">

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="text-muted">Patient</label>
                            <h5>{{ $consultation->patient->nom }} {{ $consultation->patient->prenom }}</h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <label class="text-muted">Médecin</label>
                            <h5>Dr. {{ $consultation->medecin->nom }} {{ $consultation->medecin->prenom }}</h5>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date d'émission <span class="text-danger">*</span></label>
                    <input type="date" name="date_emission" class="form-control" value="{{ $ordonnance->date_emission }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Recommandations</label>
                    <textarea name="recommandations" rows="3" class="form-control" placeholder="Recommandations générales...">{{ $ordonnance->recommandations }}</textarea>
                </div>

                <h5 class="mt-4 mb-3">Médicaments prescrits</h5>
                <div id="medicaments-list">
                    @foreach($ordonnance->lignes as $index => $ligne)
                    <div class="medicament-item row g-3 mb-3">
                        <div class="col-md-4">
                            <select name="medicaments[{{ $index }}][medicament_id]" class="form-control" required>
                                <option value="">Sélectionner un médicament</option>
                                @foreach($medicaments as $medicament)
                                    <option value="{{ $medicament->id }}" {{ $ligne->medicament_id == $medicament->id ? 'selected' : '' }}>
                                        {{ $medicament->nom }} ({{ $medicament->forme }}) - {{ number_format($medicament->prix_unitaire, 0, ',', ' ') }} FCFA
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="medicaments[{{ $index }}][dosage]" class="form-control" placeholder="Dosage" value="{{ $ligne->dosage }}" required>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="medicaments[{{ $index }}][duree]" class="form-control" placeholder="Durée" value="{{ $ligne->duree }}" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="medicaments[{{ $index }}][instructions]" class="form-control" placeholder="Instructions" value="{{ $ligne->instructions }}">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger remove-medicament">🗑️</button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-secondary btn-sm mb-4" id="add-medicament">
                    <i class="fas fa-plus-circle me-1"></i> Ajouter un médicament
                </button>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">💾 Mettre à jour</button>
                    <a href="{{ route('ordonnances.index') }}" class="btn btn-secondary rounded-pill px-4">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let medicamentIndex = {{ count($ordonnance->lignes) }};
    document.getElementById('add-medicament').addEventListener('click', function() {
        const template = `
            <div class="medicament-item row g-3 mb-3">
                <div class="col-md-4">
                    <select name="medicaments[${medicamentIndex}][medicament_id]" class="form-control" required>
                        <option value="">Sélectionner un médicament</option>
                        @foreach($medicaments as $medicament)
                            <option value="{{ $medicament->id }}">{{ $medicament->nom }} ({{ $medicament->forme }}) - {{ number_format($medicament->prix_unitaire, 0, ',', ' ') }} FCFA</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="text" name="medicaments[${medicamentIndex}][dosage]" class="form-control" placeholder="Dosage" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="medicaments[${medicamentIndex}][duree]" class="form-control" placeholder="Durée" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="medicaments[${medicamentIndex}][instructions]" class="form-control" placeholder="Instructions">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger remove-medicament">🗑️</button>
                </div>
            </div>
        `;
        document.getElementById('medicaments-list').insertAdjacentHTML('beforeend', template);
        medicamentIndex++;
        attachRemoveEvents();
    });

    function attachRemoveEvents() {
        document.querySelectorAll('.remove-medicament').forEach(btn => {
            btn.removeEventListener('click', removeMedicament);
            btn.addEventListener('click', removeMedicament);
        });
    }

    function removeMedicament(e) {
        e.target.closest('.medicament-item').remove();
    }

    attachRemoveEvents();
</script>

<style>
    .info-card {
        background: #f8f9fa;
        padding: 12px 16px;
        border-radius: 12px;
    }
</style>
@endsection