    @extends('dashboard.layouts.master')

    @section('content')

    @section('title', 'Modifier une formation')

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Modifier une formation</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('formations.index') }}">Formations</a></li>
                                <li class="breadcrumb-item active">Modifier une formation</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Modifier une formation</h4>
                        </div>
                        <form id="formationForm" class="needs-validation" novalidate
                            action="{{ route('formations.update', $formation->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="container">
                                    <div class="mb-2">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom', $formation->nom) }}" name="nom" id="nom"
                                            placeholder="Nom de la formation">
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                            placeholder="Description de la formation">{{ old('description', $formation->description) }}</textarea>
                                        @error('description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-2">
                                        <label for="date_debut" class="form-label">Date de début</label>
                                        <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                            value="{{ old('date_debut', $formation->date_debut) }}" name="date_debut"
                                            id="date_debut">
                                        @error('date_debut')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-2">
                                        <label for="date_fin" class="form-label">Date de fin</label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                            value="{{ old('date_fin', $formation->date_fin) }}" name="date_fin"
                                            id="date_fin">
                                        @error('date_fin')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>


                                    <div class="mb-2">
                                        <label for="prix" class="form-label">Prix</label>
                                        <input type="text" class="form-control @error('prix') is-invalid @enderror"
                                            value="{{ old('prix', $formation->prix) }}" name="prix" id="prix"
                                            placeholder="Prix de la formation">
                                        @error('prix')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="d-flex flex-row align-items-center">
                                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                                            <i class="fa fa-save"></i> Mettre à jour
                                        </button>
                                    </div>
                                </div> <!-- end container -->
                            </div>
                        </form> <!-- end form -->
                    </div>
                </div> <!-- end col -->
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
