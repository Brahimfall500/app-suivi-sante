@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Liste des Employés</h2>
                <a class="btn btn-success" href="{{ route('employees.create') }}">Ajouter un employé</a>
            </div>

            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    {{ $message }}
                </div>
            @endif

            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Poste</th>
                    <th>Département</th>
                    <th>Actions</th>
                </tr>
                @foreach ($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td>{{ $employee->nom }}</td>
                    <td>{{ $employee->prenom }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->telephone }}</td>
                    <td>{{ $employee->poste }}</td>
                    <td>{{ $employee->departement }}</td>
                    <td>
                        <form action="{{ route('employees.destroy',$employee->id) }}" method="POST">
                            <a class="btn btn-primary btn-sm" href="{{ route('employees.edit',$employee->id) }}">Modifier</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
            {!! $employees->links() !!}
        </div>
    </div>
@endsection 