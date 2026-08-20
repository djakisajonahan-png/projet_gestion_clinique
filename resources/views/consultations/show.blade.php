@extends('layouts.admin')

@section('title', 'Détail de la consultation')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">🩺 Détail de la consultation</h1>
            <p class="text-muted">Informations complètes de la consultation</p>
        </div>
        <div>
            <a href="{{ route('consultations.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
            <a href="{{ route('consultations.edit', $consultation->id) }}" class="btn btn-warning rounded-pill px-4">
                <i class="fas fa-edit me-2"></i> Modifier
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> PATIENT</h5>
                </div>
                <div class="card-body">
                    <h4>{{ $consultation->rendezVous->patient->nom ?? '' }} {{ $consultation->rendezVous->patient->prenom ?? '' }}</h4>
                    <p><i class="fas fa-phone-alt me-2"></i> {{ $consultation->rendezVous->patient->telephone ?? '' }}</p>
                    <p><i class="fas fa-envelope me-2"></i> {{ $consultation->rendezVous->patient->email ?? 'Non renseigné' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-success text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> MÉDECIN</h5>
                </div>
                <div class="card-body">
                    <h4>Dr. {{ $consultation->rendezVous->medecin->nom ?? '' }} {{ $consultation->rendezVous->medecin->prenom ?? '' }}</h4>
                    <p><i class="fas fa-stethoscope me-2"></i> {{ $consultation->rendezVous->medecin->specialite->nom ?? 'Spécialité non définie' }}</p>
                    <p><i class="fas fa-phone-alt me-2"></i> {{ $consultation->rendezVous->medecin->telephone ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-info text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i> SIGNES VITAUX</h5>
                </div>
                <div class="card-body">
                    <p><strong>Poids :</strong> {{ $consultation->poids ?? 'Non renseigné' }} kg</p>
                    <p><strong>Taille :</strong> {{ $consultation->taille ?? 'Non renseigné' }} cm</p>
                    <p><strong>Pression artérielle :</strong> {{ $consultation->pression_arterielle ?? 'Non renseigné' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-warning text-dark rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-notes-medical me-2"></i> DIAGNOSTIC</h5>
                </div>
                <div class="card-body">
                    <p><strong>Diagnostic :</strong></p>
                    <p class="border-start border-3 border-primary ps-3">{{ $consultation->diagnostic }}</p>
                    @if($consultation->traitement_prescrit)
                        <p><strong>Traitement prescrit :</strong></p>
                        <p class="border-start border-3 border-success ps-3">{{ $consultation->traitement_prescrit }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-danger text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i> ACTIONS</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-3">
                        <a href="{{ route('consultations.edit', $consultation->id) }}" class="btn btn-warning rounded-pill px-4">
                            <i class="fas fa-edit me-2"></i> Modifier
                        </a>
                        <form action="{{ route('consultations.destroy', $consultation->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4" onclick="return confirm('Supprimer cette consultation ?')">
                                <i class="fas fa-trash-alt me-2"></i> Supprimer
                            </button>
                        </form>
                        <a href="{{ route('consultations.index') }}" class="btn btn-secondary rounded-pill px-4">
                            <i class="fas fa-list me-2"></i> Toutes les consultations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection