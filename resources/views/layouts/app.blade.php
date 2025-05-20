<!DOCTYPE html>
<html lang="en">
<head>
    @yield('styles')
    <meta charset="UTF-8">
    <title>PharmaLink</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }

       .header {
    background-color: #16a34a; /* Couleur vert médicale */
    color: white;
    display: flex;
    align-items: center; /* Centrer verticalement */
    justify-content: space-between; /* Espacer les éléments */
    padding: 15px 30px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0; /* Garder l'en-tête fixé en haut */
    z-index: 1000; /* Assurer que le header soit au-dessus des autres éléments */
}

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
        }

        /* Rendre le logo circulaire */
        .logo img {
            width: 40px;  /* Taille de l'image */
            height: 40px; /* Taille de l'image */
            border-radius: 50%; /* Cela rend l'image circulaire */
            object-fit: cover; /* Cela évite que l'image se déforme */
            margin-right: 10px;
        }

        .logo span {
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 5px; /* Pour rendre les liens en forme de bouton */
            transition: background-color 0.3s ease, transform 0.2s ease; /* Effet de transition */
        }

        .nav-links a:hover {
            background-color: #3b82f6; /* Couleur de fond au survol */
            transform: scale(1.05); /* Effet de zoom lors du survol */
        }

        .nav-links a:active {
            background-color: #2563eb; /* Couleur lorsque le bouton est cliqué */
        }

        .container {
            padding: 30px;
        }

        /* Ajouter un style pour les boutons de la barre de navigation */
    </style>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <a href="{{ url('/') }}" class="logo">
<img src="{{ asset('images/logo.jfif') }}" alt="PharmaLink Logo">
            <span>PharmaLink</span>
        </a>

        <nav class="nav-links">
            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @else
                <span>Hi, {{ Auth::user()->name }}</span>

                <!-- Navigation Dynamic based on User Role -->
                @if(auth()->user()->role == 'supplier')
                    <!-- Supplier Navbar -->
                    <a href="{{ route('suppliers.index') }}">Gestion des Fournisseurs</a>
                    <a href="{{ route('suppliers.orders.index') }}">Mes Commandes</a>
                        <a href="{{ route('suppliers.create') }}" class="btn btn-add">Ajouter un Médicament</a>

                @elseif(auth()->user()->role == 'pharmacy')
                    <!-- Pharmacy Navbar -->
                    <a href="{{ route('pharmacie.index') }}">Liste des Médicaments</a>
                    <a href="{{ route('pharmacie.orders') }}">Mes Commandes</a>
                @endif

                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endguest
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container">
        @yield('content')
    </div>

</body>
</html>
