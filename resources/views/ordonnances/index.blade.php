<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des ordonnances</title>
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
            background: #6c757d;
            color: white;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
        }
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
            <h1 style="margin:0; color:#1e2a47;">📜 Gestion des ordonnances</h1>
            <p style="color:#6c757d; margin:0;">Liste des prescriptions émises</p>
        </div>
        <a href="{{ route('ordonnances.create') }}" class="btn-add">
            <i class="fas fa-plus-circle"></i> Nouvelle ordonnance
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-prescription-bottle"></i> Toutes les ordonnances
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>ID</th><th>Patient</th><th>Consultation</th><th>Date d'émission</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($ordonnances as $ordonnance)
                        <tr>
                            <td>#{{ $ordonnance->id }}</td>
                            <td>
                                <i class="fas fa-user-circle"></i> {{ $ordonnance->consultation->patient->nom ?? '' }} {{ $ordonnance->consultation->patient->prenom ?? '' }}
                            </td>
                            <td>Consultation #{{ $ordonnance->consultation_id }}<br>
                                <small>{{ date('d/m/Y', strtotime($ordonnance->consultation->created_at ?? 'now')) }}</small>
                            </td>
                            <td>{{ date('d/m/Y H:i', strtotime($ordonnance->created_at)) }}</td>
                            <td>
                                <a href="{{ route('ordonnances.show', $ordonnance->id) }}" class="btn-sm btn-info">Voir</a>
                                <a href="{{ route('ordonnances.edit', $ordonnance->id) }}" class="btn-sm btn-warning">Modifier</a>
                                <form action="{{ route('ordonnances.destroy', $ordonnance->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center; padding:30px;">Aucune ordonnance. <a href="{{ route('ordonnances.create') }}">Créer une ordonnance</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            Total: {{ count($ordonnances) }} ordonnances
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>