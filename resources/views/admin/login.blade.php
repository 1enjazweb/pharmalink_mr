@extends('layouts.app')

@section('content')
<div class="main-content">
    <div class="login-container">
        <h2>Connexion Admin</h2>

        @if(session('error'))
            <div class="error" style="text-align:center; margin-bottom:15px;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="input-group">
                <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Mot de passe" required>
            </div>

            <div class="actions" style="margin-top: 20px;">
                <button type="submit">Se connecter</button>
            </div>
        </form>
    </div>
</div>
@endsection
