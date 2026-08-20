<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique Médicale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .hero {
            text-align: center;
            padding: 100px 20px;
            color: white;
        }
        .btn-custom {
            background: white;
            color: #667eea;
            padding: 12px 30px;
            margin: 10px;
            border-radius: 50px;
            font-weight: bold;
            border: none;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 50px;
        }
        .feature-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            width: 250px;
            text-align: center;
            color: white;
            transition: all 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.2);
        }
        .feature-card i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="hero">
        <h1 class="display-3 fw-bold">🏥 Clinique Médicale</h1>
        <p class="lead">Prenez soin de votre santé avec nos professionnels</p>

        @if (Route::has('login'))
            @auth
                <a href="{{ url('/home') }}" class="btn-custom btn">📊 Tableau de bord</a>
            @else
                <a href="{{ route('login') }}" class="btn-custom btn">🔐 Connexion</a>
                <a href="{{ route('register') }}" class="btn-custom btn">📝 Inscription</a>
            @endauth
        @endif

        <div class="features">
            <div class="feature-card">
                <i class="fas fa-user-md"></i>
                <h4>Médecins experts</h4>
                <p>Des professionnels à votre écoute</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-calendar-alt"></i>
                <h4>Rendez-vous faciles</h4>
                <p>Prenez rendez-vous en ligne</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-heartbeat"></i>
                <h4>Soins de qualité</h4>
                <p>Équipements modernes</p>
            </div>
        </div>
    </div>
</body>
</html>