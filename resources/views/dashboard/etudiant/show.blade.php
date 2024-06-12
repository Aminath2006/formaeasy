@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails de l\'étudiant')

<div class="page-content">
    <div class="container-fluid">

        @if (session('success') || session('error'))
            <div class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
                role="alert">
                <i class="mdi mdi-check-all me-2"></i>
                {{ session('success') ?? session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Détails de l'étudiant</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('etudiants.index') }}">Étudiants</a></li>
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
                        <h4 class="card-title">{{ $etudiant->nom }} {{ $etudiant->prenom }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <div class="row mb-2">
                                <div class="col-md-4"><strong>Nom:</strong></div>
                                <div class="col-md-8">{{ $etudiant->nom }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4"><strong>Prénom:</strong></div>
                                <div class="col-md-8">{{ $etudiant->prenom }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4"><strong>Sexe:</strong></div>
                                <div class="col-md-8">{{ $etudiant->sexe == 'M' ? 'Masculin' : 'Féminin' }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4"><strong>Email:</strong></div>
                                <div class="col-md-8">{{ $etudiant->email }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4"><strong>Téléphone:</strong></div>
                                <div class="col-md-8">{{ $etudiant->phone }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4"><strong>Niveau d'étude:</strong></div>
                                <div class="col-md-8">{{ $etudiant->niveau_etude }}</div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
                                </div>
                            </div>
                        </div> <!-- end container -->
                    </div>
                </div>
                <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
