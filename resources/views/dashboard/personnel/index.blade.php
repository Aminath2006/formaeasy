@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'personnels')

    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div
                    class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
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
                        <h4 class="mb-sm-0 font-size-18">Personnels</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Personnels</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un personnel</h4>
                        </div>
                        <form id="enseignantvalidatedData['Form" class="needs-validation" novalidate
                              action="{{ route('personnels.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom</label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                   value="{{ old('nom') }}" name="nom" id="nom"
                                                   placeholder="Nom de l'personnel">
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
                                            <input type="text"
                                                   class="form-control @error('prenom') is-invalid @enderror"
                                                   value="{{ old('prenom') }}" name="prenom" id="prenom"
                                                   placeholder="Prénom de l'personnel">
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
                                            <select class="form-control @error('sexe') is-invalid @enderror" name="sexe"
                                                    id="sexe">
                                                <option value="" disabled selected>Choisir le sexe</option>
                                                <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin
                                                </option>
                                                <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin
                                                </option>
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
                                            <label for="phone" class="form-label">Téléphone</label>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                                   value="{{ old('phone') }}" name="phone" id="phone"
                                                   placeholder="Numéro de téléphone de l'personnel">
                                            @error('phone')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="adresse" class="form-label">Adresse</label>
                                            <input class="form-control @error('adresse') is-invalid @enderror"
                                                   name="adresse" id="adresse" placeholder="Adresse de l'personnel"
                                                   value="{{ old('adresse') }}">
                                            @error('adresse')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="image" class="form-label">Photo d'identité</label>
                                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                                   name="photo">
                                            @error('image')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                            <i class="fa fa-plus-circle"></i> Ajouter
                                        </button>
                                    </div>
                                </div> <!-- end container -->
                            </div>
                        </form>


                    </div>

                </div>

formations
                <!-- end col -->

                <!-- end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

@endsection
