@extends('dashboard.layouts.master')

@section('title', 'Mon Profil')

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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Profile</a></li>
                                <li class="breadcrumb-item active">Profile</li>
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
                                        alt="Profil de {{ $infopersonnel->nom }}" class="img-fluid rounded-circle d-block profile-img">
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
                    <div class="card d-flex">
                        <div class="card-header">
                            <h4 class="card-title">Actions</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="d-flex align-items-center ">
                                        <div class="">
                                            <div class="my-2">
                                                <a class="link-light fw-3" href="{{ route('profile.view') }}"><i
                                                        class="fa fa-camera mx-2"></i>Modifier la photo de profil</a>
                                            </div>
                                            <div class="my-2">
                                                <a class="link-light fw-normal" href="{{ route('password.edit') }}"><i
                                                        class="fa fa-key mx-2"></i>Modifier votre mot de passe</a>
                                            </div>

                                            <div class="my-2">
                                                <a class="link-light fw-normal"
                                                    href="{{ route('profile.information') }}"><i
                                                        class="fa fa-user mx-2"></i>Modifier vos informations</a>
                                            </div>
                                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                                <div>
                                                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                                                        {{ __('Your email address is unverified.') }}

                                                        <button form="send-verification"
                                                            class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                                            {{ __('Click here to re-send the verification email.') }}
                                                        </button>
                                                    </p>

                                                    @if (session('status') === 'verification-link-sent')
                                                        <p
                                                            class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                                                            {{ __('A new verification link has been sent to your email address.') }}
                                                        </p>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->
                            </div>
                        </div>
                        <!-- end card body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
    </div>
@endsection
