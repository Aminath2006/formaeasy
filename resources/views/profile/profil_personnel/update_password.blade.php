@extends('dashboard.layouts.master')

@section('title', 'password update')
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
                                <li class="breadcrumb-item active">Password Update</li>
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
                                <form action="{{ route('password.update') }}" method="post">
                                    @csrf
                                    @method('put')
                                    <div class="alert alert-success">
                                        <b>Critères du nouveau mot de passe :</b> 8 caractères minimum avec au moins une lettre majuscule, une
                                        lettre minuscule, un chiffre et un caractère spécial.
                                    </div>
                                    <div class="mb-4">
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" id="update_password_current_password"
                                                class="form-control @error('update_password_current_password') is-invalid @enderror"
                                                name="update_password_current_password" placeholder="Entrer mot de passe actuel"
                                                value="{{ old('update_password_current_password') }}" aria-label="Password"
                                                aria-describedby="current-password-addon">
                                            <button class="btn btn-light shadow-none ms-0" type="button"
                                                id="current-password-addon">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>

                                        </div>
                                        @error('update_password_current_password')
                                            <div class="alert alert-danger my-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" id="update_password_password"
                                                class="form-control @error('update_password_password') is-invalid @enderror"
                                                name="update_password_password" placeholder="Entrer nouveau mot de passe"
                                                value="{{ old('update_password_password') }}" aria-label="Password"
                                                aria-describedby="password-addon">
                                            <button class="btn btn-light shadow-none ms-0" type="button"
                                                id="password-addon">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>

                                        </div> @error('update_password_password')
                                            <div class="alert alert-danger my-2 ">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" id="update_password_password_confirmation"
                                                class="form-control @error('update_password_password_confirmation') is-invalid @enderror"
                                                name="update_password_password_confirmation" placeholder="Confirmer mot de passe"
                                                value="{{ old('update_password_password_confirmation') }}"
                                                aria-label="Password" aria-describedby="password-confirm-addon">
                                            <button class="btn btn-light shadow-none ms-0" type="button"
                                                id="password-confirm-addon">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>

                                        </div>
                                        @error('update_password_password_confirmation')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-1">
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

@section('scripts')

    <script>
        $(document).ready(function() {
            // Toggle password visibility for current password
            $('#current-password-addon').on('click', function() {
                var passwordField = $('#update_password_current_password');
                var passwordFieldType = passwordField.attr('type');
                if (passwordFieldType === 'password') {
                    passwordField.attr('type', 'text');
                    $(this).html('<i class="mdi mdi-eye-off-outline"></i>');
                } else {
                    passwordField.attr('type', 'password');
                    $(this).html('<i class="mdi mdi-eye-outline"></i>');
                }
            });

            // Toggle password visibility for new password
            $('#password-addon').on('click', function() {
                var passwordField = $('#update_password_password');
                var passwordFieldType = passwordField.attr('type');
                if (passwordFieldType === 'password') {
                    passwordField.attr('type', 'text');
                    $(this).html('<i class="mdi mdi-eye-off-outline"></i>');
                } else {
                    passwordField.attr('type', 'password');
                    $(this).html('<i class="mdi mdi-eye-outline"></i>');
                }
            });

            // Toggle password visibility for password confirmation
            $('#password-confirm-addon').on('click', function() {
                var passwordField = $('#update_password_password_confirmation');
                var passwordFieldType = passwordField.attr('type');
                if (passwordFieldType === 'password') {
                    passwordField.attr('type', 'text');
                    $(this).html('<i class="mdi mdi-eye-off-outline"></i>');
                } else {
                    passwordField.attr('type', 'password');
                    $(this).html('<i class="mdi mdi-eye-outline"></i>');
                }
            });
        });
    </script>


@endSection
