@extends('layouts.app')

@section('content')

    <style>
        .hero {
            background: linear-gradient(to right, #007bff, #00c6ff);
            color: white;
            padding: 80px 20px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .cta-button {
            background-color: white;
            color: #007bff;
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .cta-button:hover {
            background-color: #f0f0f0;
        }

        .navbar-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #ddd;
        }

        .navbar-custom .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }

        .navbar-custom ul {
            list-style: none;
            display: flex;
            gap: 15px;
            margin: 0;
        }

        .navbar-custom ul li a {
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }

        footer {
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            color: #777;
            border-top: 1px solid #ddd;
        }
    </style>

    <!-- Barre de navigation personnalisée -->
    <div class="navbar-custom">
        <div class="logo">PharmaLink</div>
        <ul>
            @auth
                <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
</li>  
            @endauth
        </ul>
    </div>

    <!-- Section principale -->
    <main>
        <section class="hero">
            <h1>Bienvenue sur PharmaLink</h1>
            <p>La plateforme qui connecte les pharmacies aux fournisseurs de médicaments en toute simplicité.</p>
                                     <a href="{{ route('admin.login') }}" class="cta-button">Admin</a>

            <a href="{{ route('login') }}" class="cta-button">Commencer</a>
        </section>
    </main>

    <!-- Pied de page -->
    <footer>
        <p>&copy; 2025 PharmaLink. Tous droits réservés.</p>
    </footer>
@endsection
