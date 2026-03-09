@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter un Produit</h1>
    <form action="{{ route('produits.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="prix">Prix</label>
            <input type="number" class="form-control" id="prix" name="prix" required>
        </div>
        <button type="submit" class="btn btn-success">Créer le Produit</button>
        <a href="{{ route('produits.index') }}" class="btn btn-secondary">Retour à la Liste</a>
    </form>
</div>
@endsection