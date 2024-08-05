@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Modifier la ressource')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Modifier la ressource</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('ressources.index') }}">Ressources</a></li>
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
                        <h4 class="card-title">Modifier les informations de la ressource</h4>
                    </div>
                    <form id="ressourceForm" class="needs-validation" novalidate action="{{ route('ressources.update', $ressource->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="container">
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom', $ressource->nom) }}" name="nom" id="nom"
                                            placeholder="Nom de la ressource">

                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('Description') is-invalid @enderror" name="description" id="description"
                                            placeholder="Description de la ressource">{{ old('Description', $ressource->Description) }}</textarea>

                                        @error('Description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="prix" class="form-label">Prix</label>
                                        <input type="text" class="form-control @error('prix') is-invalid @enderror"
                                            value="{{ old('prix', $ressource->prix) }}" name="prix" id="prix"
                                            placeholder="Prix de la ressource">

                                        @error('prix')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="type" class="form-label">Type</label>
                                        <select class="form-control @error('type') is-invalid @enderror" name="type" id="type">
                                            <option value="">Choisir un type</option>
                                            <option value="financier" {{ old('type', $ressource->type) == 'financier' ? 'selected' : '' }}>Financier</option>
                                            <option value="materiel" {{ old('type', $ressource->type) == 'materiel' ? 'selected' : '' }}>Matériel</option>
                                        </select>

                                        @error('type')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="formation_id" class="form-label">Formation</label>
                                        <select class="form-control @error('formation_id') is-invalid @enderror" name="formation_id" id="formation_id">
                                            <option value="">Choisir une formation</option>
                                            @foreach($formations as $formation)
                                                <option value="{{ $formation->id }}" {{ old('formation_id', $ressource->formation_id) == $formation->id ? 'selected' : '' }}>{{ $formation->nom }}</option>
                                            @endforeach
                                        </select>

                                        @error('formation_id')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex ">
                                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                        <i class="fa fa-save"></i> Sauvegarder
                                    </button>
                                </div>
                            </div> <!-- end container -->
                        </div>
                    </form> <!-- end form -->

                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
