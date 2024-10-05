@extends('dashboard.layouts.master')

@section('title', 'Liste critere')

@section('content')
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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Critères de validation</h4>
{{--                        <div class="page-title-right">--}}
{{--                            <ol class="breadcrumb m-0">--}}
{{--                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                                <li class="breadcrumb-item active">Critère</li>--}}
{{--                            </ol>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4" >
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un critère de validation</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('critere-de-validation-formations.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="formations_id">Formation</label>
                                    <select class="form-select" id="formations_id" name="formations_id">
                                        <option value="">Sélectionner une formation</option>
                                        @foreach($formations as $formation)
                                            <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="moyenne">Moyenne </label>
                                    <input type="number" class="form-control" placeholder="Entrez la moyenne" id="moyenne" name="moyenne" required>
                                </div>
                                <div class="form-group">
                                    <label for="formulae">Pourcentage de validation</label>
                                    <input type="text" class="form-control" placeholder="Entrez le pourcentage de validation" id="formulae" name="formaule" required>
                                </div>

                                <div class="mt-2" >
                                    <button type="submit" class="btn btn-primary"> <i class="fa fa-plus-circle"></i>Ajouter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8" >
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Tableau des critères de validation</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered  ">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Formation</th>
                                        <th>Moyenne</th>
                                        <th>Pourcentage de validation</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse ($critereDeValidationFormations as $critere)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $critere->formations->nom }}</td>
                                            <td>{{ $critere->moyenne }}</td>
                                            <td>{{ $critere->formaule }}</td>
                                            <td>
                                                <a href="{{ route('critere-de-validation-formations.edit', $critere->id) }}" class="btn btn-info"><i class="fa fa-edit"></i></a>
                                                <form action="{{ route('critere-de-validation-formations.destroy', $critere->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce critère de validation ?')"><i
                                                            class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
