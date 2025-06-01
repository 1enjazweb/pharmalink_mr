@extends('layouts.app')

@section('content')
<div class="main-content">
    <div class="login-container">
        <img src="{{ asset('images/logo-login.png') }}" alt="PharmaLink Logo" style="max-width: 150px; margin-bottom: 20px;">
        <h2>Pharmalik</h2>

        @if (session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="input-group">
                <i class="fa fa-envelope icon"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
            </div>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="input-group">
                <i class="fa fa-lock icon"></i>
                <input id="password" type="password" name="password" placeholder="Password" required>
            </div>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <div style="text-align: left; margin-bottom: 15px;">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
            </div>

            <div class="actions">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot your password?</a>
                @endif

                <button type="submit">Log in</button>
            </div>
        </form>
    </div>
</div>
@endsection
