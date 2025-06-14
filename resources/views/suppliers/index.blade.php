@extends('layouts.app')

@section('content')
@if(session('info'))
 <div class="alert alert-info">
{{ session('info') }}
</div>
@endif
@php
    $pdfPath = public_path('documents/subscription_' . auth()->id() . '.pdf');
@endphp

@if(Auth::check() && file_exists($pdfPath))
    <a href="{{ asset('documents/subscription_' . auth()->id() . '.pdf') }}" target="_blank" class="btn btn-primary">
        📄 عرض وثيقة الاشتراك
    </a>
@else
    <p class="text-danger">لا توجد وثيقة اشتراك متاحة بعد.</p>
@endif



<div class="container">
    <h1 class="page-title">Liste des Médicaments</h1>
<!-- Voir les commandes reçues -->

    <!-- Add new supplier button -->

    <!-- Supplier List Grid -->
    <div class="supplier-list">
        @foreach($suppliers as $supplies)
        <div class="supplier-card">
            <!-- Supplier Name -->
            <h3>{{ $supplies->nom }}</h3>

            <!-- Supplier Price -->
            <p><span>Prix:</span> {{ $supplies->prix }} MRU</p>

            <!-- Supplier Description -->
            <p><span>Description:</span> {{ $supplies->description }}</p>

            <!-- Supplier Image -->
            @if($supplies->photo)
                <img src="{{ asset('storage/' . $supplies->photo) }}" alt="{{ $supplies->nom }}" class="supplier-img">
            @else
                <img src="{{ asset('images/default.jpg') }}" alt="Default Image" class="supplier-img">
            @endif

            <!-- Edit Button -->
            <a href="{{ route('suppliers.edit', $supplies->id) }}" class="btn-edit">Modifier</a>

            <!-- Delete Form -->
            <form action="{{ route('suppliers.destroy', $supplies->id) }}" method="POST" style="display: inline-block;">
                @csrf
                @method('DELETE')
                <button class="btn-delete" type="submit">Supprimer</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endsection
