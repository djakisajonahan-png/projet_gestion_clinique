@extends('layouts.admin')

@section('title', 'Détail du rendez-vous')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">📅 Détail du rendez-vous</h1>
            <p class="text-muted">Informations complètes du rendez-vous</p>
        </div>
        <div>
            <a href="{{ route('rendez_vous.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
            <a href="{{ route('rendez_vous.edit', $rendez_vous->id) }}" class="btn btn-warning rounded-pill px-4">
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
                    <h4>{{ $rendez_vous->patient->nom }} {{ $rendez_vous->patient->prenom }}</h4>
                    <p><i class="fas fa-phone-alt me-2"></i> {{ $rendez_vous->patient->telephone }}</p>
                    <p><i class="fas fa-envelope me-2"></i> {{ $rendez_vous->patient->email ?? 'Non renseigné' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-success text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> MÉDECIN</h5>
                </div>
                <div class="card-body">
                    <h4>Dr. {{ $rendez_vous->medecin->nom }} {{ $rendez_vous->medecin->prenom }}</h4>
                    <p><i class="fas fa-stethoscope me-2"></i> {{ $rendez_vous->medecin->specialite->nom ?? 'Spécialité non définie' }}</p>
                    <p><i class="fas fa-phone-alt me-2"></i> {{ $rendez_vous->medecin->telephone }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-info text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> RENDEZ-VOUS</h5>
                </div>
                <div class="card-body">
                    <p><strong>Date :</strong> {{ date('d/m/Y', strtotime($rendez_vous->date)) }}</p>
                    <p><strong>Heure :</strong> {{ date('H:i', strtotime($rendez_vous->heure)) }}</p>
                    <p><strong>Statut :</strong> 
                        @if($rendez_vous->statut == 'programme')
                            <span class="badge bg-warning">Programmé</span>
                        @elseif($rendez_vous->statut == 'confirme')
                            <span class="badge bg-success">Confirmé</span>
                        @elseif($rendez_vous->statut == 'annule')
                            <span class="badge bg-danger">Annulé</span>
                        @else
                            <span class="badge bg-secondary">Terminé</span>
                        @endif
                    </p>
                    <p><strong>Motif :</strong> {{ $rendez_vous->motif ?? 'Non spécifié' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-warning text-dark rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i> ACTIONS</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-3">
                        <a href="{{ route('rendez_vous.edit', $rendez_vous->id) }}" class="btn btn-warning rounded-pill px-4">
                            <i class="fas fa-edit me-2"></i> Modifier
                        </a>
                        <form action="{{ route('rendez_vous.destroy', $rendez_vous->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4" onclick="return confirm('Supprimer ce rendez-vous ?')">
                                <i class="fas fa-trash-alt me-2"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
