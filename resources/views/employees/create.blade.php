@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Ajouter un Employé</h2>
                <a class="btn btn-primary" href="{{ route('employees.index') }}">Retour</a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" placeholder="Nom">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control" placeholder="Prénom">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" class="form-control" placeholder="Téléphone">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Poste</label>
                    <input type="text" name="poste" class="form-control" placeholder="Poste">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Département</label>
                    <input type="text" name="departement" class="form-control" placeholder="Département">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Date d'embauche</label>
                    <input type="date" name="date_embauche" class="form-control">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Salaire</label>
                    <input type="number" name="salaire" class="form-control" placeholder="Salaire">
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </form>
@endsection 