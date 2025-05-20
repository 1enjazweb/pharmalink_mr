@extends('layouts.app')

@section('content')
<div class="container">

<div class="form-wrapper">
    <h2 class="form-title">Modifier un Médicament</h2>
    <div class="form-container">
        <form action="{{ route('suppliers.update', $medicament->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- Pour indiquer que c'est une mise à jour -->

            <!-- Formulaire pré-rempli avec les données du médicament existant -->
            <input type="text" name="nom" class="form-control" placeholder="Nom du médicament" value="{{ old('nom', $medicament->nom) }}" required>
            <input type="text" name="description" class="form-control" placeholder="Description" value="{{ old('description', $medicament->description) }}" required>
            <input type="number" name="prix" class="form-control" placeholder="Prix (€)" value="{{ old('prix', $medicament->prix) }}" required>
            
            <!-- Si l'image est déjà présente, afficher l'ancienne image ou ne pas la changer -->
            <div>
                @if ($medicament->photo)
                    <img src="{{ Storage::url($medicament->photo) }}" alt="Image actuelle" class="img-thumbnail" style="max-width: 100px;">
                @endif
                <input type="file" name="photo" class="form-control">
            </div>
            
            <input type="text" name="categorie" class="form-control" placeholder="Catégorie" value="{{ old('categorie', $medicament->categorie) }}" required>
            <input type="text" name="manufacture" class="form-control" placeholder="Fabricant" value="{{ old('manufacture', $medicament->manufacture) }}" required>
            <input type="number" name="quantite" class="form-control" placeholder="Quantité disponible" value="{{ old('quantite', $medicament->quantite) }}" required>
            <input type="date" name="expiration_date" class="form-control" value="{{ old('expiration_date', $medicament->expiration_date) }}" required>

            <button type="submit" class="btn btn-add">Mettre à jour</button>
        </form>
    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endsection
