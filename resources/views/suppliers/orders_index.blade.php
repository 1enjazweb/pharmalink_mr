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
        <!-- Conteneur avec scroll horizontal -->
        <div class="orders-container d-flex overflow-auto gap-3">
            @foreach($orders as $order)
                <div class="card shadow-sm" style="width: 320px; flex-shrink: 0;">
                    <div class="card-body">
                        <p><strong>📍 صيدلية:</strong> {{ $order->pharmacy->name }}</p>
                        <p><strong>💊 الدواء:</strong> {{ $order->medicine->nom }}</p>
                        <p><strong>📦 الكمية:</strong> {{ $order->quantite }}</p>
                        <p><strong>💰 السعر الإجمالي:</strong> {{ number_format($order->total_price, 2) }} DA</p>
                        <p><strong>💳 طريقة الدفع:</strong> {{ ucfirst($order->payment_method) }}</p>

                        <p><strong>🧾 إثبات الدفع:</strong><br>
                            @if($order->payment_proof)
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                                         alt="إثبات الدفع" 
                                         class="img-fluid rounded" style="max-width: 100px;">
                                </a>
                            @else
                                <span class="text-muted">لا يوجد</span>
                            @endif
                        </p>

                        <p><strong>📅 تاريخ الطلب:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>

                        <p><strong>📌 الحالة:</strong>
                            <span class="badge 
                                @if($order->status=='pending') bg-warning
                                @elseif($order->status=='accepted') bg-success
                                @else bg-danger @endif">
                                {{ __('messages.' . $order->status) }}
                            </span>
                        </p>

                        <form action="{{ route('suppliers.orders.updateStatus', $order) }}" method="POST" class="mt-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="form-select">
                                <option value="pending"  {{ $order->status==='pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                <option value="accepted" {{ $order->status==='accepted' ? 'selected' : '' }}>مقبول</option>
                                <option value="rejected" {{ $order->status==='rejected' ? 'selected' : '' }}>مرفوض</option>
                            </select>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endsection
