@extends('auth.layouts.master')

@section('content')
    <div class="row g-0">
        <div class="col-xxl-3 col-lg-4 col-md-5">
            <div class="auth-full-page-content d-flex p-sm-5 p-4">
                <div class="w-100">
                    <div class="d-flex flex-column h-100">
                        <div class="mb-4 mb-md-5 text-center">
                            <a href="index.html" class="d-block auth-logo">
{{--                                <img src="{{asset('storage/customize/logo/logo.png') }}" alt="" height="28"> <span--}}
{{--                                    class="logo-txt">{{ $appName }}</span>--}}
                                <span class="logo-txt">{{ $appName->appName  }}</span>
                            </a>
                        </div>
                        <div class="auth-content my-auto">
                            <div class="text-center">
                                <h5 class="mb-0">Réinitialiser votre mot de passe</h5>
                                <p class="text-muted mt-2">Réinitialisez votre mot de passe avec {{ $appName }}.</p>
                            </div>
                            <!-- Afficher le message de succès -->
                            @if (session('status'))
                                <div class="alert alert-success text-center my-4" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif
                            <form method="POST" action="{{ route('password.store') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" required
                                        autofocus name="email" id="email" value="{{ old('email', $request->email) }}"
                                        placeholder="Enter email">
                                    @error('email')
                                        <div class="alert alert-danger my-2">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="userpassword" class="form-label">Mot de passe</label>
                                    <input type="password" class="form-control" id="userpassword" name="password" placeholder="Entrer un mot de passe" required="">
                                    <div class="invalid-feedback">
                                        Veuillez entrer le mot de passe
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmuserpassword" class="form-label">Confirmez le mot de passe</label>
                                    <input type="password" class="form-control" id="confirmuserpassword" name="password_confirmation" placeholder="Confirmez le mot de passe" required="">
                                    <div class="invalid-feedback">
                                        Veuillez confirmer le mot de passe
                                    </div>
                                </div>

                                <div class="mb-3 mt-4">
                                    <button class="btn btn-primary w-100 waves-effect waves-light" type="submit">Réinitialiser le mot de passe</button>
                                </div>
                            </form>

                            <div class="mt-5 text-center">
                                <p class="text-muted mb-0">Vous vous en souvenez ? <a href="{{ route('login') }}"
                                        class="text-primary fw-semibold">Se connecter</a></p>
                            </div>
                        </div>
                        <div class="mt-4 mt-md-5 text-center">
                            <div class="row">
                                <div class="col-sm-6">
                                     <script>
                                        document.write(new Date().getFullYear())
                                    </script> © Tous droits réservés.
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-sm-end d-none d-sm-block">
                                        Développé par <a href="#!"
                                            class="text-decoration-underline">hougnilab</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end auth full page content -->
        </div>
        <!-- end col -->
        <div class="col-xxl-9 col-lg-8 col-md-7">
            <div class="auth-bg pt-md-5 p-4 d-flex">
                <div class="bg-overlay bg-primary"></div>
                <ul class="bg-bubbles">
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                    <li></li>
                </ul>
                <!-- end bubble effect -->
                <div class="row justify-content-center align-items-center">
                    <div class="col-xl-7">
                        <div class="p-0 p-sm-4 px-xl-0">
                            <div id="reviewcarouselIndicators" class="carousel slide" data-bs-ride="carousel">
                                <div
                                    class="carousel-indicators carousel-indicators-rounded justify-content-start ms-0 mb-0">
                                    <button type="button" data-bs-target="#reviewcarouselIndicators"
                                            data-bs-slide-to="0"
                                            class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#reviewcarouselIndicators"
                                            data-bs-slide-to="1"
                                            aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#reviewcarouselIndicators"
                                            data-bs-slide-to="2"
                                            aria-label="Slide 3"></button>
                                </div>
                                <!-- end carouselIndicators -->
                                <div class="carousel-inner">
                                    <div class="carousel-item my-4 active">
                                        <div class="testi-contain text-white">
                                            <i class="bx bxs-quote-alt-left text-success display-6"></i>

                                            <h4 class="mt-4 fw-medium lh-base text-white">" @if(isset($description))  {{$description['1']}} @else "Ajouter une Description”@endif
                                            </h4>
                                            {{-- <div class="mt-4 pt-3 pb-5">
                                                <div class="d-flex align-items-start">
                                                    <div class="flex-shrink-0">
                                                        <img src="images/users/avatar-1.jpg"
                                                             class="avatar-md img-fluid rounded-circle" alt="...">
                                                    </div>
                                                    <div class="flex-grow-1 ms-3 mb-4">
                                                        <h5 class="font-size-18 text-white">Richard Drews
                                                        </h5>
                                                        <p class="mb-0 text-white-50">Web Designer</p>
                                                    </div>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>

                                    <div class="carousel-item my-4">
                                        <div class="testi-contain text-white">
                                            <i class="bx bxs-quote-alt-left text-success display-6"></i>

                                            <h4 class="mt-4 fw-medium lh-base text-white">“@if(isset($description)){{$description['2']}} @else  Ajouter une Description”@endif</h4>
                                            {{-- <div class="mt-4 pt-3 pb-5">
                                                <div class="d-flex align-items-start">
                                                    <div class="flex-shrink-0">
                                                        <img src="images/users/avatar-2.jpg"
                                                             class="avatar-md img-fluid rounded-circle" alt="...">
                                                    </div>
                                                    <div class="flex-grow-1 ms-3 mb-4">
                                                        <h5 class="font-size-18 text-white">Rosanna French
                                                        </h5>
                                                        <p class="mb-0 text-white-50">Web Developer</p>
                                                    </div>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>

                                    <div class="carousel-item my-4">
                                        <div class="testi-contain text-white">
                                            <i class="bx bxs-quote-alt-left text-success display-6"></i>

                                            <h4 class="mt-4 fw-medium lh-base text-white">“@if(isset($description)){{$description['3']}} @else Ajouter une Description"@endif</h4>
                                            {{-- <div class="mt-4 pt-3 pb-5">
                                                <div class="d-flex align-items-start">
                                                    <img src="images/users/avatar-3.jpg"
                                                         class="avatar-md img-fluid rounded-circle" alt="...">
                                                    <div class="flex-1 ms-3 mb-4">
                                                        <h5 class="font-size-18 text-white">Ilse R. Eaton</h5>
                                                        <p class="mb-0 text-white-50">Manager
                                                        </p>
                                                    </div>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                                <!-- end carousel-inner -->
                            </div>
                            <!-- end review carousel -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end col -->
    </div>
@endsection
