@extends('layouts.admin')

@section('title', 'Nouvelle ordonnance')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">📝 Nouvelle ordonnance</h1>
            <p class="text-muted">Créer une ordonnance à partir d’une consultation</p>
        </div>
        <a href="{{ route('ordonnances.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Retour
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-prescription-bottle me-2"></i> Informations</h5>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                        </div>
                    @endif

                    <form action="{{ route('ordonnances.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold">Consultation associée <span class="text-danger">*</span></label>
                            <select name="consultation_id" class="form-select" required>
                                <option value="">Choisir une consultation</option>
                                @foreach($consultations as $consultation)
                                    <option value="{{ $consultation->id }}" {{ old('consultation_id') == $consultation->id ? 'selected' : '' }}>
                                        Dr. {{ $consultation->rendezVous->medecin->nom ?? 'N/A' }} {{ $consultation->rendezVous->medecin->prenom ?? '' }} –
                                        {{ $consultation->rendezVous->patient->nom ?? 'N/A' }} {{ $consultation->rendezVous->patient->prenom ?? '' }}
                                        ({{ date('d/m/Y', strtotime($consultation->created_at)) }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Une ordonnance est liée à une consultation existante.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('ordonnances.index') }}" class="btn btn-outline-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Créer l’ordonnance</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
    }
</style>
@endsection