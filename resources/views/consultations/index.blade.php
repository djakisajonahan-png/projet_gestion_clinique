@extends('layouts.admin')

@section('title', 'Consultations')

@section('content')
<div class="container-fluid px-4">
    <!-- En-tête -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">🩺 Consultations médicales</h1>
            <p class="text-muted">Historique complet des consultations</p>
        </div>
        <a href="{{ route('consultations.create') }}" class="btn btn-gradient rounded-pill px-4 py-2 shadow-sm">
            <i class="fas fa-plus-circle me-2"></i> Nouvelle consultation
        </a>
    </div>

    <!-- Statistiques -->
    @php
        $total = count($consultations);
        $ceMois = $consultations->filter(function($c) {
            return $c->created_at >= now()->subDays(30);
        })->count();
        $avecTraitement = $consultations->filter(function($c) {
            return !empty($c->traitement_prescrit);
        })->count();
    @endphp

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $total }}</h3>
                    <p>Total consultations</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $ceMois }}</h3>
                    <p>Ce mois</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-prescription-bottle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $avecTraitement }}</h3>
                    <p>Avec traitement</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $total }}</h3>
                    <p>Consultations</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des consultations -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient text-white py-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i> Liste des consultations</span>
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    <i class="fas fa-database me-1"></i> {{ $total }} enregistrements
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success m-3 alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="py-3 px-4" style="width: 60px;">#ID</th>
                            <th class="py-3" style="width: 200px;">Patient</th>
                            <th class="py-3" style="width: 180px;">Médecin</th>
                            <th class="py-3" style="width: 110px;">Date</th>
                            <th class="py-3">Diagnostic</th>
                            <th class="py-3 text-center" style="width: 280px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultations as $consultation)
                        <tr class="border-bottom">
                            <td class="px-4 fw-bold text-primary">#{{ $consultation->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="patient-icon">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $consultation->rendezVous->patient->nom ?? '' }} {{ $consultation->rendezVous->patient->prenom ?? '' }}</div>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-phone-alt me-1"></i> {{ $consultation->rendezVous->patient->telephone ?? 'Non renseigné' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">Dr. {{ $consultation->rendezVous->medecin->nom ?? '' }} {{ $consultation->rendezVous->medecin->prenom ?? '' }}</div>
                                <small class="text-muted d-block">
                                    <i class="fas fa-stethoscope me-1"></i> {{ $consultation->rendezVous->medecin->specialite->nom ?? 'Spécialité' }}
                                </small>
                            </td>
                            <td>
                                <div>
                                    <i class="fas fa-calendar-day text-muted me-1"></i> {{ date('d/m/Y', strtotime($consultation->created_at)) }}
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i> {{ date('H:i', strtotime($consultation->created_at)) }}
                                </small>
                            </td>
                            <td>
                                <div class="diagnostic-preview">
                                    <i class="fas fa-notes-medical text-primary me-1"></i>
                                    {{ Str::limit($consultation->diagnostic, 60) }}
                                </div>
                                @if($consultation->traitement_prescrit)
                                    <small class="text-success d-block mt-1">
                                        <i class="fas fa-prescription-bottle me-1"></i> Traitement prescrit
                                    </small>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="actions-group">
                                    <a href="{{ route('consultations.show', $consultation->id) }}" class="action-btn action-view">
                                        <i class="fas fa-eye me-1"></i> Voir
                                    </a>
                                    <a href="{{ route('consultations.edit', $consultation->id) }}" class="action-btn action-edit">
                                        <i class="fas fa-edit me-1"></i> Modifier
                                    </a>
                                    <form action="{{ route('consultations.destroy', $consultation->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" onclick="return confirm('Supprimer cette consultation ?')">
                                            <i class="fas fa-trash-alt me-1"></i> Supprimer
                                        </button>
                                    </form>
                                    <a href="#" class="action-btn action-prescription">
                                        <i class="fas fa-prescription me-1"></i> Ordo
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-stethoscope fa-4x text-muted mb-3 d-block"></i>
                                <h5 class="text-muted">Aucune consultation enregistrée</h5>
                                <a href="{{ route('consultations.create') }}" class="btn btn-primary rounded-pill mt-3">
                                    <i class="fas fa-plus-circle me-2"></i> Ajouter une consultation
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-4 py-3 bg-light border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small class="text-muted">
                    <i class="fas fa-chart-simple me-1"></i> Total: <strong>{{ $total }}</strong> consultations
                </small>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-gradient {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: none;
        transition: all 0.3s;
        padding-top: 2px;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40,167,69,0.3);
        color: white;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: white;
    }
    .stat-icon.bg-primary { background: linear-gradient(135deg, #1e2a47, #2c3e66); }
    .stat-icon.bg-success { background: linear-gradient(135deg, #28a745, #20c997); }
    .stat-icon.bg-info { background: linear-gradient(135deg, #17a2b8, #138496); }
    .stat-icon.bg-warning { background: linear-gradient(135deg, #ffc107, #fd7e14); }
    .stat-info h3 { font-size: 1.8rem; font-weight: 700; margin: 0; color: #1e2a47; }
    .stat-info p { margin: 0; color: #6c757d; font-size: 0.85rem; }

    .patient-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #667eea20, #764ba220);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #667eea;
    }

    .diagnostic-preview {
        font-size: 0.85rem;
        color: #495057;
        line-height: 1.3;
    }

    .actions-group {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }
    .action-btn {
        padding: 6px 14px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        transition: all 0.2s;
        cursor: pointer;
        border: none;
        text-decoration: none;
    }
    .action-view {
        background: #e0f2fe;
        color: #0284c7;
    }
    .action-view:hover {
        background: #0284c7;
        color: white;
    }
    .action-edit {
        background: #fef3c7;
        color: #d97706;
    }
    .action-edit:hover {
        background: #d97706;
        color: white;
    }
    .action-delete {
        background: #fee2e2;
        color: #dc2626;
    }
    .action-delete:hover {
        background: #dc2626;
        color: white;
    }
    .action-prescription {
        background: #e0e7ff;
        color: #4f46e5;
    }
    .action-prescription:hover {
        background: #4f46e5;
        color: white;
    }

    .bg-gradient {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
    }

    .table-dark {
        background: #1e2a47;
    }
    .table tbody tr:hover {
        background-color: #f8f9fc;
    }
</style>
@endsection