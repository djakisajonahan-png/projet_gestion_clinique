@extends('layouts.admin')

@section('title', 'Détail de l\'ordonnance')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">📄 Ordonnance {{ $ordonnance->id }}</h1>
            <p class="text-muted">Détail complet de la prescription</p>
        </div>
        <div>
            <a href="{{ route('ordonnances.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
            <button onclick="window.print();" class="btn btn-info rounded-pill px-4 text-white">
                <i class="fas fa-print me-2"></i> Imprimer
            </button>
        </div>
    </div>

    <!-- Informations patient et médecin -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-primary text-white rounded-top-4 no-print">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> Patient</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-patient bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-circle fa-3x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ $ordonnance->consultation->patient->nom ?? 'N/A' }} {{ $ordonnance->consultation->patient->prenom ?? '' }}</h4>
                            <small class="text-muted">ID: {{ $ordonnance->consultation->patient->id ?? '' }}</small>
                        </div>
                    </div>
                    <hr>
                    <p><i class="fas fa-calendar-alt me-2 text-primary"></i> <strong>Âge :</strong> {{ \Carbon\Carbon::parse($ordonnance->consultation->patient->date_naissance ?? '2000-01-01')->age }} ans</p>
                    <p><i class="fas fa-phone-alt me-2 text-primary"></i> <strong>Téléphone :</strong> {{ $ordonnance->consultation->patient->telephone ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-success text-white rounded-top-4 no-print">
                    <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> Médecin</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-doctor bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-md fa-3x text-success"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">Dr. {{ $ordonnance->consultation->medecin->nom ?? 'N/A' }} {{ $ordonnance->consultation->medecin->prenom ?? '' }}</h4>
                            <small class="text-muted">ID: {{ $ordonnance->consultation->medecin->id ?? '' }}</small>
                        </div>
                    </div>
                    <hr>
                    <p><i class="fas fa-stethoscope me-2 text-success"></i> <strong>Spécialité :</strong> {{ $ordonnance->consultation->medecin->specialite->nom ?? 'Généraliste' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des prescriptions -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-gradient text-white py-3 no-print">
            <h5 class="mb-0"><i class="fas fa-prescription-bottle me-2"></i> Prescriptions médicales</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="print-table">
                    <thead class="table-dark">
                        <tr>
                            <th class="py-3">Médicament</th>
                            <th class="py-3">Dosage</th>
                            <th class="py-3">Durée</th>
                            <th class="py-3">Instructions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ordonnance->lignes as $ligne)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-capsules text-primary fa-lg no-print"></i>
                                    <div>
                                        <strong>{{ $ligne->medicament->nom ?? 'N/A' }}</strong>
                                        <br><small class="text-muted">{{ $ligne->medicament->forme ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-info px-3 py-2 no-print">{{ $ligne->dosage }}</span><span class="d-print-inline">{{ $ligne->dosage }}</span></td>
                            <td><span class="badge bg-secondary px-3 py-2 no-print">{{ $ligne->duree }}</span><span class="d-print-inline">{{ $ligne->duree }}</span></td>
                            <td>{{ $ligne->instructions ?? '-' }}</small></td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <i class="fas fa-prescription-bottle fa-3x text-muted mb-2 d-block no-print"></i>
                                    Aucune ligne d'ordonnance.
                                    <a href="{{ route('ligne_ordonnances.create', ['ordonnance_id' => $ordonnance->id]) }}" class="d-block mt-2 no-print">Ajouter un médicament</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-light no-print">
            <small><i class="fas fa-calendar-alt me-1"></i> Émise le {{ $ordonnance->created_at ? date('d/m/Y H:i', strtotime($ordonnance->created_at)) : 'date inconnue' }}</small>
        </div>
    </div>
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
    }
    .avatar-patient, .avatar-doctor {
        width: 60px;
        height: 60px;
        background: #f0f2f5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* STYLES POUR L'IMPRESSION */
    @media print {
        /* Cacher tous les éléments superflus */
        .sidebar, .top-nav, .btn, .card-header, .alert, footer, .actions, .navbar, .no-print, .bg-gradient, .avatar-patient, .avatar-doctor, .badge, i.fa, .btn-outline-secondary, .btn-info {
            display: none !important;
        }
        /* Afficher les valeurs des badges en texte normal */
        .d-print-inline {
            display: inline !important;
        }
        /* Garder le tableau avec bordures noires */
        .table, .table th, .table td {
            border: 1px solid black !important;
            border-collapse: collapse !important;
        }
        .table th {
            background-color: #ddd !important;
            color: black !important;
        }
        body {
            background: white;
            padding: 0;
            margin: 0;
        }
        .content {
            margin: 0 !important;
            padding: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        /* Forcer l'affichage des textes des badges */
        .badge {
            background: transparent !important;
            color: black !important;
            padding: 0 !important;
            font-weight: normal;
        }
    }
    /* Affichage normal : cacher les versions texte pour l'écran */
    .d-print-inline {
        display: none;
    }
</style>
@endsection