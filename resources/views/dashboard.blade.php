@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid px-4">
    <!-- Section de bienvenue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-card">
                <div class="welcome-text">
                    <h1 class="display-5 fw-bold"> Bonjour, {{ Auth::user()->name }} !</h1>
                    <p class="mb-0">Bienvenue sur votre tableau de bord de gestion de clinique</p>
                </div>
                <div class="weather-card">
                    <div class="weather-icon">
                        <img src="https://openweathermap.org/img/wn/01d@2x.png" width="60" alt="Météo">
                    </div>
                    <div class="weather-info">
                        <div class="weather-temp">28°C</div>
                        <div class="weather-desc">Ensoleillé</div>
                        <div class="weather-city">Douala</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartes statistiques -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value">{{ \App\Models\Patient::count() }}</div>
                <div class="stat-label">Patients</div>
                <div class="stat-trend">+12% ce mois</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="stat-value">{{ \App\Models\Medecin::count() }}</div>
                <div class="stat-label">Médecins</div>
                <div class="stat-trend">+2 nouveaux</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-value">{{ \App\Models\RendezVous::count() }}</div>
                <div class="stat-label">Rendez-vous</div>
                <div class="stat-trend">Ce mois</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div class="stat-value">{{ \App\Models\Consultation::count() }}</div>
                <div class="stat-label">Consultations</div>
                <div class="stat-trend">Terminées</div>
            </div>
        </div>
    </div>

    <!-- Section d'activité récente -->
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card activity-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i> Activités récentes</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @php
                            $dernierPatient = \App\Models\Patient::latest()->first();
                            $dernierRdv = \App\Models\RendezVous::latest()->first();
                            $dernierPaiement = \App\Models\Paiement::latest()->first();
                        @endphp
                        @if($dernierPatient)
                        <li class="list-group-item d-flex align-items-center">
                            <div class="activity-icon bg-primary">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <strong>Nouveau patient</strong><br>
                                <small>{{ $dernierPatient->nom }} {{ $dernierPatient->prenom }} a été ajouté</small>
                            </div>
                            <div class="ms-auto text-muted small">{{ $dernierPatient->created_at->diffForHumans() }}</div>
                        </li>
                        @endif
                        @if($dernierRdv)
                        <li class="list-group-item d-flex align-items-center">
                            <div class="activity-icon bg-success">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div>
                                <strong>Nouveau rendez-vous</strong><br>
                                <small>Programmé pour le {{ date('d/m/Y', strtotime($dernierRdv->date)) }}</small>
                            </div>
                            <div class="ms-auto text-muted small">{{ $dernierRdv->created_at->diffForHumans() }}</div>
                        </li>
                        @endif
                        @if($dernierPaiement)
                        <li class="list-group-item d-flex align-items-center">
                            <div class="activity-icon bg-info">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>
                                <strong>Paiement reçu</strong><br>
                                <small>{{ number_format($dernierPaiement->montant, 0, ',', ' ') }} FCFA</small>
                            </div>
                            <div class="ms-auto text-muted small">{{ $dernierPaiement->created_at->diffForHumans() }}</div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card reminder-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i> Rappels</h5>
                </div>
                <div class="card-body">
                    <div class="reminder-item">
                        <i class="fas fa-prescription-bottle text-primary"></i>
                        <span>{{ \App\Models\Medicament::where('stock', '<=', 5)->count() }} médicaments en stock faible</span>
                    </div>
                    <div class="reminder-item">
                        <i class="fas fa-calendar-day text-warning"></i>
                        <span>{{ \App\Models\RendezVous::whereDate('date', today())->count() }} rendez-vous aujourd'hui</span>
                    </div>
                    <div class="reminder-item">
                        <i class="fas fa-file-invoice-dollar text-danger"></i>
                        <span>{{ \App\Models\Facture::where('statut', 'impayee')->count() }} factures impayées</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Section bienvenue */
    .welcome-card {
        background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
        border-radius: 20px;
        padding: 25px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .welcome-text h1 {
        margin-bottom: 5px;
    }
    .welcome-text p {
        opacity: 0.8;
    }

    /* Carte météo */
    .weather-card {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border-radius: 50px;
        padding: 10px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .weather-temp {
        font-size: 1.8rem;
        font-weight: bold;
    }
    .weather-desc {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    .weather-city {
        font-size: 0.8rem;
        opacity: 0.7;
    }

    /* Cartes statistiques */
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.5rem;
        color: white;
    }
    .stat-card-primary .stat-icon { background: linear-gradient(135deg, #1e2a47, #2c3e66); }
    .stat-card-success .stat-icon { background: linear-gradient(135deg, #28a745, #20c997); }
    .stat-card-info .stat-icon { background: linear-gradient(135deg, #17a2b8, #138496); }
    .stat-card-warning .stat-icon { background: linear-gradient(135deg, #ffc107, #fd7e14); }
    .stat-value {
        font-size: 2rem;
        font-weight: bold;
        color: #1e2a47;
    }
    .stat-label {
        color: #6c757d;
        font-size: 0.85rem;
        margin-top: 5px;
    }
    .stat-trend {
        font-size: 0.7rem;
        color: #28a745;
        margin-top: 8px;
    }

    /* Activités */
    .activity-card, .reminder-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: white;
    }
    .reminder-item {
        padding: 12px 0;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .reminder-item:last-child {
        border-bottom: none;
    }
    .reminder-item i {
        width: 25px;
    }
</style>
@endsection