@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">📦 الطلبات الواردة إليك</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())
        <p class="text-muted">لا توجد طلبات حتى الآن.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>📍 Pharmacie</th>
                        <th>💊 Medicament</th>
                        <th>📦 quantite</th>
                        <th>💰 Prix total </th>
                        <th>💳  Mode de paiement</th>
                        <th>🧾  Confirme de paiement</th>
                        <th>📅 Date de commande </th>
                        <th>📌 Etat</th>
                        <th>⚙️ </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->pharmacy->name }}</td>
                            <td>{{ $order->medicine->nom }}</td>
                            <td>{{ $order->quantite }}</td>
                            <td>{{ number_format($order->total_price, 2) }} DA</td>
                            <td>{{ ucfirst($order->payment_method) }}</td>
                            <td>
                                @if($order->payment_proof)
                                    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="إثبات الدفع" style="max-width: 80px;">
                                    </a>
                                @else
                                    <span class="text-muted">لا يوجد</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge 
                                    @if($order->status=='pending') bg-warning
                                    @elseif($order->status=='accepted') bg-success
                                    @else bg-danger @endif">
                                    {{ __('messages.' . $order->status) }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('suppliers.orders.updateStatus', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                        <option value="pending"  {{ $order->status==='pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                        <option value="accepted" {{ $order->status==='accepted' ? 'selected' : '' }}>مقبول</option>
                                        <option value="rejected" {{ $order->status==='rejected' ? 'selected' : '' }}>مرفوض</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endsection
