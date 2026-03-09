@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le Produit</h1>
    <form action="{{ route('produits.update', $produit) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ $produit->nom }}" required>
        </div>
        <div class="form-group">
            <label for="prix">Prix</label>
            <input type="number" class="form-control" id="prix" name="prix" value="{{ $produit->prix }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à Jour le Produit</button>
        <a href="{{ route('produits.index') }}" class="btn btn-secondary">Retour à la Liste</a>
    </form>
</div>
@endsection