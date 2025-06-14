<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PharmaLink</title>
    @yield('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }

        .header {
            background-color: #16a34a;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
        }

        .logo img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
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
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .nav-links a:hover {
            background-color: #3b82f6;
            transform: scale(1.05);
        }

        .nav-links a:active {
            background-color: #2563eb;
        }

        .admin-link {
            background-color: #1e3a8a;
            color: white;
            font-weight: bold;
            padding: 10px 16px;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .admin-link:hover {
            background-color: #374151;
        }

        .container {
            padding: 30px;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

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

            @if(auth()->user()->role == 'supplier')
                <a href="{{ route('suppliers.index') }}">Mes Médicaments</a>
                <a href="{{ route('suppliers.orders.index') }}">Mes Commandes</a>
                <a href="{{ route('suppliers.create') }}">Ajouter Médicament</a>

            @elseif(auth()->user()->role == 'pharmacy')
                <a href="{{ route('pharmacie.index') }}">Liste Médicaments</a>
                <a href="{{ route('pharmacie.orders') }}">Mes Commandes</a>

            @elseif(auth()->username == 'admin')
                <a href="{{ route('admin.dashboard') }}" class="admin-link">Dashboard</a>
                <a href="{{ route('admin.suppliers') }}" class="admin-link">Fournisseurs</a>
                <a href="{{ route('admin.pharmacies') }}" class="admin-link">Pharmacies</a>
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

<div class="container">
    @yield('content')
</div>

</body>
</html>
