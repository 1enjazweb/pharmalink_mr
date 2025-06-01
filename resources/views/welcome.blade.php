@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f8fb;
        margin: 0;
        padding: 0;
    }

    .navbar-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
        background-color: #ffffff;
        border-bottom: 1px solid #e0e0e0;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .navbar-custom .logo {
        font-size: 26px;
        font-weight: 600;
        color: #007bff;
    }

    .navbar-custom ul {
        list-style: none;
        display: flex;
        gap: 20px;
        margin: 0;
        padding: 0;
    }

    .navbar-custom ul li a {
        text-decoration: none;
        color: #007bff;
        font-weight: 500;
        transition: color 0.3s;
    }

    .navbar-custom ul li a:hover {
        color: #0056b3;
    }

    .hero {
        background: linear-gradient(to right, #007bff, #00c6ff);
        color: white;
        padding: 100px 20px;
        text-align: center;
        border-radius: 12px;
        margin: 40px auto;
        width: 90%;
        max-width: 1000px;
        box-shadow: 0 10px 30px rgba(0, 123, 255, 0.2);
    }

    .hero h1 {
        font-size: 50px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .hero p {
        font-size: 20px;
        margin-bottom: 30px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .cta-button {
        background-color: white;
        color: #007bff;
        padding: 14px 30px;
        border: none;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 500;
        text-decoration: none;
        margin: 10px;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }

    .cta-button:hover {
        background-color: #f1f1f1;
        color: #0056b3;
    }

    footer {
        margin-top: 60px;
        padding: 20px;
        text-align: center;
        color: #777;
        border-top: 1px solid #e0e0e0;
        background-color: #ffffff;
    }
</style>

<!-- Barre de navigation personnalisée -->
<div class="navbar-custom">
    <div class="logo">PharmaLink</div>
    <ul>
        @auth
            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
        @endauth
    </ul>
</div>

<!-- Section principale -->
<main>
    <section class="hero">
        <h1>Bienvenue sur PharmaLink</h1>
        <p>La plateforme qui connecte les pharmacies aux fournisseurs de médicaments en toute simplicité.</p>
        <a href="{{ route('admin.login') }}" class="cta-button">Espace Admin</a>
        <a href="{{ route('login') }}" class="cta-button">Commencer</a>
    </section>
</main>

<!-- Pied de page -->
<footer>
    <p>&copy; 2025 PharmaLink. Tous droits réservés.</p>
</footer>

@endsection
