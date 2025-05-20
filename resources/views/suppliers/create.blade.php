@extends('layouts.app')

@section('content')
<div class="container">

<div class="form-wrapper">
    <h2 class="form-title">Ajouter un Médicament</h2>
    <div class="form-container">
        <form action="{{ route('suppliers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="nom" class="form-control" placeholder="Nom du médicament" required>
            <input type="text" name="description" class="form-control" placeholder="Description" required>
            <input type="number" name="prix" class="form-control" placeholder="Prix (€)" required>
            <input type="file" name="photo" class="form-control" required>
            <input type="text" name="categorie" class="form-control" placeholder="Catégorie" required>
            <input type="text" name="manufacture" class="form-control" placeholder="Fabricant" required>
            <input type="number" name="quantite" class="form-control" placeholder="Quantité disponible" required>
            <input type="date" name="expiration_date" class="form-control" required>

            <button type="submit" class="btn btn-add">Ajouter</button>
        </form>
    </div>
</div>
@endsection


@section('styles')
<link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endsection
