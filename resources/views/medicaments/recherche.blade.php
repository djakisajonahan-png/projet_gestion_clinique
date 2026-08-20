@extends('layouts.admin')

@section('title', 'Recherche médicament (API)')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-search me-2"></i> Rechercher un médicament (OpenFDA)</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('medicaments.recherche-api') }}" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="nom" class="form-control" placeholder="Ex: Paracetamol, Aspirin, Ibuprofen..." value="{{ $drugName ?? '' }}" required>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Rechercher</button>
                        </div>
                    </form>

                    @if(isset($resultat))
                        @if($resultat && $resultat['indications'])
                            <div class="alert alert-info">
                                <h5><i class="fas fa-capsules"></i> {{ $resultat['brand_name'] ?? $drugName }}</h5>
                                <hr>
                                <strong>Indications :</strong> {{ $resultat['indications'] }}<br>
                                @if($resultat['warnings'])
                                    <strong>Avertissements :</strong> {{ $resultat['warnings'] }}<br>
                                @endif
                                @if($resultat['adverse_reactions'])
                                    <strong>Effets indésirables :</strong> {{ $resultat['adverse_reactions'] }}
                                @endif
                            </div>
                        @else
                            <div class="alert alert-warning">
                                Aucune information trouvée pour "<strong>{{ $drugName }}</strong>". Vérifiez l’orthographe (nom en anglais).
                            </div>
                        @endif
                    @elseif(isset($drugName))
                        <div class="alert alert-warning">Veuillez saisir un nom de médicament.</div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-database fa-3x mb-2"></i>
                            <p>Entrez un nom (en anglais) pour obtenir les indications, avertissements et effets indésirables depuis l’API publique FDA.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection