@extends('layouts.admin')

@section('title', 'Modifier un rendez-vous')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-warning text-white rounded-top-4">
        <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier le rendez-vous</h4>
    </div>
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('rendez_vous.update', $rendez_vous->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Patient <span class="text-danger">*</span></label>
                    <select name="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                        <option value="">Sélectionner un patient</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id', $rendez_vous->patient_id) == $patient->id ? 'selected' : '' }}>
                                {{ $patient->nom }} {{ $patient->prenom }} - {{ $patient->telephone }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Médecin <span class="text-danger">*</span></label>
                    <select name="medecin_id" class="form-control @error('medecin_id') is-invalid @enderror" required>
                        <option value="">Sélectionner un médecin</option>
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id }}" {{ old('medecin_id', $rendez_vous->medecin_id) == $medecin->id ? 'selected' : '' }}>
                                {{ $medecin->nom }} {{ $medecin->prenom }} - {{ $medecin->specialite->nom ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('medecin_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $rendez_vous->date) }}" required>
                    @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Heure <span class="text-danger">*</span></label>
                    <input type="time" name="heure" class="form-control @error('heure') is-invalid @enderror" value="{{ old('heure', $rendez_vous->heure) }}" required>
                    @error('heure') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Statut <span class="text-danger">*</span></label>
                    <select name="statut" class="form-control @error('statut') is-invalid @enderror" required>
                        <option value="programme" {{ old('statut', $rendez_vous->statut) == 'programme' ? 'selected' : '' }}>📅 Programmé</option>
                        <option value="confirme" {{ old('statut', $rendez_vous->statut) == 'confirme' ? 'selected' : '' }}>✅ Confirmé</option>
                        <option value="annule" {{ old('statut', $rendez_vous->statut) == 'annule' ? 'selected' : '' }}>❌ Annulé</option>
                        <option value="termine" {{ old('statut', $rendez_vous->statut) == 'termine' ? 'selected' : '' }}>✔️ Terminé</option>
                    </select>
                    @error('statut') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Motif</label>
                <textarea name="motif" rows="3" class="form-control @error('motif') is-invalid @enderror" 
                          placeholder="Raison du rendez-vous...">{{ old('motif', $rendez_vous->motif) }}</textarea>
                @error('motif') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4">💾 Mettre à jour</button>
                <a href="{{ route('rendez_vous.index') }}" class="btn btn-secondary rounded-pill px-4">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection