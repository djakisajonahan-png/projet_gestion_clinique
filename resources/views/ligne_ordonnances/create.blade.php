<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle prescription</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            padding: 2rem 1rem;
            min-height: 100vh;
        }

        .container-custom {
            max-width: 900px;
            margin: 0 auto;
        }

        .card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .card-header h1 {
            font-size: 1.8rem;
            margin-bottom: 0.25rem;
        }

        .card-header p {
            font-size: 0.85rem;
            opacity: 0.85;
        }

        .card-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 0.5rem;
            color: #1e2a47;
        }

        .required {
            color: #dc3545;
            margin-left: 4px;
        }

        select, input, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 16px;
            font-size: 0.95rem;
            transition: all 0.2s;
            background-color: #fff;
        }

        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #2c3e66;
            box-shadow: 0 0 0 3px rgba(44, 62, 102, 0.2);
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .col {
            flex: 1;
            min-width: 200px;
        }

        .form-text {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }

        .alert {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 1rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            color: #721c24;
        }

        .alert ul {
            margin: 0;
            padding-left: 1.2rem;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn {
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-secondary {
            background: #f8f9fa;
            color: #495057;
            border: 1px solid #ced4da;
        }

        .btn-secondary:hover {
            background: #e9ecef;
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(40, 167, 69, 0.3);
        }

        @media (max-width: 640px) {
            .row {
                flex-direction: column;
                gap: 0;
            }
            .card-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <div class="card">
            <div class="card-header">
                <h1><i class="fas fa-prescription-bottle" style="margin-right: 10px;"></i> Nouvelle prescription</h1>
                <p>Ajouter un médicament à une ordonnance</p>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('ligne_ordonnances.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Ordonnance <span class="required">*</span></label>
                                <select name="ordonnance_id" required>
                                    <option value="">Choisir une ordonnance</option>
                                    @foreach($ordonnances as $ordonnance)
                                        <option value="{{ $ordonnance->id }}" {{ old('ordonnance_id') == $ordonnance->id ? 'selected' : '' }}>
                                            #{{ $ordonnance->id }} (Consultation #{{ $ordonnance->consultation_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Médicament <span class="required">*</span></label>
                                <select name="medicament_id" required>
                                    <option value="">Choisir un médicament</option>
                                    @foreach($medicaments as $medicament)
                                        <option value="{{ $medicament->id }}" {{ old('medicament_id') == $medicament->id ? 'selected' : '' }}>
                                            {{ $medicament->nom }} ({{ $medicament->forme }}) – {{ number_format($medicament->prix_unitaire, 0, ',', ' ') }} FCFA
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Dosage <span class="required">*</span></label>
                                <input type="text" name="dosage" value="{{ old('dosage') }}" placeholder="Ex: 500mg, 2 comprimés" required>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Durée <span class="required">*</span></label>
                                <input type="text" name="duree" value="{{ old('duree') }}" placeholder="Ex: 7 jours, 1 mois" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Instructions</label>
                        <textarea name="instructions" rows="3" placeholder="Instructions particulières (à prendre avec de la nourriture, etc.)">{{ old('instructions') }}</textarea>
                        <div class="form-text"><i class="fas fa-info-circle"></i> Optionnel – informations pour le patient.</div>
                    </div>

                    <div class="actions">
                        <a href="{{ route('ligne_ordonnances.index') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Font Awesome pour les icônes (optionnel, améliore le visuel) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>