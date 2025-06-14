@extends('layouts.app')

@section('content')
<div class="container">

<div class="form-wrapper">
    <h2 class="form-title">Ajouter un Médicament</h2>
    <div class="form-container">
        <form action="{{ route('suppliers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
           <div class="input-wrapper">
    <input type="text" name="nom" class="form-control" placeholder="Nom du médicament" required>
    <div id="suggestions" style="display:none;"></div>
</div>
            <input type="text" name="description" class="form-control" placeholder="Description" required>
            <input type="number" name="prix" class="form-control" placeholder="Prix (MRU)" required>
<input type="file" name="photo" class="form-control" id="photoInput" >
<img id="previewImage" src="" alt="Preview" style="max-width:150px; margin-top:10px; display:none;">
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('input[name="nom"]').on('input', function () {
        let query = $(this).val();

        if (query.length > 1) {
            $.ajax({
url: '{{ route("suppliers.medicines.search") }}',
                data: { query: query },
                success: function (data) {
                    let suggestions = data.map(item => `<div class="suggestion-item" data-id="${item.id}" data-name="${item.name}" data-category="${item.category}" data-manufacturer="${item.manufacturer}">${item.name}</div>`);

                    $('#suggestions').html(suggestions.join('')).show();
                }
            });
        }
    });$(document).on('click', '.suggestion-item', function () {
    let name = $(this).data('name');
    let category = $(this).data('category');
    let manufacturer = $(this).data('manufacturer');
        let description = $(this).data('description');

    let photo = $(this).data('photo');  // يجب أن يحتوي رابط الصورة

    $('input[name="nom"]').val(name);
    $('input[name="categorie"]').val(category);
        $('input[name="description"]').val(description);

    $('input[name="manufacture"]').val(manufacturer);

    if(photo){
        $('#previewImage').attr('src', photo).show();
    } else {
        $('#previewImage').hide();
    }

    $('#suggestions').hide();
});
 });</script>