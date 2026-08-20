@extends('layouts.admin')

@section('title', 'Accueil')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="display-4">🏠 Bienvenue, {{ Auth::user()->name }} !</h1>
                <p class="lead">Voici votre espace de gestion de la clinique.</p>
                <hr>
                <div class="row mt-5">
                    <div class="col-md-4 mb-3">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h5>Patients</h5>
                                <p>Gérez la liste des patients</p>
                                <a href="{{ route('patients.index') }}" class="btn btn-light">Accéder</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body">
                                <i class="fas fa-user-md fa-3x mb-3"></i>
                                <h5>Médecins</h5>
                                <p>Gérez les médecins</p>
                                <a href="#" class="btn btn-light">Bientôt</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body">
                                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                                <h5>Rendez-vous</h5>
                                <p>Planifiez les consultations</p>
                                <a href="#" class="btn btn-light">Bientôt</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection