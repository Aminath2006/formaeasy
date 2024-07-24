@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Étudiants')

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
                        <h4 class="mb-sm-0 font-size-18">Étudiants</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Étudiants</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un étudiant</h4>
                        </div>
                        <form id="etudiantForm" class="needs-validation" novalidate
                              action="{{ route('etudiants.store') }}"
                              enctype="multipart/form-data" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom</label>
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
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="prenom" class="form-label">Prénom</label>
                                            <input type="text"
                                                   class="form-control @error('prenom') is-invalid @enderror"
                                                   value="{{ old('prenom') }}" name="prenom" id="prenom"
                                                   placeholder="Prénom de l'étudiant">
                                            @error('prenom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="image" class="form-label">Photo d'identité</label>
                                            <input type="file" name="photo" @error('photo')is-invalid @enderror
                                            required class="form-control">
                                            @error('photo')
                                            <div class=" my-4 ">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="sexe" class="form-label">Sexe</label>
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

                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="pays" class="form-label">Pays</label>
                                            <input type="text" class="form-control @error('pays') is-invalid @enderror"
                                                   value="{{ old('pays') }}" name="pays" id="pays"
                                                   placeholder="Pays de l'étudiant">
                                            @error('pays')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="telephone" class="form-label">Téléphone</label>
                                            <input type="text"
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

                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="niveau_etude" class="form-label">Niveau d'étude</label>
                                            <input class="form-control @error('niveau_etude') is-invalid @enderror"
                                                   name="niveau_etude" id="niveau_etude"
                                                   placeholder="Niveau d'étude de l'étudiant"
                                                   value="{{ old('niveau_etude') }}">
                                            @error('niveau_etude')
                                            <div class="my-4">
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
                                </div> <!-- end container -->
                            </div>
                        </form>
                    </div>

                </div>
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des étudiants</h4>
                        </div>
                        <div class="card-body">
                            <div class="row d-flex align-items-center justify-content-between">
                                <form class="app-search d-none d-lg-block">

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="row">


                                                <div class="row">
                                                    <div class="col-8">
                                                        <div class="position-relative">
                                                            <input type="text" name="search"
                                                                   @if(isset($q)) value = "{{$q}}"
                                                                   @endif
                                                                   class="form-control"
                                                                   placeholder="Search...">
                                                            <button class="btn btn-primary" name="sort" type="submit"><i
                                                                    class="bx bx-search-alt align-middle"></i></button>
                                                        </div>
                                                    </div>

                                                    <div class="col-2">
                                                        <div
                                                            class="row d-flex align-items-center justify-content-between">
                                                            <div class="col-6">
                                                                <button class="btn btn-primary"
                                                                        title="Réinitialiser le Filtre" type="submit"
                                                                        name="reset"><i
                                                                        class="fa fa-sync-alt"> </i></button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <button class="btn btn-light waves-effect waves-light me-2"
                                                    title="Exporter"
                                                    type="submit"
                                                    name="print">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                            </button>
                                        </div>

                                    </div>
                                </form>


                            </div>

                            <div class="table-responsive">
                                <table id="etudiant-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sexe</th>
                                        <th>Téléphone</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($etudiants->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($etudiants as $etudiant)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                                                <td>{{ $etudiant->sexe }}</td>
                                                <td>{{ $etudiant->telephone }}</td>
                                                <td>
                                                    <span class="d-flex justify-content-between">
                                                        <a href="{{ route('etudiants.show', $etudiant->id) }}"
                                                           class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('etudiants.edit', $etudiant->id) }}"
                                                           class="btn btn-primary btn-sm"
                                                           title="Modifier info. étudiant">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('etudiants.destroy', $etudiant->id) }}"
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"><i
                                                                    class="fa fa-trash"></i> </button>
                                                        </form>
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                        {{$etudiants->links()}}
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
    </div>
    <!-- End Page-content -->

    <script src="dashboard/etudiant/js/input-tel.js"></script>

@endsection

@section('scripts')
    <script>
        $('#etudiant-table').DataTable({
            searching: false, // Désactiver la barre de recherche
            lengthChange: false,
            info: false,
            paging: false,
        });
    </script>
@endsection
