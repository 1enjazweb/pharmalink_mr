@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des médicaments</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

   <div class="card-container">
    @foreach($medicines as $medicine)
        <div class="medicine-card">
                <div class="card h-100">
                    @if($medicine->photo)
                        <img src="{{ asset('storage/' . $medicine->photo) }}"
                             class="card-img-top"
                             alt="{{ $medicine->nom }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $medicine->nom }}</h5>
                        <p class="card-text">{{ Str::limit($medicine->description, 100) }}</p>
                        <p><strong>Prix:</strong> {{ $medicine->prix }} دج</p>

                        @if(auth()->user()->role === 'pharmacy')
                            <a href="{{ route('pharmacie.create', $medicine) }}"
                               class="btn btn-primary mt-auto">
                                طلب الدواء
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pharmacie.css') }}">
@endsection
