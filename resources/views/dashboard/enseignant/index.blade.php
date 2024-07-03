@extends('dashboard.layouts.master')

@section('content')

@section('title', 'enseignants')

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
                    <h4 class="mb-sm-0 font-size-18">Enseignants</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Enseignants</li>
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
                        <h4 class="card-title">Ajouter un enseignant</h4>
                    </div>
                    <form id="enseignantForm" class="needs-validation" novalidate
                        action="{{ route('enseignants.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Nom de l'enseignant">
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
                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                            value="{{ old('prenom') }}" name="prenom" id="prenom"
                                            placeholder="Prénom de l'enseignant">
                                        @error('prenom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="sexe" class="form-label">Sexe</label>
                                        <select class="form-control @error('sexe') is-invalid @enderror" name="sexe" id="sexe">
                                            <option value="" disabled selected>Choisir le sexe</option>
                                            <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                                            <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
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
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" name="email" id="email"
                                            placeholder="Email de l'enseignant">
                                        @error('email')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}" name="phone" id="phone"
                                            placeholder="Numéro de téléphone de l'enseignant">
                                        @error('phone')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="adresse" class="form-label">Adresse</label>
                                        <input class="form-control @error('adresse') is-invalid @enderror"
                                            name="adresse" id="adresse" placeholder="Adresse de l'enseignant"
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
                                        <label for="image" class="form-label">Photo d'identité</label>
                                        <input type="file" class="form-control @error('image') is-invalid @enderror" name="photo">
                                        @error('image')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center">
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
                        <h4 class="card-title">Liste des enseignants</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sexe</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Adresse</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($enseignants->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($enseignants as $enseignant)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $enseignant->nom }} {{ $enseignant->prenom }}</td>
                                                <td>
                                                    @if ($enseignant->sexe == 'M')
                                                        Masculin
                                                    @else
                                                        Féminin
                                                    @endif
                                                </td>
                                                <td>{{ $enseignant->email }}</td>
                                                <td>{{ $enseignant->phone }}</td>
                                                <td>{{ $enseignant->adresse }}</td>
                                                <td>
                                                    <span class="d-flex justify-content-between">
                                                        <a href="{{ route('enseignants.show', $enseignant->id) }}"
                                                            class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('enseignants.edit', $enseignant->id) }}"
                                                            class="btn btn-primary btn-sm"
                                                            title="Modifier info. enseignant">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form
                                                            action="{{ route('enseignants.destroy', $enseignant->id) }}"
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

@endsection
