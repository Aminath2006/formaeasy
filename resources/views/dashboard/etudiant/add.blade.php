@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Étudiants')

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
                    <h4 class="mb-sm-0 font-size-18">Étudiants</h4>

{{--                    <div class="page-title-right">--}}
{{--                        <ol class="breadcrumb m-0">--}}
{{--                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                            <li class="breadcrumb-item active">Étudiants</li>--}}
{{--                        </ol>--}}
{{--                    </div>--}}

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row ">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter un étudiant</h4>
                    </div>
                    <form id="etudiantForm" class="needs-validation" novalidate action="{{ route('etudiants.store') }}"
                        enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="card-body">

                            <div class="row">
                                <div class="row col mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom <span class="text-danger" >*</span></label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Nom de l'étudiant">
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row col mb-1">
                                    <div class="col-md-12">
                                        <label for="prenom" class="form-label">Prénom <span class="text-danger" >*</span></label>
                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                            value="{{ old('prenom') }}" name="prenom" id="prenom"
                                            placeholder="Prénom de l'étudiant">
                                        @error('prenom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="row col mb-1">
                                    <div class="col-md-12">
                                        <label for="sexe" class="form-label">Sexe <span class="text-danger" >*</span> </label>
                                        <select class="form-control @error('sexe') is-invalid @enderror" name="sexe"
                                            id="sexe">
                                            <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin
                                            </option>
                                            <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin
                                            </option>
                                        </select>
                                        @error('sexe')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row col mb-1">
                                    <div class="col-md-12">
                                        <label for="pays" class="form-label">Pays <span class="text-danger" >*</span> </label>
                                        <select class="form-select @error('pays') is-invalid @enderror" name="pays"
                                            id="pays">
                                            <option value="" disabled>Sélectionnez le pays</option>
                                            <option value="benin"
                                                {{ old('pays', 'benin') === 'benin' ? 'selected' : '' }}>Bénin</option>
                                            <option value="algerie" {{ old('pays') === 'algerie' ? 'selected' : '' }}>
                                                Algérie</option>
                                            <option value="angola" {{ old('pays') === 'angola' ? 'selected' : '' }}>
                                                Angola</option>
                                            <option value="burundi" {{ old('pays') === 'burundi' ? 'selected' : '' }}>
                                                Burundi</option>
                                            <option value="cameroun"
                                                {{ old('pays') === 'cameroun' ? 'selected' : '' }}>Cameroun</option>
                                            <option value="cape_vert"
                                                {{ old('pays') === 'cape_vert' ? 'selected' : '' }}>Cap-Vert</option>
                                            <option value="comores" {{ old('pays') === 'comores' ? 'selected' : '' }}>
                                                Comores</option>
                                            <option value="congo" {{ old('pays') === 'congo' ? 'selected' : '' }}>
                                                Congo</option>
                                            <option value="djibouti"
                                                {{ old('pays') === 'djibouti' ? 'selected' : '' }}>Djibouti</option>
                                            <option value="egypte" {{ old('pays') === 'egypte' ? 'selected' : '' }}>
                                                Égypte</option>
                                            <option value="equinoxe"
                                                {{ old('pays') === 'equinoxe' ? 'selected' : '' }}>Équateur</option>
                                            <option value="erythree"
                                                {{ old('pays') === 'erythree' ? 'selected' : '' }}>Érythrée</option>
                                            <option value="ethiopie"
                                                {{ old('pays') === 'ethiopie' ? 'selected' : '' }}>Éthiopie</option>
                                            <option value="gabon" {{ old('pays') === 'gabon' ? 'selected' : '' }}>
                                                Gabon</option>
                                            <option value="gambie" {{ old('pays') === 'gambie' ? 'selected' : '' }}>
                                                Gambie</option>
                                            <option value="ghana" {{ old('pays') === 'ghana' ? 'selected' : '' }}>
                                                Ghana</option>
                                            <option value="guinee" {{ old('pays') === 'guinee' ? 'selected' : '' }}>
                                                Guinée</option>
                                            <option value="guinee_bissau"
                                                {{ old('pays') === 'guinee_bissau' ? 'selected' : '' }}>Guinée-Bissau
                                            </option>
                                            <option value="ivory" {{ old('pays') === 'ivory' ? 'selected' : '' }}>Côte
                                                d'Ivoire</option>
                                            <option value="kenya" {{ old('pays') === 'kenya' ? 'selected' : '' }}>
                                                Kenya</option>
                                            <option value="lesotho" {{ old('pays') === 'lesotho' ? 'selected' : '' }}>
                                                Lesotho</option>
                                            <option value="liberia" {{ old('pays') === 'liberia' ? 'selected' : '' }}>
                                                Libéria</option>
                                            <option value="libye" {{ old('pays') === 'libye' ? 'selected' : '' }}>
                                                Libye</option>
                                            <option value="madagascar"
                                                {{ old('pays') === 'madagascar' ? 'selected' : '' }}>Madagascar
                                            </option>
                                            <option value="malawi" {{ old('pays') === 'malawi' ? 'selected' : '' }}>
                                                Malawi</option>
                                            <option value="mali" {{ old('pays') === 'mali' ? 'selected' : '' }}>Mali
                                            </option>
                                            <option value="maurice" {{ old('pays') === 'maurice' ? 'selected' : '' }}>
                                                Maurice</option>
                                            <option value="mauritanie"
                                                {{ old('pays') === 'mauritanie' ? 'selected' : '' }}>Mauritanie
                                            </option>
                                            <option value="moroc" {{ old('pays') === 'moroc' ? 'selected' : '' }}>
                                                Maroc</option>
                                            <option value="mozambique"
                                                {{ old('pays') === 'mozambique' ? 'selected' : '' }}>Mozambique
                                            </option>
                                            <option value="namibie" {{ old('pays') === 'namibie' ? 'selected' : '' }}>
                                                Namibie</option>
                                            <option value="niger" {{ old('pays') === 'niger' ? 'selected' : '' }}>
                                                Niger</option>
                                            <option value="nigeria" {{ old('pays') === 'nigeria' ? 'selected' : '' }}>
                                                Nigeria</option>
                                            <option value="rwanda" {{ old('pays') === 'rwanda' ? 'selected' : '' }}>
                                                Rwanda</option>
                                            <option value="sao_tome"
                                                {{ old('pays') === 'sao_tome' ? 'selected' : '' }}>Sao Tomé-et-Principe
                                            </option>
                                            <option value="senegal" {{ old('pays') === 'senegal' ? 'selected' : '' }}>
                                                Sénégal</option>
                                            <option value="seychelles"
                                                {{ old('pays') === 'seychelles' ? 'selected' : '' }}>Seychelles
                                            </option>
                                            <option value="sierra_leone"
                                                {{ old('pays') === 'sierra_leone' ? 'selected' : '' }}>Sierra Leone
                                            </option>
                                            <option value="somalie" {{ old('pays') === 'somalie' ? 'selected' : '' }}>
                                                Somalie</option>
                                            <option value="soudan" {{ old('pays') === 'soudan' ? 'selected' : '' }}>
                                                Soudan</option>
                                            <option value="soudan_du_sud"
                                                {{ old('pays') === 'soudan_du_sud' ? 'selected' : '' }}>Soudan du Sud
                                            </option>
                                            <option value="tanzanie"
                                                {{ old('pays') === 'tanzanie' ? 'selected' : '' }}>Tanzanie</option>
                                            <option value="togo" {{ old('pays') === 'togo' ? 'selected' : '' }}>Togo
                                            </option>
                                            <option value="tunisie" {{ old('pays') === 'tunisie' ? 'selected' : '' }}>
                                                Tunisie</option>
                                            <option value="zambie" {{ old('pays') === 'zambie' ? 'selected' : '' }}>
                                                Zambie</option>
                                            <option value="zimbabwe"
                                                {{ old('pays') === 'zimbabwe' ? 'selected' : '' }}>Zimbabwe</option>
                                        </select>
                                        @error('pays')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="row col mb-1">
                                    <div class="col-md-12">
                                        <label for="telephone" class="form-label">Téléphone <span class="text-danger" >*</span> </label>
                                        <input type="tel"
                                            class="form-control @error('telephone') is-invalid @enderror"
                                            value="{{ old('telephone') }}" name="telephone" id="telephone"
                                            placeholder="Numéro de téléphone de l'étudiant">
                                        @error('telephone')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row col mb-1">
                                    <div class="col-md-12">
                                        <label for="niveau_etude" class="form-label">Niveau d'étude <span class="text-danger" >*</span> </label>
                                        <select name="niveau_etude" id="niveau_etude"
                                            class="form-select @error('niveau_etude') is-invalid @enderror">
                                            <option value="" disabled selected>Choisir un niveau d'étude</option>

                                            <!-- Options pour les niveaux d'étude -->
                                            <optgroup label="Niveau scolaire">
                                            <option value="primaire"
                                                {{ old('niveau_etude') === 'primaire' ? 'selected' : '' }}>Primaire
                                            </option>
                                            <option value="secondaire"
                                                {{ old('niveau_etude') === 'secondaire' ? 'selected' : '' }}>Secondaire
                                            </option>
                                            <option value="baccalaureat"
                                                {{ old('niveau_etude') === 'baccalaureat' ? 'selected' : '' }}>
                                                Baccalauréat</option>
                                            </optgroup>
                                            <!-- Groupe Supérieur -->
                                            <optgroup label="Niveau supérieur">
                                                <option value="licence"
                                                    {{ old('niveau_etude') === 'licence' ? 'selected' : '' }}>Licence
                                                </option>
                                                <option value="master"
                                                    {{ old('niveau_etude') === 'master' ? 'selected' : '' }}>Master
                                                </option>
                                                <option value="doctorat"
                                                    {{ old('niveau_etude') === 'doctorat' ? 'selected' : '' }}>Doctorat
                                                </option>
                                            </optgroup>
                                        </select>
                                        @error('niveau_etude')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row col-6 mb-1">
                                <div class="col-md-12">
                                    <label for="image" class="form-label">Photo d'identité <span class="text-danger" >*</span> </label>
                                    <input type="file" name="photo" @error('photo')is-invalid @enderror required
                                        class="form-control">
                                    @error('photo')
                                        <div class=" my-4 ">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex ">
                                <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                    <i class="fa fa-plus-circle"></i> Ajouter
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

            </div>

        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

<script src="dashboard/etudiant/js/input-tel.js"></script>

@endsection
{{--
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var input = document.querySelector("#telephone");
        var iti = intlTelInput(input, {
            // options
            preferredCountries: ["bj"], // Préférer le Bénin par défaut
            separateDialCode: true, // Afficher le code du pays séparé
            initialCountry: "auto", // Définir le pays initial en fonction de l'adresse IP
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js" // Utiliser pour la validation du numéro
        });

        // Optionnel : Si vous avez une valeur par défaut pour le numéro
        input.value = "{{ old('telephone') }}";
    });
</script>

@endsection --}}
