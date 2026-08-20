@extends('layouts.admin')

@section('title', 'Médecins')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-user-md me-2"></i> Liste des médecins</h4>
        <a href="{{ route('medecins.create') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="fas fa-plus-circle"></i> Nouveau médecin
        </a>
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
                        <th>Nom complet</th>
                        <th>Spécialité</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Expérience</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medecins as $medecin)
                    <tr>
                        <td>{{ $medecin->id }}</td>
                        <td><i class="fas fa-user-circle text-primary me-2"></i>{{ $medecin->nom }} {{ $medecin->prenom }}</td>
                        <td><span class="badge bg-info">{{ $medecin->specialite->nom ?? 'Non définie' }}</span></td>
                        <td><i class="fas fa-phone-alt text-muted me-1"></i> {{ $medecin->telephone }}</td>
                        <td><i class="fas fa-envelope text-muted me-1"></i> {{ $medecin->email }}</td>
                        <td><i class="fas fa-calendar-alt text-muted me-1"></i> {{ $medecin->annee_experience }} ans</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('medecins.edit', $medecin->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <form action="{{ route('medecins.destroy', $medecin->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Supprimer ce médecin ?')">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4">Aucun médecin. <a href="{{ route('medecins.create') }}">Ajoutez-en un</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection