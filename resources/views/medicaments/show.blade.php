@extends('layouts.admin')

@section('title', 'Détail du médicament')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">💊 {{ $medicament->nom }}</h1>
            <p class="text-muted">Détail complet du médicament</p>
        </div>
        <div>
            <a href="{{ route('medicaments.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
            <a href="{{ route('medicaments.edit', $medicament->id) }}" class="btn btn-warning rounded-pill px-4">
                <i class="fas fa-edit me-2"></i> Modifier
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Informations générales</h5>
                </div>
                <div class="card-body">
                    <p><strong>Code :</strong> <span class="badge bg-secondary">{{ $medicament->code }}</span></p>
                    <p><strong>Forme :</strong> {{ $medicament->forme }}</p>
                    <p><strong>Prix unitaire :</strong> <span class="fw-bold text-success">{{ number_format($medicament->prix_unitaire, 0, ',', ' ') }} FCFA</span></p>
                    <p><strong>Stock :</strong> 
                        @if($medicament->stock <= 5 && $medicament->stock > 0)
                            <span class="badge bg-warning">{{ $medicament->stock }} unités</span>
                        @elseif($medicament->stock == 0)
                            <span class="badge bg-danger">Rupture</span>
                        @else
                            <span class="badge bg-success">{{ $medicament->stock }} unités</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-info text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-notes-medical me-2"></i> Indications</h5>
                </div>
                <div class="card-body">
                    <p>{{ $medicament->indications ?? 'Aucune indication renseignée.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bouton API FDA -->
    <div class="text-center mb-4">
        <button id="fdaSearch" class="btn btn-info rounded-pill px-5 py-2">
            <i class="fas fa-search me-2"></i> Rechercher sur OpenFDA
        </button>
    </div>

    <!-- Résultats FDA -->
    <div id="fdaResults" style="display: none;">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-gradient text-white rounded-top-4">
                <h5 class="mb-0"><i class="fas fa-database me-2"></i> Informations complémentaires (FDA)</h5>
            </div>
            <div class="card-body" id="fdaContent">
                <div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Chargement...</div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-danger text-white rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i> Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-3">
                        <a href="{{ route('medicaments.edit', $medicament->id) }}" class="btn btn-warning rounded-pill px-4">
                            <i class="fas fa-edit me-2"></i> Modifier
                        </a>
                        <form action="{{ route('medicaments.destroy', $medicament->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4" onclick="return confirm('Supprimer ce médicament ?')">
                                <i class="fas fa-trash-alt me-2"></i> Supprimer
                            </button>
                        </form>
                        <a href="{{ route('medicaments.index') }}" class="btn btn-secondary rounded-pill px-4">
                            <i class="fas fa-list me-2"></i> Tous les médicaments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient { background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%); }
</style>

<script>
document.getElementById('fdaSearch').addEventListener('click', function() {
    var drugName = "{{ $medicament->nom }}";
    var resultsDiv = document.getElementById('fdaResults');
    var contentDiv = document.getElementById('fdaContent');
    
    contentDiv.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Recherche en cours...</div>';
    resultsDiv.style.display = 'block';
    
    fetch('/medicaments/search-api/' + encodeURIComponent(drugName))
        .then(response => response.json())
        .then(data => {
            if (data && data.indications) {
                var html = '';
                if (data.indications) html += '<h6><i class="fas fa-stethoscope"></i> Indications</h6><p>' + data.indications + '</p>';
                if (data.warnings) html += '<h6><i class="fas fa-exclamation-triangle"></i> Avertissements</h6><p>' + data.warnings + '</p>';
                if (data.adverse_reactions) html += '<h6><i class="fas fa-heartbeat"></i> Effets indésirables</h6><p>' + data.adverse_reactions + '</p>';
                if (!html) html = '<p class="text-muted">Aucune information trouvée pour ce médicament.</p>';
                contentDiv.innerHTML = html;
            } else {
                contentDiv.innerHTML = '<p class="text-muted">Aucune information trouvée pour ce médicament.</p>';
            }
        })
        .catch(error => {
            contentDiv.innerHTML = '<p class="text-danger">Erreur lors de la recherche. Vérifiez votre connexion Internet.</p>';
        });
});
</script>
@endsection