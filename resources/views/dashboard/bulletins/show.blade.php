@extends('dashboard.layouts.master')

@section('title', 'Note etudiants')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h1>Détails du bulletin</h1>
                <table class="table">
                    <tr>
                        <th>ID</th>
                        <td>{{ $bulletin->id }}</td>
                    </tr>
                    <tr>
                        <th>Nom</th>
                        <td>{{ $bulletin->nom }}</td>
                    </tr>
                    <tr>
                        <th>Formations ID</th>
                        <td>{{ $bulletin->formations_id }}</td>
                    </tr>
                    <tr>
                        <th>Plannifications ID</th>
                        <td>{{ $bulletin->plannifications_id }}</td>
                    </tr>
                    <tr>
                        <th>Critère de validation formations ID</th>
                        <td>{{ $bulletin->critere_de_validation_formations_id }}</td>
                    </tr>
                </table>
                <a href="{{ route('bulletins.edit', $bulletin->id) }}" class="btn btn-warning">Modifier</a>
                <form action="{{ route('bulletins.destroy', $bulletin->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce bulletin ?')">Supprimer</button>
                </form>
                <a href="{{ route('bulletins.index') }}" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
@endsection
