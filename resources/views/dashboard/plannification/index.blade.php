@extends('dashboard.layouts.master')

@section('title', 'Plannification')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Plannifications</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Plannification</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Nouvelle Plannification</h4>
                        </div>
                        <form id="plannificationForm" class="needs-validation" novalidate
                            action="{{ route('plannification.store') }}" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="mb-3">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Nom de la plannification">
                                        @error('nom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_debut" class="form-label">Date de début</label>
                                        <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                            value="{{ old('date_debut') }}" name="date_debut" id="date_debut">
                                        @error('date_debut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_fin" class="form-label">Date de fin</label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                            value="{{ old('date_fin') }}" name="date_fin" id="date_fin">
                                        @error('date_fin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="formation_id" class="form-label">Formation</label>
                                        <select class="form-control @error('formation_id') is-invalid @enderror"
                                            name="formation_id" id="formation_id">
                                            <option value="">Sélectionner une formation</option>
                                            @foreach ($formations as $formation)
                                                <option value="{{ $formation->id }}"
                                                    {{ old('formation_id') == $formation->id ? 'selected' : '' }}>
                                                    {{ $formation->nom }}</option>
                                            @endforeach
                                        </select>
                                        @error('formation_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> <!-- end container -->
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </div>

                        </form> <!-- end form -->
                    </div>
                </div>
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des Plannifications</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom</th>
                                            <th>Date de début</th>
                                            <th>Date de fin</th>
                                            <th>Formation</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($plannifications->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($plannifications as $plannification)
                                            <tr>
                                                <td>{{ $plannification->id }}</td>
                                                <td>{{ $plannification->nom }}</td>
                                                <td>{{ $plannification->date_debut }}</td>
                                                <td>{{ $plannification->date_fin }}</td>
                                                <td>{{ $plannification->formation->nom }}</td>
                                                <td>
                                                    <a href="{{ route('plannification.show', $plannification->id) }}"
                                                        class="btn btn-info btn-sm" title="Voir">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('plannification.edit', $plannification->id) }}"
                                                        class="btn btn-primary btn-sm" title="Modifier">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form
                                                        action="{{ route('plannification.destroy', $plannification->id) }}"
                                                        method="post" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            title="Supprimer">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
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
            </div>
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

@endsection
