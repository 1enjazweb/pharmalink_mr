@extends('layouts.app')

@section('title', 'Liste des Fournisseurs')

@section('content')
<!-- Font Awesome pour les icônes -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>

<style>
    .sidebar {
        width: 220px;
        height: 100vh;
        background-color: #2c3e50;
        padding-top: 20px;
        position: fixed;
        top: 0; left: 0;
        display: flex;
        flex-direction: column;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .sidebar ul li {
        margin: 15px 0;
    }

    .sidebar ul li a {
        color: #ecf0f1;
        text-decoration: none;
        display: flex;
        align-items: center;
        padding: 12px 20px;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .sidebar ul li a i {
        margin-right: 15px;
        font-size: 18px;
    }

    .sidebar ul li a:hover {
        background-color: #34495e;
        border-left: 4px solid #1abc9c;
    }

    .sidebar ul li a.logout {
        margin-top: auto;
        color: #e74c3c;
        font-weight: bold;
    }

    .sidebar ul li a.logout:hover {
        background-color: #c0392b;
        border-left: 4px solid #e74c3c;
    }

    .main-content {
        margin-left: 220px;
        padding: 20px;
        flex: 1;
        overflow-x: auto;
    }

    .list-group-item a {
        text-decoration: none;
        color: #2c3e50;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .list-group-item a:hover {
        color: #1abc9c;
    }

</style>

<div style="display: flex;">
    <div class="sidebar">
        <ul>
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.suppliers') }}" class="active">
                    <i class="fas fa-truck"></i>
                    <span>Fournisseurs</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pharmacies') }}">
                    <i class="fas fa-clinic-medical"></i>
                    <span>Pharmacies</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.subscriptions') }}">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Abonnements</span>
                </a>
            </li>
            <li style="margin-top:auto;">
                <a href="{{ route('admin.logout') }}" class="logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Se déconnecter</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="container">
            <h2>Liste des fournisseurs</h2>
            <ul class="list-group mt-3">
                @foreach($suppliers as $supplier)
                    <li class="list-group-item">
                        <a href="{{ route('admin.suppliers.view', $supplier->id) }}">
                            {{ $supplier->name }} - {{ $supplier->email }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
