@extends('layouts.app') 
@section('content')
<div class="container">

    <h2 class="mb-4">🧾 طلباتي</h2>

    @if ($orders->isEmpty())
        <p>لا توجد طلبات حالياً.</p>
    @else
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th> Nom de Medicament</th>
                    <th>quantite</th>
                    <th> Prix total</th>
                    <th>Fournisseur</th>
                    <th> Mode de paiement</th>
                    <th> confirme de paiement</th>
                    <th>Etat</th>
                    <th> Date de commande</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->medicine->nom ?? 'غير متوفر' }}</td>
                        <td>{{ $order->quantite }}</td>
                        <td>{{ $order->total_price !== null
      ? number_format($order->total_price, 2) . ' ouguiya'
      : '-' }} </td>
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
                                @case('pending') <span class="badge bg-warning">En attend </span> @break
                                @case('accepted') <span class="badge bg-success">accepter</span> @break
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
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pharmacie.css') }}">
@endsection
