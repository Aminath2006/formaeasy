@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Modifier étudiant')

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
                    <h4 class="mb-sm-0 font-size-18">Modifier étudiant</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('etudiants.index') }}">Étudiants</a></li>
                            <li class="breadcrumb-item active">Modifier</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Modifier étudiant</h4>
                    </div>
                    <form id="etudiantForm" class="needs-validation" novalidate
                        action="{{ route('etudiants.update', $etudiant->id) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">

                            <div class="row">
                                <div class="row col mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom <span class="text-danger" >*</span> </label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom', $etudiant->nom) }}" name="nom" id="nom"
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
                                        <label for="prenom" class="form-label">Prénom <span class="text-danger" >*</span> </label>
                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                            value="{{ old('prenom', $etudiant->prenom) }}" name="prenom" id="prenom"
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
                                            <option value="M"
                                                {{ old('sexe', $etudiant->sexe) == 'M' ? 'selected' : '' }}>Masculin
                                            </option>
                                            <option value="F"
                                                {{ old('sexe', $etudiant->sexe) == 'F' ? 'selected' : '' }}>Féminin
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
                                            <option value="algerie"
                                                {{ old('pays', $etudiant->pays) === 'algerie' ? 'selected' : '' }}>
                                                Algérie</option>
                                            <option value="angola"
                                                {{ old('pays', $etudiant->pays) === 'angola' ? 'selected' : '' }}>
                                                Angola</option>
                                            <option value="burundi"
                                                {{ old('pays', $etudiant->pays) === 'burundi' ? 'selected' : '' }}>
                                                Burundi</option>
                                            <option value="cameroun"
                                                {{ old('pays', $etudiant->pays) === 'cameroun' ? 'selected' : '' }}>
                                                Cameroun</option>
                                            <option value="cape_vert"
                                                {{ old('pays', $etudiant->pays) === 'cape_vert' ? 'selected' : '' }}>
                                                Cap-Vert</option>
                                            <option value="comores"
                                                {{ old('pays', $etudiant->pays) === 'comores' ? 'selected' : '' }}>
                                                Comores</option>
                                            <option value="congo"
                                                {{ old('pays', $etudiant->pays) === 'congo' ? 'selected' : '' }}>
                                                Congo</option>
                                            <option value="djibouti"
                                                {{ old('pays', $etudiant->pays) === 'djibouti' ? 'selected' : '' }}>
                                                Djibouti</option>
                                            <option value="egypte"
                                                {{ old('pays', $etudiant->pays) === 'egypte' ? 'selected' : '' }}>
                                                Égypte</option>
                                            <option value="equinoxe"
                                                {{ old('pays', $etudiant->pays) === 'equinoxe' ? 'selected' : '' }}>
                                                Équateur</option>
                                            <option value="erythree"
                                                {{ old('pays', $etudiant->pays) === 'erythree' ? 'selected' : '' }}>
                                                Érythrée</option>
                                            <option value="ethiopie"
                                                {{ old('pays', $etudiant->pays) === 'ethiopie' ? 'selected' : '' }}>
                                                Éthiopie</option>
                                            <option value="gabon"
                                                {{ old('pays', $etudiant->pays) === 'gabon' ? 'selected' : '' }}>
                                                Gabon</option>
                                            <option value="gambie"
                                                {{ old('pays', $etudiant->pays) === 'gambie' ? 'selected' : '' }}>
                                                Gambie</option>
                                            <option value="ghana"
                                                {{ old('pays', $etudiant->pays) === 'ghana' ? 'selected' : '' }}>
                                                Ghana</option>
                                            <option value="guinee"
                                                {{ old('pays', $etudiant->pays) === 'guinee' ? 'selected' : '' }}>
                                                Guinée</option>
                                            <option value="guinee_bissau"
                                                {{ old('pays', $etudiant->pays) === 'guinee_bissau' ? 'selected' : '' }}>
                                                Guinée-Bissau
                                            </option>
                                            <option value="ivory"
                                                {{ old('pays', $etudiant->pays) === 'ivory' ? 'selected' : '' }}>Côte
                                                d'Ivoire</option>
                                            <option value="kenya"
                                                {{ old('pays', $etudiant->pays) === 'kenya' ? 'selected' : '' }}>
                                                Kenya</option>
                                            <option value="lesotho"
                                                {{ old('pays', $etudiant->pays) === 'lesotho' ? 'selected' : '' }}>
                                                Lesotho</option>
                                            <option value="liberia"
                                                {{ old('pays', $etudiant->pays) === 'liberia' ? 'selected' : '' }}>
                                                Libéria</option>
                                            <option value="libye"
                                                {{ old('pays', $etudiant->pays) === 'libye' ? 'selected' : '' }}>
                                                Libye</option>
                                            <option value="madagascar"
                                                {{ old('pays', $etudiant->pays) === 'madagascar' ? 'selected' : '' }}>
                                                Madagascar
                                            </option>
                                            <option value="malawi"
                                                {{ old('pays', $etudiant->pays) === 'malawi' ? 'selected' : '' }}>
                                                Malawi</option>
                                            <option value="mali"
                                                {{ old('pays', $etudiant->pays) === 'mali' ? 'selected' : '' }}>Mali
                                            </option>
                                            <option value="maurice"
                                                {{ old('pays', $etudiant->pays) === 'maurice' ? 'selected' : '' }}>
                                                Maurice</option>
                                            <option value="mauritanie"
                                                {{ old('pays', $etudiant->pays) === 'mauritanie' ? 'selected' : '' }}>
                                                Mauritanie
                                            </option>
                                            <option value="moroc"
                                                {{ old('pays', $etudiant->pays) === 'moroc' ? 'selected' : '' }}>
                                                Maroc</option>
                                            <option value="mozambique"
                                                {{ old('pays', $etudiant->pays) === 'mozambique' ? 'selected' : '' }}>
                                                Mozambique
                                            </option>
                                            <option value="namibie"
                                                {{ old('pays', $etudiant->pays) === 'namibie' ? 'selected' : '' }}>
                                                Namibie</option>
                                            <option value="niger"
                                                {{ old('pays', $etudiant->pays) === 'niger' ? 'selected' : '' }}>
                                                Niger</option>
                                            <option value="nigeria"
                                                {{ old('pays', $etudiant->pays) === 'nigeria' ? 'selected' : '' }}>
                                                Nigeria</option>
                                            <option value="rwanda"
                                                {{ old('pays', $etudiant->pays) === 'rwanda' ? 'selected' : '' }}>
                                                Rwanda</option>
                                            <option value="sao_tome"
                                                {{ old('pays', $etudiant->pays) === 'sao_tome' ? 'selected' : '' }}>Sao
                                                Tomé-et-Principe
                                            </option>
                                            <option value="senegal"
                                                {{ old('pays', $etudiant->pays) === 'senegal' ? 'selected' : '' }}>
                                                Sénégal</option>
                                            <option value="seychelles"
                                                {{ old('pays', $etudiant->pays) === 'seychelles' ? 'selected' : '' }}>
                                                Seychelles
                                            </option>
                                            <option value="sierra_leone"
                                                {{ old('pays', $etudiant->pays) === 'sierra_leone' ? 'selected' : '' }}>
                                                Sierra Leone
                                            </option>
                                            <option value="somalie"
                                                {{ old('pays', $etudiant->pays) === 'somalie' ? 'selected' : '' }}>
                                                Somalie</option>
                                            <option value="soudan"
                                                {{ old('pays', $etudiant->pays) === 'soudan' ? 'selected' : '' }}>
                                                Soudan</option>
                                            <option value="soudan_du_sud"
                                                {{ old('pays', $etudiant->pays) === 'soudan_du_sud' ? 'selected' : '' }}>
                                                Soudan du Sud
                                            </option>
                                            <option value="tanzanie"
                                                {{ old('pays', $etudiant->pays) === 'tanzanie' ? 'selected' : '' }}>
                                                Tanzanie</option>
                                            <option value="togo"
                                                {{ old('pays', $etudiant->pays) === 'togo' ? 'selected' : '' }}>Togo
                                            </option>
                                            <option value="tunisie"
                                                {{ old('pays', $etudiant->pays) === 'tunisie' ? 'selected' : '' }}>
                                                Tunisie</option>
                                            <option value="zambie"
                                                {{ old('pays', $etudiant->pays) === 'zambie' ? 'selected' : '' }}>
                                                Zambie</option>
                                            <option value="zimbabwe"
                                                {{ old('pays', $etudiant->pays) === 'zimbabwe' ? 'selected' : '' }}>
                                                Zimbabwe</option>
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
                                            value="{{ old('telephone', $etudiant->telephone) }}" name="telephone"
                                            id="telephone" placeholder="Numéro de téléphone de l'étudiant">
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
                                            <optgroup label="Niveau scolaire">
                                                <option value="primaire"
                                                    {{ old('niveau_etude', $etudiant->niveau_etude) === 'primaire' ? 'selected' : '' }}>
                                                    Primaire</option>
                                                <option value="secondaire"
                                                    {{ old('niveau_etude', $etudiant->niveau_etude) === 'secondaire' ? 'selected' : '' }}>
                                                    Secondaire</option>
                                                <option value="baccalaureat"
                                                    {{ old('niveau_etude', $etudiant->niveau_etude) === 'baccalaureat' ? 'selected' : '' }}>
                                                    Baccalauréat</option>
                                            </optgroup>
                                            <optgroup label="Niveau supérieur">
                                                <option value="licence"
                                                    {{ old('niveau_etude', $etudiant->niveau_etude) === 'licence' ? 'selected' : '' }}>
                                                    Licence</option>
                                                <option value="master"
                                                    {{ old('niveau_etude', $etudiant->niveau_etude) === 'master' ? 'selected' : '' }}>
                                                    Master</option>
                                                <option value="doctorat"
                                                    {{ old('niveau_etude', $etudiant->niveau_etude) === 'doctorat' ? 'selected' : '' }}>
                                                    Doctorat</option>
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
                                    <label for="photo" class="form-label">Photo d'identité <span class="text-danger" >*</span> </label>
                                    <input type="file" name="photo"
                                        class="form-control @error('photo') is-invalid @enderror">
                                    @error('photo')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-start">
                                <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                    <i class="fa fa-save"></i> Mettre a jour
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
                <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
