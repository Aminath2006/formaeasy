@extends('dashboard.layouts.master')

@section('title', 'Mise a jour Informations Personelles')
@section('style')
    <style>
        .profile-img {
            width: 250px;
            height: 280px;
            border: 5px solid #9d9d9d;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
@endsection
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
                <div class="col-md-6">
                    <div class="container profile-container">
                        <div class="card profile-card">
                            <div class="card-header">
                                <h5>Informations Personelles</h5>
                            </div>
                            <div class="row g-0">
                                <div class="col-md-6 my-3 d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('storage/enseignants/' . $infopersonnel->photo) }}"
                                        alt="Profil de {{ $infopersonnel->nom }}"
                                        class="img-fluid profile-img rounded-circle d-block">
                                </div>
                                <div class="col-md-auto mx-2">
                                    <div class="card-body">
                                        <h5 class="card-title my-5">{{ $infopersonnel->nom }} {{ $infopersonnel->prenom }}
                                        </h5>

                                        <div class="my-5">
                                            <strong>Email:</strong> {{ $infopersonnel->user->email }}
                                        </div>

                                        <div class="my-5">
                                            <strong>Telephone:</strong> {{ $infopersonnel->phone }}
                                        </div>

                                        <div class="my-5">
                                            <strong>Adresse:</strong> {{ $infopersonnel->adresse }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end card -->
                </div>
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
                                            value="{{ old('nom', $infopersonnel->nom) }}">
                                        @error('nom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Prénom</label>
                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                            id="prenom" name="prenom" placeholder="Entrer Prénom"
                                            value="{{ old('prenom', $infopersonnel->prenom) }}">
                                        @error('prenom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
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
