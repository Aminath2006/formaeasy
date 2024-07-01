@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails de la ressource')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Détails de la ressource</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('ressources.index') }}">Ressources</a></li>
                            <li class="breadcrumb-item active">Détails</li>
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
                        <h4 class="card-title">Informations sur la ressource</h4>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Nom:</strong>
                                    <p>{{ $ressource->nom }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Type:</strong>
                                    <p>{{ ucfirst($ressource->type) }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <strong>Description:</strong>
                                    <p>{{ $ressource->description }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Prix:</strong>
                                    <p>{{ $ressource->prix }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Formation:</strong>
                                    <p>{{ $ressource->formation->nom }}</p>
                                </div>
                            </div>
                            <a href="{{ route('ressources.index') }}" class="btn btn-primary">Retour</a>
                        </div> <!-- end container -->
                    </div> <!-- end card-body -->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
