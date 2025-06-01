@extends('layouts.app')

@section('title', 'Détails de la pharmacie')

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

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table thead tr {
        background-color: #1abc9c;
        color: white;
    }

    table th, table td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: center;
        vertical-align: middle;
    }

    table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9em;
    }

    .bg-warning { background-color: #f39c12; color: white; }
    .bg-success { background-color: #27ae60; color: white; }
    .bg-danger  { background-color: #c0392b; color: white; }
    .bg-secondary { background-color: #7f8c8d; color: white; }

    h3 {
        margin-bottom: 20px;
        color: #2c3e50;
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
                <a href="{{ route('admin.suppliers') }}">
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
            <h3>Pharmacie : {{ $pharmacy->name }}</h3>

            <h2 class="mb-4">🧾 طلباتي</h2>

            @if ($orders->isEmpty())
                <p>لا توجد طلبات حالياً.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Nom de Medicament</th>
                            <th>Quantité</th>
                            <th>Prix total</th>
                            <th>Fournisseur</th>
                            <th>Mode de paiement</th>
                            <th>Confirme de paiement</th>
                            <th>Etat</th>
                            <th>Date de commande</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->medicine->nom ?? 'غير متوفر' }}</td>
                                <td>{{ $order->quantite }}</td>
                                <td>{{ $order->total_price !== null
                                  ? number_format($order->total_price, 2) . ' ouguiya'
                                  : '-' }}</td>
                                <td>{{ $order->supplier->name ?? 'غير معروف' }}</td>
                                <td>{{ ucfirst($order->payment_method) }}</td>
                                <td>
                                    @if ($order->payment_proof)
                                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $order->payment_proof) }}"
                                                 alt="إثبات الدفع"
                                                 style="width: 100px; height: auto; border-radius: 5px;">
                                        </a>
                                    @else
                                        لا يوجد
                                    @endif
                                </td>
                                <td>
                                    @switch($order->status)
                                        @case('pending') <span class="badge bg-warning">En attend</span> @break
                                        @case('accepted') <span class="badge bg-success">Accepter</span> @break
                                        @case('rejected') <span class="badge bg-danger">Rejeter</span> @break
                                        @default <span class="badge bg-secondary">{{ $order->status }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
