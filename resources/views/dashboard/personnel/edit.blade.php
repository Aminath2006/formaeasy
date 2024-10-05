@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Éditer Personnel')

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Modifier personnel</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Personnels</a></li>
                                <li class="breadcrumb-item active">Modifier personnel</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Modifier personnel</h4>
                        </div>
                        <div class="card-body">
                            <form id="enseignantForm" class="needs-validation" novalidate
                                  action="{{ route('personnels.update', $personnel->id) }}" method="post"
                                  enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-1">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span> </label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                           value="{{ old('nom', $personnel->nom ?? '') }}" name="nom" id="nom"
                                           placeholder="Nom du personnel">
                                    @error('nom')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                                <div class="mb-1">

                                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                           value="{{ old('prenom', $personnel->prenom ?? '') }}" name="prenom"
                                           id="prenom"
                                           placeholder="Prénom du personnel">
                                    @error('prenom')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                                <div class="mb-1">
                                    <label for="sexe" class="form-label">Sexe <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control @error('sexe') is-invalid @enderror" name="sexe"
                                            id="sexe">
                                        <option value=""
                                                disabled {{ old('sexe', $personnel->sexe ?? '') == '' ? 'selected' : '' }}>
                                            Choisir le sexe
                                        </option>
                                        <option
                                            value="M" {{ old('sexe', $personnel->sexe ?? '') == 'M' ? 'selected' : '' }}>
                                            Masculin
                                        </option>
                                        <option
                                            value="F" {{ old('sexe', $personnel->sexe ?? '') == 'F' ? 'selected' : '' }}>
                                            Féminin
                                        </option>
                                    </select>
                                    @error('sexe')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-1">

                                    <label for="phone" class="form-label">Téléphone <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $personnel->phone ?? '') }}" name="phone" id="phone"
                                           placeholder="Numéro de téléphone du personnel">
                                    @error('phone')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                                <div class=" mb-1">

                                    <label for="adresse" class="form-label">Adresse <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control @error('adresse') is-invalid @enderror"
                                           name="adresse" id="adresse"
                                           placeholder="Adresse du personnel"
                                           value="{{ old('adresse', $personnel->adresse ?? '') }}">
                                    @error('adresse')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-1">

                                    <label for="image" class="form-label">Photo d'identité <span
                                            class="text-danger">*</span> </label>
                                    <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                           name="photo">
                                    @error('photo')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror

                                </div>

                                <div class="my-3 form-group">
                                    {{-- <input id="peut_donner_cours" type="checkbox" class="form-check-input " value="1"
                                        name="peut_donner_cours"> --}}
                                    <label for="peut_donner_cours" class="form-label">Ce personnel peut-il donner des cours ? <span class="text-danger">*</span></label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="radio" name="peut_donner_cours" id="oui" @if($personnel->peut_donner_cours) checked @endif required value="1"><label for="oui" class="mx-2">Oui</label>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="radio" name="peut_donner_cours" id="non" @if(!$personnel->peut_donner_cours) checked @endif required value="0"><label for="non" class="mx-2">Non</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex ">
                                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                        <i class="fa fa-plus-circle"></i> {{ isset($personnel) ? 'Mettre à jour' : 'Ajouter' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> <!-- end col -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste du personnel</h4>
                        </div>
                        <div class="card-body">
                            <form class="" >
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="app-search ">
                                            <div class="position-relative">
                                                <input type="text" name="search"
                                                       @if (isset($q)) value = "{{ $q }}" @endif
                                                       class="form-control" placeholder="Search...">
                                                <button class="btn btn-primary" name="sort" type="submit"><i
                                                        class="bx bx-search-alt align-middle"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-6 mt-md-3   ">
                                        <button class="btn btn-info   waves-effect waves-lightme-2"
                                                title="Réinitialiser le Filtre" type="submit"
                                                name="reset"><i class="fa fa-sync-alt"> </i>
                                            <span>Réinitialiser</span>
                                        </button>
                                    </div>

                                    <div class="col-md-4 col-6 mt-md-3">
                                        <div class="d-flex justify-content-end ">
                                            <button class="btn  btn-light waves-effect waves-light  "
                                                    title="Exporter" type="submit" name="print">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                                <span>Exporter</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive mt-2">
                                <table id="personnel-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sexe</th>
                                        <th>Téléphone</th>
                                        <th>Adresse</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($personnels->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($personnels as $personnel)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
                                                <td>
                                                    @if ($personnel->sexe == 'M')
                                                        Masculin
                                                    @else
                                                        Féminin
                                                    @endif
                                                </td>
                                                <td>{{ $personnel->phone }}</td>
                                                <td>{{ $personnel->adresse }}</td>
                                                <td>
                                                        <span class="d-flex ">
                                                            <a href="{{ route('personnels.edit', $personnel->id) }}"
                                                               class="btn btn-primary btn-sm ms-2"
                                                               title="Modifier info. personnel">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <form
                                                                action="{{ route('personnels.destroy', $personnel->id) }}"
                                                                method="POST" class="d-inline ms-2">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm"><i
                                                                        class="fa fa-trash"></i> </button>
                                                            </form>
                                                        </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->
            </div> <!-- end row -->

        </div> <!-- container-fluid -->
    </div> <!-- page-content -->

@endsection
