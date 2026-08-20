@extends('layouts.admin')

@section('title', 'Détail de la prescription')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">🔍 Détail de la prescription</h1>
            <p class="text-muted">Informations complètes de la ligne d'ordonnance</p>
        </div>
        <div>
            <a href="{{ route('ligne_ordonnances.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
            <a href="{{ route('ligne_ordonnances.edit', $ligne->id) }}" class="btn btn-warning rounded-pill px-4">
                <i class="fas fa-edit me-2"></i> Modifier
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-prescription-bottle me-2"></i> Prescription #{{ $ligne->id }}</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3 h-100">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <i class="fas fa-file-prescription fa-2x text-primary"></i>
                                    <h5 class="mb-0">Ordonnance</h5>
                                </div>
                                <p class="mb-1"><strong>ID :</strong> #{{ $ligne->ordonnance_id }}</p>
                                <p class="mb-0"><strong>Consultation associée :</strong> #{{ $ligne->ordonnance->consultation_id ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3 h-100">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <i class="fas fa-capsules fa-2x text-success"></i>
                                    <h5 class="mb-0">Médicament</h5>
                                </div>
                                <p class="mb-1"><strong>Nom :</strong> {{ $ligne->medicament->nom ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>Forme :</strong> {{ $ligne->medicament->forme ?? 'N/A' }}</p>
                                <p class="mb-0"><strong>Prix unitaire :</strong> {{ number_format($ligne->medicament->prix_unitaire ?? 0, 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3 h-100">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <i class="fas fa-balance-scale fa-2x text-warning"></i>
                                    <h5 class="mb-0">Posologie</h5>
                                </div>
                                <p class="mb-1"><strong>Dosage :</strong> <span class="badge bg-info">{{ $ligne->dosage }}</span></p>
                                <p class="mb-0"><strong>Durée :</strong> <span class="badge bg-secondary">{{ $ligne->duree }}</span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3 h-100">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <i class="fas fa-notes-medical fa-2x text-danger"></i>
                                    <h5 class="mb-0">Instructions</h5>
                                </div>
                                <p class="mb-0">{{ $ligne->instructions ?? 'Aucune instruction particulière.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('ligne_ordonnances.index') }}" class="btn btn-secondary rounded-pill px-4">⬅ Retour à la liste</a>
                            <form action="{{ route('ligne_ordonnances.destroy', $ligne->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger rounded-pill px-4" onclick="return confirm('Supprimer cette prescription ?')">
                                    <i class="fas fa-trash-alt me-2"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
    }
    .info-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
</style>
@endsection