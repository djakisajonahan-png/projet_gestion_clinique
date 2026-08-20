<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des patients - Clinique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            padding: 30px;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
            color: white;
            padding: 20px 25px;
            border-bottom: none;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .modern-table th {
            background: #f1f3f5;
            color: #1e2a47;
            font-weight: 600;
            padding: 15px 15px;
            border-bottom: 2px solid #dee2e6;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .modern-table td {
            padding: 14px 15px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }

        .modern-table tr:hover {
            background-color: #f8f9fc;
        }

        .modern-table tbody tr:nth-child(even) {
            background-color: #fdfdfd;
        }

        .modern-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        .age-badge {
            background: #eef2ff;
            color: #1e2a47;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }

        /* Boutons d'action - BIEN ESPACÉS */
        .actions-container {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 6px 18px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .btn-edit {
            background: none;
            border: 1px solid #ffc107;
            color: #ffc107;
        }

        .btn-edit:hover {
            background: #ffc107;
            color: white;
            text-decoration: none;
        }

        .btn-delete {
            background: none;
            border: 1px solid #dc3545;
            color: #dc3545;
        }

        .btn-delete:hover {
            background: #dc3545;
            color: white;
        }

        .search-bar {
            background: white;
            border-radius: 50px;
            padding: 5px 5px 5px 20px;
            border: 1px solid #dee2e6;
            transition: all 0.2s;
        }
        .search-bar:focus-within {
            box-shadow: 0 0 0 2px rgba(30, 42, 71, 0.2);
            border-color: #1e2a47;
        }
        .search-bar input {
            border: none;
            outline: none;
            padding: 8px 0;
        }
        .search-bar button {
            border-radius: 50px;
            padding: 8px 20px;
        }
        .pagination-custom {
            display: flex;
            justify-content: flex-end;
            gap: 5px;
        }
        .pagination-custom .page-link {
            border-radius: 50px;
            color: #1e2a47;
            border: 1px solid #dee2e6;
            padding: 8px 16px;
        }
        .pagination-custom .page-item.active .page-link {
            background: #1e2a47;
            color: white;
            border-color: #1e2a47;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="display-6 fw-bold" style="color: #1e2a47;">📋 Gestion des patients</h1>
            <p class="text-muted">Liste complète des patients enregistrés</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm" style="background: #1e2a47; border: none;">
            <i class="fas fa-user-plus me-2"></i> Nouveau patient
        </a>
    </div>

    <!-- Barre de recherche -->
    <div class="mb-4">
        <form method="GET" action="{{ route('patients.index') }}">
            <div class="search-bar d-flex justify-content-between align-items-center">
                <div class="flex-grow-1">
                    <i class="fas fa-search text-muted me-2"></i>
                    <input type="text" name="search" class="w-100" placeholder="Rechercher par nom, prénom, téléphone ou email..." value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>
    </div>

    <!-- Tableau -->
    <div class="main-card">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <span><i class="fas fa-users me-2"></i> Liste des patients</span>
            <span class="badge bg-light text-dark rounded-pill px-3 py-2">{{ $patients->total() }} total</span>
        </div>
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th>Patient</th>
                        <th>Contact</th>
                        <th>Adresse</th>
                        <th style="width: 220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                    <tr>
                        <td class="fw-bold">{{ $patient->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $patient->nom }} {{ $patient->prenom }}</div>
                            <span class="age-badge"><i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($patient->date_naissance)->age }}</span>
                         </td>
                        <td>
                            <div><i class="fas fa-phone-alt text-muted me-2" style="width: 20px;"></i> {{ $patient->telephone }}</div>
                            @if($patient->email)
                                <div class="text-muted small mt-1"><i class="far fa-envelope me-2"></i> {{ $patient->email }}</div>
                            @endif
                         </td>
                        <td><i class="fas fa-map-marker-alt text-muted me-2"></i> {{ Str::limit($patient->adresse, 35) }}</td>
                        <td>
                            <div class="actions-container">
                                <a href="{{ route('patients.edit', $patient->id) }}" class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" onclick="return confirm('Supprimer ce patient ?')">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-user-slash fa-3x text-muted mb-3 d-block"></i>
                                Aucun patient trouvé.
                                @if(request('search'))
                                    <div class="mt-2"><a href="{{ route('patients.index') }}" class="btn btn-link">Voir tous</a></div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 bg-light border-top">
            <div class="row align-items-center">
                <div class="col-md-6 mb-2 mb-md-0">
                    <small class="text-muted">
                        Affichage de {{ $patients->firstItem() ?? 0 }} à {{ $patients->lastItem() ?? 0 }} sur {{ $patients->total() }} patients
                    </small>
                </div>
                <div class="col-md-6">
                    <div class="pagination-custom">
                        {{ $patients->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>