@extends('dashboard.layouts.master')

@section('title', 'password update')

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
                @include('profile.partials.partials_profil')
                <!-- end col -->
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                @canany(['ajouter-presence', 'admin', 'ajouter-plannification', 'ajouter-utilisateur', 'ajouter-depense'])
{{--                                <a class="btn btn-light text-primary mb-2 d-flex align-items-center" href="{{ route('profile.view') }}">--}}
{{--                                    <i class="fa fa-camera mx-2"></i> Modifier la photo de profil--}}
{{--                                </a>--}}
                                @endcanany

                                <!-- Formulaire pour modifier le mot de passe -->
                                <form action="{{ route('password.update') }}" method="post">
                                    @csrf
                                    @method('put')
                                    <div class="alert alert-success">
                                        <b>Critères du nouveau mot de passe :</b> 8 caractères minimum avec au moins une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial.
                                    </div>
                                    <div class="mb-4">
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" id="update_password_current_password"
                                                   class="form-control @error('update_password_current_password') is-invalid @enderror"
                                                   name="update_password_current_password" placeholder="Entrer mot de passe actuel"
                                                   value="{{ old('update_password_current_password') }}" aria-label="Password"
                                                   aria-describedby="current-password-addon">
                                            <button class="btn btn-light shadow-none ms-0" type="button" id="current-password-addon">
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
                                            <button class="btn btn-light shadow-none ms-0" type="button" id="password-addon">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>
                                        </div>
                                        @error('update_password_password')
                                            <div class="alert alert-danger my-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" id="update_password_password_confirmation"
                                                   class="form-control @error('update_password_password_confirmation') is-invalid @enderror"
                                                   name="update_password_password_confirmation" placeholder="Confirmer mot de passe"
                                                   value="{{ old('update_password_password_confirmation') }}" aria-label="Password"
                                                   aria-describedby="password-confirm-addon">
                                            <button class="btn btn-light shadow-none ms-0" type="button" id="password-confirm-addon">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>
                                        </div>
                                        @error('update_password_password_confirmation')
                                            <div class="alert alert-danger my-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <a class="btn btn-light text-primary" href="{{ route('profile.index') }}">Retour</a>
                                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                                            <i class="fa fa-save me-2"></i> Mettre à jour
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
