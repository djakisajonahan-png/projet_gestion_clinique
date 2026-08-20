@extends('layouts.admin')

@section('title', 'Modifier une spécialité')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-gradient text-white rounded-top-4">
        <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier la spécialité</h4>
    </div>
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form action="{{ route('specialites.update', $specialite->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                       value="{{ old('nom', $specialite->nom) }}" required>
                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                          placeholder="Description de la spécialité...">{{ old('description', $specialite->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4">💾 Mettre à jour</button>
                <a href="{{ route('specialites.index') }}" class="btn btn-secondary rounded-pill px-4">Retour</a>
            </div>
        </form>
    </div>
</div>

<style>
    .bg-gradient { background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%); }
</style>
@endsection