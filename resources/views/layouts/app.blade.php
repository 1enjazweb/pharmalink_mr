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
            background-color: #16a34a; /* أخضر طبي */
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
        }

        .logo img {
            height: 40px;
            margin-right: 10px;
        }

        .logo span {
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: white;
            font-weight: 500;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 30px;
        }

    </style>        <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

    <!-- Header -->
    <header class="header">
        <a href="{{ url('/') }}" class="logo">
            <img src="images/logo.jfif" alt="PharmaLink Logo">
            <span>PharmaLink</span>
        </a>

        <nav class="nav-links">
            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @else
                <span>Hi, {{ Auth::user()->name }}</span>
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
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
