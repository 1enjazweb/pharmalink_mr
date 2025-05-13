<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaLink - Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <header>
        <div class="navbar">
            <div class="logo">PharmaLink</div>
            <nav>
                <ul>
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Contenu principal -->
    <main>
        <section class="hero">
            <h1>Bienvenue sur PharmaLink</h1>
            <p>La plateforme qui connecte patients et pharmacies.</p>
            <a href="#" class="cta-button">Découvrir</a>
        </section>
    </main>

    <!-- Pied de page -->
    <footer>
        <p>&copy; 2025 PharmaLink. Tous droits réservés.</p>
    </footer>

</body>
</html>
