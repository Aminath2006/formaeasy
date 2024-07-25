@extends('dashboard.layouts.master')

@section('title', 'Image profile')

@section('content')
    <div class="page-content">

        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Profile</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('profile.index') }}">Profile</a></li>
                                <li class="breadcrumb-item active">Photo Update</li>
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
                                        alt="Profil de {{ $infopersonnel->nom }}" class="img-fluid rounded-circle d-block">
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
                                <form action="{{ route('profile.update') }}" method="post">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-3">
                                        <label for="photo" class="form-label">Photo</label>
                                        <input type="file" class="form-control" id="photo" name="photo">
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i>Mettre à jour</button>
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

