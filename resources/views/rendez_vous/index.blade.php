@extends('layouts.admin')

@section('title', 'Rendez-vous')

@section('content')
<div class="container-fluid px-4">
    <!-- En-tête avec bouton bien espacé -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">📅 Gestion des rendez-vous</h1>
            <p class="text-muted">Liste complète des rendez-vous programmés</p>
        </div>
        <div>
            <a href="{{ route('rendez_vous.create') }}" class="btn btn-success rounded-pill px-4 py-2 shadow-sm">
                <i class="fas fa-plus-circle me-2"></i> Nouveau rendez-vous
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt me-2"></i> Liste des rendez-vous</span>
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">Total: {{ count($rendez_vous) }} rendez-vous</span>
            </div>
        </div>
        <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success m-3">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 modern-table">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 px-4" style="width: 60px;">ID</th>
                            <th class="py-3">Patient</th>
                            <th class="py-3">Médecin / Spécialité</th>
                            <th class="py-3" style="width: 120px;">Date</th>
                            <th class="py-3" style="width: 80px;">Heure</th>
                            <th class="py-3" style="width: 110px;">Statut</th>
                            <th class="py-3 text-center" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendez_vous as $rdv)
                        <tr>
                            <td class="px-4 fw-bold text-primary">{{ $rdv->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle">
                                        {{ strtoupper(substr($rdv->patient->prenom ?? 'J', 0, 1)) }}{{ strtoupper(substr($rdv->patient->nom ?? 'D', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $rdv->patient->nom ?? '' }} {{ $rdv->patient->prenom ?? '' }}</div>
                                        <small class="text-muted"><i class="fas fa-phone-alt me-1"></i> {{ $rdv->patient->telephone ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">Dr. {{ $rdv->medecin->nom ?? '' }} {{ $rdv->medecin->prenom ?? '' }}</div>
                                <small class="text-muted"><i class="fas fa-stethoscope me-1"></i> {{ $rdv->medecin->specialite->nom ?? 'Spécialité non définie' }}</small>
                            </td>
                            <td>
                                <i class="fas fa-calendar-day text-muted me-1"></i> {{ date('d/m/Y', strtotime($rdv->date)) }}
                            </td>
                            <td>
                                <i class="fas fa-clock text-muted me-1"></i> {{ date('H:i', strtotime($rdv->heure)) }}
                            </td>
                            <td>
                                @if($rdv->statut == 'programme')
                                    <span class="badge bg-warning px-3 py-2">📅 Programmé</span>
                                @elseif($rdv->statut == 'confirme')
                                    <span class="badge bg-success px-3 py-2">✅ Confirmé</span>
                                @elseif($rdv->statut == 'annule')
                                    <span class="badge bg-danger px-3 py-2">❌ Annulé</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">✔️ Terminé</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('rendez_vous.edit', $rdv->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        <i class="fas fa-edit me-1"></i> Modifier
                                    </a>
                                    <form action="{{ route('rendez_vous.destroy', $rdv->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3" onclick="return confirm('Supprimer ce rendez-vous ?')">
                                            <i class="fas fa-trash-alt me-1"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-5"><i class="fas fa-calendar-times fa-3x text-muted mb-2 d-block"></i>Aucun rendez-vous. <a href="{{ route('rendez_vous.create') }}">Ajoutez-en un</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-4 py-3 bg-light border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small class="text-muted">
                    <i class="fas fa-chart-simple me-1"></i> Total: <strong>{{ count($rendez_vous) }}</strong> rendez-vous
                </small>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
    }
    .avatar-circle {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
        color: white;
        flex-shrink: 0;
    }
    .modern-table tbody tr {
        transition: all 0.2s;
    }
    .modern-table tbody tr:hover {
        background-color: #f53851;
    }
    .btn-primary {
        background: #1e2a47;
        border: none;
    }
    .btn-primary:hover {
        background: #f72f2f;
        transform: translateY(-1px);
    }
    .btn-danger:hover {
        transform: translateY(-1px);
        
    }
    .btn-success {
        background: linear-gradient(135deg, #eb3e3e, #8988e9);
        border: none;
        padding-top: 2px;
        
    }
    .btn-success:hover {
        transform: translateY(-1px);
    }
    .gap-3 {
        gap: 1rem;
    }
</style>
@endsection