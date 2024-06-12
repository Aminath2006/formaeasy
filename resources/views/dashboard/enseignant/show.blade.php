@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails de l\'Enseignant')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Détails de l'Enseignant</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Détails de l'Enseignant</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informations sur l'Enseignant</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Nom</th>
                                <td>{{ $enseignant->nom }}</td>
                            </tr>
                            <tr>
                                <th>Prénom</th>
                                <td>{{ $enseignant->prenom }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $enseignant->email }}</td>
                            </tr>
                            <tr>
                                <th>Téléphone</th>
                                <td>{{ $enseignant->phone }}</td>
                            </tr>
                            <tr>
                                <th>Matière</th>
                                <td>{{ $enseignant->matiere }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $enseignant->description }}</td>
                            </tr>
                        </table>
                        <a href="{{ route('enseignants.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
                        <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="btn btn-primary mt-3">Éditer</a>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- container-fluid -->
</div> <!-- page-content -->

@endsection
