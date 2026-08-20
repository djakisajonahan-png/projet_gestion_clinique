<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des factures</title>
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Roboto, sans-serif;
            padding: 20px;
        }
        .container-custom {
            max-width: 1300px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .btn-add {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-add:hover { background: #218838; }
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #1e2a47, #2c3e66);
            color: white;
            padding: 15px 20px;
            font-weight: bold;
        }
        .card-body { padding: 0; }
        .alert {
            margin: 20px;
            padding: 12px;
            border-radius: 12px;
            background: #d4edda;
            color: #155724;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 12px 8px;
            vertical-align: middle;
        }
        .table th {
            background: #1e2a47;
            color: white;
            font-weight: 600;
        }
        .table tr:nth-child(even) { background-color: #f8f9fc; }
        .table tr:hover { background-color: #e9ecef; }
        .badge {
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            color: white;
        }
        .badge-success { background: #28a745; }
        .badge-warning { background: #ffc107; color: #212529; }
        .badge-danger { background: #dc3545; }
        .btn-sm {
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }
        .btn-info { background: #17a2b8; color: white; border: none; }
        .btn-warning { background: #ffc107; color: #212529; border: none; }
        .btn-danger { background: #dc3545; color: white; border: none; }
        .btn-sm:hover { opacity: 0.8; }
        .card-footer {
            background: #f8f9fa;
            padding: 12px 20px;
            font-size: 0.8rem;
            border-top: 1px solid #e9ecef;
        }
        @media (max-width: 768px) {
            .table th, .table td { padding: 8px 4px; font-size: 0.8rem; }
            .btn-sm { padding: 3px 8px; font-size: 0.7rem; }
        }
    </style>
</head>
<body>
<div class="container-custom">
    <div class="header">
        <div>
            <h1 style="margin:0; color:#1e2a47;">💰 Gestion des factures</h1>
            <p style="color:#6c757d; margin:0;">Liste des factures émises</p>
        </div>
        <a href="{{ route('factures.create') }}" class="btn-add">
            <i class="fas fa-plus-circle"></i> Nouvelle facture
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-file-invoice-dollar"></i> Toutes les factures
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>N° Facture</th><th>Patient</th><th>Montant</th><th>Date d'émission</th><th>Statut</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($factures as $facture)
                        <tr>
                            <td>{{ $facture->numero_facture }}</td>
                            <td>
                                <i class="fas fa-user-circle"></i> {{ $facture->consultation->patient->nom ?? '' }} {{ $facture->consultation->patient->prenom ?? '' }}
                            </td>
                            <td><strong>{{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</strong></td>
                            <td>{{ date('d/m/Y', strtotime($facture->date_emission)) }}</td>
                            <td>
                                @if($facture->statut == 'payee')
                                    <span class="badge badge-success">Payée</span>
                                @elseif($facture->statut == 'partielle')
                                    <span class="badge badge-warning">Partielle</span>
                                @else
                                    <span class="badge badge-danger">Impayée</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('factures.show', $facture->id) }}" class="btn-sm btn-info">Voir</a>
                                <a href="{{ route('factures.edit', $facture->id) }}" class="btn-sm btn-warning">Modifier</a>
                                <form action="{{ route('factures.destroy', $facture->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center; padding:30px;">Aucune facture. <a href="{{ route('factures.create') }}">Créer une facture</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            Total: {{ count($factures) }} factures
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>