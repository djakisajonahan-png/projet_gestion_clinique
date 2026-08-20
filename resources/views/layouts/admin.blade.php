<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #1e2a47 0%, #2c3e66 100%);
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.5rem;
        }

        .sidebar-header p {
            font-size: 0.8rem;
            margin: 5px 0 0;
            opacity: 0.8;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: block;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .menu-item i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            padding-left: 30px;
        }

        .menu-item.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }

        .dropdown-submenu {
            padding-left: 20px;
        }

        .dropdown-submenu .menu-item {
            padding: 8px 20px;
            font-size: 0.9rem;
        }

        .dropdown-toggle {
            cursor: pointer;
        }

        /* ========== CONTENU PRINCIPAL ========== */
        .content {
            margin-left: 260px;
            padding: 20px;
            min-height: 100vh;
        }

        .top-nav {
            background: white;
            border-radius: 12px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: none;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar-header h3,
            .sidebar-header p,
            .menu-item span {
                display: none;
            }
            .content {
                margin-left: 70px;
            }
            .menu-item i {
                font-size: 1.2rem;
                margin-right: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- ========== SIDEBAR ========== -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>🏥 Clinique</h3>
            <p>Gestion Médicale</p>
        </div>
        <div class="sidebar-menu">
            <!-- Tableau de bord -->
            <a href="/dashboard" class="menu-item">
                <i class="fas fa-tachometer-alt"></i> <span>Tableau de bord</span>
            </a>

            <!-- Patients -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-users"></i> <span>Patients</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('patients.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('patients.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

            <!-- Spécialités -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-tags"></i> <span>Spécialités</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('specialites.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('specialites.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

            <!-- Médecins -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-user-md"></i> <span>Médecins</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('medecins.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('medecins.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

            <!-- Rendez-vous -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-calendar-alt"></i> <span>Rendez-vous</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('rendez_vous.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('rendez_vous.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

            <!-- Consultations -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-stethoscope"></i> <span>Consultations</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('consultations.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('consultations.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

                    <!-- Médicaments -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-pills"></i> <span>Médicaments</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('medicaments.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('medicaments.create') }}" class="menu-item">➕ Ajouter</a>
                    <a href="{{ route('medicaments.search-api', ['name' => 'paracetamol']) }}" class="menu-item">🔍 Recherche API</a>
                </div>
            </div>

            <!-- Ordonnances -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-prescription-bottle"></i> <span>Ordonnances</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('ordonnances.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('ordonnances.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

            <!-- Détails ordonnances -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-list-ul"></i> <span>Détails</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('ligne_ordonnances.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('ligne_ordonnances.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

            <!-- Factures -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-file-invoice-dollar"></i> <span>Factures</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('factures.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('factures.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>

            <!-- Paiements -->
            <div class="dropdown-menu-item">
                <a href="#" class="menu-item dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-credit-card"></i> <span>Paiements</span>
                </a>
                <div class="dropdown-submenu" style="display: none;">
                    <a href="{{ route('paiements.index') }}" class="menu-item">📋 Liste</a>
                    <a href="{{ route('paiements.create') }}" class="menu-item">➕ Ajouter</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== CONTENU PRINCIPAL ========== -->
    <div class="content">
        <div class="top-nav">
            <div>
                <i class="fas fa-bars" style="cursor: pointer;" onclick="toggleMenu()"></i>
            </div>
            <div class="user-info">
                <span><i class="fas fa-user-circle"></i> {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
        @yield('content')
    </div>

    <!-- ========== SCRIPTS ========== -->
    <script>
        function toggleMenu() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
            document.querySelector('.content').classList.toggle('expanded');
        }

        function toggleDropdown(element) {
            var submenu = element.nextElementSibling;
            if (submenu.style.display === 'none' || submenu.style.display === '') {
                submenu.style.display = 'block';
            } else {
                submenu.style.display = 'none';
            }
        }

        // Fermer tous les sous-menus au chargement
        document.querySelectorAll('.dropdown-submenu').forEach(function(el) {
            el.style.display = 'none';
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>