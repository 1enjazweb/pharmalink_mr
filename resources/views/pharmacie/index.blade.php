@extends('layouts.app')

@section('content')
<div class="container">
    <h1> liste des medicaments    </h1>
    <div class="supplier-list">
    @foreach($pharmacie as $pharmacies)
        <div class="supplier-card">
            <h3>{{ $pharmacies->nom }}</h3>
            <p>Prix: {{$pharmacies->prix }}</p>
            <p>Description: {{ $pharmacies->description }}</p>
            <img src="{{ asset('storage/' .$pharmacies->photo) }}" alt="{{ $pharmacies->nom }}" class="img-thumbnail" style="max-width: 200px;">
          
        </div>
        
        @endforeach
    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endsection

