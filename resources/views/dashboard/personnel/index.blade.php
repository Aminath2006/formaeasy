@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'personnels')

    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div
                    class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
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
                        <h4 class="mb-sm-0 font-size-18">Personnels</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Personnels</li>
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
                            <h4 class="card-title">Ajouter un personnel</h4>
                        </div>
                        <form id="enseignantvalidatedData['Form" class="needs-validation" novalidate
                              action="{{ route('personnels.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                   value="{{ old('nom') }}" name="nom" id="nom"
                                                   placeholder="Nom du personnel">
                                            @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="prenom" class="form-label">Prénom <span
                                                    class="text-danger">*</span> </label>
                                            <input type="text"
                                                   class="form-control @error('prenom') is-invalid @enderror"
                                                   value="{{ old('prenom') }}" name="prenom" id="prenom"
                                                   placeholder="Prénom du personnel">
                                            @error('prenom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="sexe" class="form-label">Sexe <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control @error('sexe') is-invalid @enderror" name="sexe"
                                                    id="sexe">
                                                <option value="" disabled selected>Choisir le sexe</option>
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
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="phone" class="form-label">Téléphone <span
                                                    class="text-danger">*</span> </label>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                                   value="{{ old('phone') }}" name="phone" id="phone"
                                                   placeholder="Numéro de téléphone du personne">
                                            @error('phone')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="adresse" class="form-label">Adresse <span
                                                    class="text-danger">*</span> </label>
                                            <input class="form-control @error('adresse') is-invalid @enderror"
                                                   name="adresse" id="adresse" placeholder="Adresse du personnel"
                                                   value="{{ old('adresse') }}">
                                            @error('adresse')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="image" class="form-label">Photo d'identité <span
                                                    class="text-danger">*</span> </label>
                                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                                   name="photo">
                                            @error('image')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="my-3 form-group">
                                        {{-- <input id="peut_donner_cours" type="checkbox" class="form-check-input " value="1"
                                            name="peut_donner_cours"> --}}
                                        <label for="peut_donner_cours" class="form-label">Ce personnel peut-il donner des cours ? <span class="text-danger">*</span></label>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="radio" class="form-radio-primary @error('peut_donner_cours') is-invalid @enderror" name="peut_donner_cours" id="oui" required value="1"><label for="oui" class="mx-2">Oui</label>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="radio" class="form-radio-primary @error('peut_donner_cours') is-invalid @enderror" name="peut_donner_cours" id="non" required value="0"><label for="non" class="mx-2">Non</label>
                                            </div>
                                            @error('peut_donner_cours')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-start">
                                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                            <i class="fa fa-plus-circle"></i> Ajouter
                                        </button>
                                    </div>
                                </div> <!-- end container -->
                            </div>
                        </form>


                    </div>

                </div>
                <!-- end col -->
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
                            <div class="table-responsive">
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
                                                    <span class="d-flex">
                                                        <a href="{{ route('personnels.edit', $personnel->id) }}"
                                                           class="btn btn-primary btn-sm ms-2"
                                                           title="Modifier info. personnel">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form
                                                            action="{{ route('personnels.destroy', $personnel->id) }}"
                                                            method="POST" class="d-inline ms-2"
                                                            onsubmit="return confirm('Voulez-vous Vraiment Supprimer Ce Personnel');">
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
                                {{$personnels->links()}}
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->
                <!-- end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        @endsection

        @section('scripts')
            <script>
                $('#personnel-table').DataTable({
                    searching: false, // Désactiver la barre de recherche
                    lengthChange: false,
                    info: false,
                    paging: false,
                });

            </script>
@endsection

