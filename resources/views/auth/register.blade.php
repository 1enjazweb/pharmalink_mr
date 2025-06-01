@extends('layouts.app')

@section('content')
<div class="main-content">
    <div class="login-container">
         <img src="{{ asset('images/logo-login.png') }}" alt="PharmaLink Logo" style="max-width: 150px; margin-bottom: 20px;">
        <h2>Pharmalik</h2>


        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="input-group">
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Name" required autofocus>
            </div>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <!-- Email -->
            <div class="input-group">
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
            </div>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <!-- Role -->
            <div class="input-group">
                <select id="role" name="role" required>
                    <option value="" disabled selected>Select Role</option>
                    <option value="supplier" {{ old('role') == 'supplier' ? 'selected' : '' }}>Supplier</option>
                    <option value="pharmacy" {{ old('role') == 'pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                </select>
            </div>
            @error('role')
                <div class="error">{{ $message }}</div>
            @enderror

            <!-- Phone -->
            <div class="input-group">
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone" required>
            </div>
            @error('phone')
                <div class="error">{{ $message }}</div>
            @enderror

            <!-- Password -->
            <div class="input-group">
                <input id="password" type="password" name="password" placeholder="Password" required>
            </div>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <!-- Confirm Password -->
            <div class="input-group">
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm Password" required>
            </div>
            @error('password_confirmation')
                <div class="error">{{ $message }}</div>
            @enderror

            <!-- Bank Account Info (only for suppliers) -->
            <div id="bank-info" style="display: none;">
                <div class="input-group">
                    <input id="banquely_account" type="text" name="banquely_account" value="{{ old('banquely_account') }}" placeholder="Banquely Account">
                </div>
                @error('banquely_account')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="input-group">
                    <input id="masrafi_account" type="text" name="masrafi_account" value="{{ old('masrafi_account') }}" placeholder="Masrafi Account">
                </div>
                @error('masrafi_account')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="input-group">
                    <input id="sedade_account" type="text" name="sedade_account" value="{{ old('sedade_account') }}" placeholder="Sedade Account">
                </div>
                @error('sedade_account')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions" style="margin-top: 20px;">
                <button type="submit">Register</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Show/hide bank info based on role
    const roleSelect = document.getElementById('role');
    const bankInfo = document.getElementById('bank-info');

    function toggleBankInfo() {
        if (roleSelect.value === 'supplier') {
            bankInfo.style.display = 'block';
        } else {
            bankInfo.style.display = 'none';
        }
    }

    roleSelect.addEventListener('change', toggleBankInfo);
    window.addEventListener('DOMContentLoaded', toggleBankInfo);
</script>
@endsection
