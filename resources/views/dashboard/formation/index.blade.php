@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Formations')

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
                    <h4 class="mb-sm-0 font-size-18">Formations</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Formations</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-5">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter une formation</h4>
                    </div>
                    <form id="formationForm" class="needs-validation" novalidate
                        action="{{ route('formations.store') }}" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Nom de la formation">
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text"
                                            class="form-control @error('description') is-invalid @enderror"
                                            value="{{ old('description') }}" name="description" id="description"
                                            placeholder="Description de la formation">
                                        @error('description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="modules" class="form-label">Modules</label>
                                        <select class="form-select @error('modules') is-invalid @enderror"
                                            aria-label="Select modules" name="modules[]" id="modules" multiple>
                                            @foreach ($modules as $module)
                                                <option class="form-control" value="{{ $module->id }}">
                                                    {{ $module->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('modules')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="prix" class="form-label">Prix</label>
                                        <input type="text" class="form-control @error('prix') is-invalid @enderror"
                                            value="{{ old('prix') }}" name="prix" id="prix"
                                            placeholder="Prix de la formation">
                                        @error('prix')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex flex-row align-items-center justify-content-center">
                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </div> <!-- end container -->
                        </div>
                    </form> <!-- end form -->
                </div>
            </div>

            <div class="col-7">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des formations</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Description</th>
                                        <th>Prix</th>
                                        <th>Modules</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($formations->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($formations as $formation)
                                            <tr>
                                                <td>{{ $formation->id }}</td>
                                                <td>{{ $formation->nom }}</td>
                                                <td>{{ mb_substr($formation->description, 0, 25) . '...' }}</td>
                                                <td>{{ intval($formation->prix) }} f</td>
                                                <td class="w-25">
                                                    @foreach ($formation->modules as $module)
                                                        <span class="badge bg-info">{{ $module->nom }}</span>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <span class="d-flex justify-content-between">
                                                        <a href="{{ route('formations.show', $formation->id) }}"
                                                            class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('formations.edit', $formation->id) }}"
                                                            class="btn btn-primary btn-sm"
                                                            title="Modifier la formation">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form
                                                            action="{{ route('formations.destroy', $formation->id) }}"
                                                            method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                title="Supprimer la formation">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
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
                <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
