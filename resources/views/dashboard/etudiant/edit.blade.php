@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Modifier étudiant')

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
                    <h4 class="mb-sm-0 font-size-18">Modifier étudiant</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('etudiants.index') }}">Étudiants</a></li>
                            <li class="breadcrumb-item active">Modifier</li>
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
                        <h4 class="card-title">Modifier étudiant</h4>
                    </div>
                    <form id="etudiantForm" class="needs-validation" novalidate
                        action="{{ route('etudiants.update', $etudiant->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="container">
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom', $etudiant->nom) }}" name="nom" id="nom"
                                            placeholder="Nom de l'étudiant">
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="prenom" class="form-label">Prénom</label>
                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                            value="{{ old('prenom', $etudiant->prenom) }}" name="prenom" id="prenom"
                                            placeholder="Prénom de l'étudiant">
                                        @error('prenom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="sexe" class="form-label">Sexe</label>
                                        <select class="form-control @error('sexe') is-invalid @enderror" name="sexe" id="sexe">
                                            <option value="M" {{ old('sexe', $etudiant->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                                            <option value="F" {{ old('sexe', $etudiant->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                                        </select>
                                        @error('sexe')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $etudiant->email) }}" name="email" id="email"
                                            placeholder="Email de l'étudiant">
                                        @error('email')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="pays" class="form-label">Pays</label>
                                        <input type="text" class="form-control @error('pays') is-invalid @enderror"
                                            value="{{ old('pays', $etudiant->pays)}}" name="pays" id="pays"
                                            placeholder="Pays de l'étudiant">
                                        @error('pays')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone', $etudiant->phone) }}" name="phone" id="phone"
                                            placeholder="Numéro de téléphone de l'étudiant">
                                        @error('phone')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="niveau_etude" class="form-label">Niveau d'étude</label>
                                        <input class="form-control @error('niveau_etude') is-invalid @enderror"
                                            name="niveau_etude" id="niveau_etude" placeholder="Niveau d'étude de l'étudiant"
                                            value="{{ old('niveau_etude', $etudiant->niveau_etude) }}">
                                        @error('niveau_etude')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                        <i class="fa fa-save"></i> Enregistrer
                                    </button>
                                </div>
                            </div> <!-- end container -->
                        </div>
                    </form>
                </div>
                <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
