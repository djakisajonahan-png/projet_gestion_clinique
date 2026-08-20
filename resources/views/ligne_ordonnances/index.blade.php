@extends('layouts.admin')

@section('title', 'Détails des ordonnances')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">📋 Détails des ordonnances</h1>
            <p class="text-muted">Liste des médicaments prescrits par ordonnance</p>
        </div>
        <a href="{{ route('ligne_ordonnances.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus-circle me-2"></i> Ajouter une ligne
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-gradient text-white py-3">
            <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i> Lignes d'ordonnances</h5>
        </div>
        <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success m-3">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Ordonnance</th>
                            <th>Médicament</th>
                            <th>Dosage</th>
                            <th>Durée</th>
                            <th>Instructions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lignes as $ligne)
                        <tr>
                            <td>{{ $ligne->id }}</td>
                            <td>Ordonnance #{{ $ligne->ordonnance_id }}</small></td>
                            <td>{{ $ligne->medicament->nom ?? 'N/A' }} ({{ $ligne->medicament->forme ?? '' }})</small></td>
                            <td>{{ $ligne->dosage }}</td>
                            <td>{{ $ligne->duree }}</td>
                            <td>{{ Str::limit($ligne->instructions, 30) }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('ligne_ordonnances.show', $ligne->id) }}" class="btn btn-sm btn-info">Voir</a>
                                    <a href="{{ route('ligne_ordonnances.edit', $ligne->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                                    <form action="{{ route('ligne_ordonnances.destroy', $ligne->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">Aucune ligne d'ordonnance. <a href="{{ route('ligne_ordonnances.create') }}">Ajoutez-en une</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient { background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%); }
</style>
@endsection