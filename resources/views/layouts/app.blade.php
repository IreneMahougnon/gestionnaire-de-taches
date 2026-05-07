<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->

    <style>
        body{
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main{
            flex: 1;
        }
    </style>

</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo">
                <a href="/Food App/food-manager-1/index.php">
                    <i class="fas fa-utensils"></i>
                    <span>Task Manager</span>
                </a>
            </div>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>

            <nav class="main-nav" id="mainNav">
                <ul>
                    <li><a href="/Food App/food-manager-1/index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="/Food App/food-manager-1/pages/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
                        </li>
                        <li><a href="/Food App/food-manager-1/pages/product-list.php">
                            <i class="fas fa-list"></i> Mes tâches</a>
                        </li>
                        <li><a href="/Food App/food-manager-1/pages/product-list.php">
                            <i class="fas fa-list"></i> Ajouter une tâche</a>
                        </li>
                        <li class="user-menu">
                            <a href="#"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
                            <ul class="dropdown">
                                <li><a href="/Food App/food-manager-1/pages/profile.php">
                                    <i class="fas fa-user-cog"></i> Profil</a>
                                </li>
                                <li><a href="/Food App/food-manager-1/pages/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li><a href="/Food App/food-manager-1/pages/login.php">
                            <i class="fas fa-sign-in-alt"></i> Connexion</a>
                        </li>
                        <li><a href="/Food App/food-manager-1/pages/register.php">
                            <i class="fas fa-user-plus"></i> Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    
    
    <main>

        @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
        @endif

        @yield('content')
    </main>

    <footer>
    <p>&copy; {{date("Y")}} ; Task Manager. All rights reserved.</p>
    </footer>

    <script>
    document.getElementById('mobileMenuBtn').addEventListener('click', function() {
        document.getElementById('mainNav').classList.toggle('show');
        this.classList.toggle('active');
    });
    </script>
   <script src="{{asset('js/bootstrap.bundle.min.js')}}" ></script>
</body>
</html>