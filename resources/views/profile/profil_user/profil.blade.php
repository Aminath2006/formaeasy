@extends('dashboard.layouts.master')

@section('title', 'Mon Profil')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- Notification Section -->
        @if (session('success') || session('error'))
        <div class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-all me-2"></i>
            {{ session('success') ?? session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Profil</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Profil</a></li>
                            <li class="breadcrumb-item active">Profil</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profil Utilisateur -->
        <div class="row">
            @include('profile.partials.partials_profil')

            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column">
                            {{-- @canany(['ajouter-presence', 'admin', 'ajouter-plannification', 'ajouter-utilisateur', 'ajouter-depense'])
                            <a class="btn btn-light text-primary mb-2 d-flex align-items-center" href="{{ route('profile.view') }}">
                                <i class="fa fa-camera mx-2"></i> Modifier la photo de profil
                            </a>
                            @endcanany --}}
                            <a class="btn btn-light text-primary mb-2 d-flex align-items-center" href="{{ route('password.edit') }}">
                                <i class="fa fa-key mx-2"></i> Modifier votre mot de passe
                            </a>
                            {{-- @canany(['ajouter-presence', 'admin', 'ajouter-plannification', 'ajouter-utilisateur', 'ajouter-depense'])
                            <a class="btn btn-light text-primary mb-2 d-flex align-items-center" href="{{ route('profile.information') }}">
                                <i class="fa fa-user mx-2"></i> Modifier vos informations
                            </a>
                            @endcanany --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for Responsive Design -->
<style>
    .profile-img {
        width: 100%;
        max-width: 250px;
        height: auto;
        border: 5px solid #9d9d9d;
        border-radius: 50%;
        object-fit: cover;
    }

    .card-body p {
        margin-bottom: 0.5rem;
    }

    @media (max-width: 767px) {
        .page-title-box h4 {
            font-size: 1.2rem;
        }

        .card-title {
            font-size: 1.1rem;
        }

        .breadcrumb-item {
            font-size: 0.9rem;
        }
    }

</style>
@endsection
