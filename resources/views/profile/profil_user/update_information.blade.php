@extends('dashboard.layouts.master')

@section('title', 'Mise a jour Informations Personelles')

@section('content')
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
                        <h4 class="mb-sm-0 font-size-18">Profile</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('profile.index') }}">Profile</a></li>
                                <li class="breadcrumb-item active">Informations Personelles update</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                @include('profile.partials.partials_profil')
                <!-- end col -->
                <div class="col-md-6">
                    <div class="container profile-container">
                        <div class="card profile-card">
                            <div class="card-header">
                                <h5>Actions</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('information.update') }}" method="post">
                                    @csrf
                                    @method('put')
                                    <div class="mb-3">
                                        <label class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            id="nom" name="nom" placeholder="Entrer nom"
                                            value="{{ old('nom', $infoUser->nom) }}">
                                        @error('nom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Prénom</label>
                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                            id="prenom" name="prenom" placeholder="Entrer Prénom"
                                            value="{{ old('prenom', $infoUser->prenom) }}">
                                        @error('prenom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <a class="btn btn-primary" href="{{ route('profile.index') }}"> Retour</a>

                                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                                            <i class="fa fa-save me-2"></i>Mettre à jour
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endSection
