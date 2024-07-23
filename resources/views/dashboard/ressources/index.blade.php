@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Ressources')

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
                    <h4 class="mb-sm-0 font-size-18">Ressources</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Ressources</li>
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
                        <h4 class="card-title">Ajouter une ressource</h4>
                    </div>
                    <form id="ressourceForm" class="needs-validation" novalidate action="{{ route('ressources.store') }}" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Nom de la ressource">

                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                            placeholder="Description de la ressource">{{ old('description') }}</textarea>

                                        @error('description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="prix" class="form-label">Prix</label>
                                        <input type="text" class="form-control @error('prix') is-invalid @enderror"
                                            value="{{ old('prix') }}" name="prix" id="prix"
                                            placeholder="Prix de la ressource">

                                        @error('prix')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="type" class="form-label">Type</label>
                                        <select class="form-control @error('type') is-invalid @enderror" name="type" id="type">
                                            <option value="">Choisir un type</option>
                                            <option value="financier">Financier</option>
                                            <option value="materiel">Matériel</option>
                                        </select>

                                        @error('type')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="formation_id" class="form-label">Formation</label>
                                        <select class="form-control @error('formation_id') is-invalid @enderror" name="formation_id" id="formation_id">
                                            <option value="">Choisir une formation</option>
                                            @foreach($formations as $formation)
                                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                            @endforeach
                                        </select>

                                        @error('formation_id')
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
                    </form> <!-- end form -->

                </div>

            </div>
            <div class="col-7">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des ressources</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="ressource-table" class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Description</th>
                                        <th>Prix</th>
                                        <th>Type</th>
                                        <th>Formation</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ressources as $key => $ressource)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $ressource->nom }}</td>
                                            <td>{{ mb_substr($ressource->description, 0, 30) . '...' }}</td>
                                            <td>{{ $ressource->prix }}</td>
                                            <td>{{ ucfirst($ressource->type) }}</td>
                                            <td>{{ $ressource->formation->nom }}</td>
                                            <td>
                                                <span class="d-flex justify-content-between">
                                                    <a href="{{ route('ressources.show', $ressource->id) }}"
                                                        class="btn btn-info btn-sm" title="Voir plus">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('ressources.edit', $ressource->id) }}"
                                                        class="btn btn-primary btn-sm" title="Modifier la ressource">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('ressources.destroy', $ressource->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i
                                                                class="fa fa-trash"></i></button>
                                                    </form>
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @endforelse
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

@section('scripts')
    <script>
        $('#ressource-table').DataTable({
            searching: false, // Désactiver la barre de recherche
            lengthChange: false,
            info: false,
            paging: false,
        });
    </script>
@endsection

