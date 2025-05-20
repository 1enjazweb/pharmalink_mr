php
@extends('layouts.app')

@section('content')
    <div class="register-container">
        <h2>Register</h2>

        <!-- تسجيل مستخدم جديد -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div style="margin-top: 15px;">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
<div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Role -->
            <div style="margin-top: 15px;">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="supplier" {{ old('role') == 'supplier' ? 'selected' : '' }}>Supplier</option>
                    <option value="pharmacy" {{ old('role') == 'pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                </select>
                @error('role')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!– Phone –>
            <div style="margin-top: 15px;">
                <label for="phone">Phone</label>
                <input id="phone" type="text" name="phone" value=" old('phone') " required>
                @error('phone')
                    <div class="error">message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div style="margin-top: 15px;">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                @error('password')
[17/05 11:08] ChatGPT: <div class="error">{{ $message }} </div>
                @enderror
            </div>

            <!– Confirm Password –>
            <div style="margin-top: 15px;">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
                @error('password_confirmation')
                    <div class="error">{{ $message }}}</div>
                @enderror
            </div>

            <!-- Bank Account Information (only for suppliers) -->
            <div id="bank-info" style="margin-top: 15px; display: none;">
                <label for="banquely_account">Banquely Account</label>
                <input id="banquely_account" type="text" name="banquely_account" value="{{ old('banquely_account') }}">
                @error('banquely_account')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label for="masrafi_account" style="margin-top: 15px;">Masrafi Account</label>
                <input id="masrafi_account" type="text" name="masrafi_account" value=" old('masrafi_account') ">
                @error('masrafi_account')
                    <div class="error">{{ $message }}</div>
[17/05 11:08] ChatGPT: @enderror

                <label for="sedade_account" style="margin-top: 15px;">Sedade Account</label>
                <input id="sedade_account" type="text" name="sedade_account" value="{{ old('sedade_account') }}">
                @error('sedade_account')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 20px;">
                <button type="submit">Register</button>
            </div>
        </form>
    </div>

    <script>
        // Use JavaScript to show or hide bank information fields based on the selected role
        document.getElementById('role').addEventListener('change', function() {
            if (this.value === 'supplier') {
                document.getElementById('bank-info').style.display = 'block';
            } else {
                document.getElementById('bank-info').style.display = 'none';
            }
        });

        // Initialize the role to show/hide bank information when page loads
        if (document.getElementById('role').value === 'supplier') {
            document.getElementById('bank-info').style.display = 'block';
        }
    </script>
@endsection
