@extends('layouts.admin')

@section('title', 'Spécialités')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-gradient text-white d-flex justify-content-between align-items-center rounded-top-4">
        <h4 class="mb-0"><i class="fas fa-tags me-2"></i> Liste des spécialités</h4>
        <a href="{{ route('specialites.create') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="fas fa-plus-circle"></i> Nouvelle spécialité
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
                        <th>Nom</th>
                        <th>Description</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($specialites as $specialite)
                    <tr>
                        <td>{{ $specialite->id }}</td>
                        <td><i class="fas fa-tag text-primary me-2"></i>{{ $specialite->nom }}</td>
                        <td>{{ Str::limit($specialite->description, 50) }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('specialites.edit', $specialite->id) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <form action="{{ route('specialites.destroy', $specialite->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Supprimer cette spécialité ?')">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <td colspan="4" class="text-center py-4">Aucune spécialité. <a href="{{ route('specialites.create') }}">Ajoutez-en une</a>.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
    }
    .btn-outline-warning:hover {
        background: #ffc107;
        color: white;
    }
    .btn-outline-danger:hover {
        background: #dc3545;
        color: white;
    }
</style>
@endsection