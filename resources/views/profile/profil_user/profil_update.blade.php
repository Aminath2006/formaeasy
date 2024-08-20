@extends('dashboard.layouts.master')

@section('title', 'Image profile')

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
                                <li class="breadcrumb-item active">Photo Update</li>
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
                                <form action="{{ route('profile.edit') }}" enctype="multipart/form-data" method="post">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-3">
                                        <label for="photo" class="form-label">Photo</label>
                                        <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                            id="photo" name="photo">
                                    </div>
                                    @error('photo')
                                        <div class="alert alert-danger my-2">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="mb-3">
                                        <a class="btn btn-primary" href="{{ route('profile.index') }}"> Retour</a>

                                        <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i>Mettre
                                            à jour</button>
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
