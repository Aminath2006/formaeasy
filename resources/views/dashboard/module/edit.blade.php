@extends('dashboard.layouts.master')

@section('tilte', 'Modifier un module')

@section('content')
    <div class="page-content">
        <div class="container-fluid">
    <!-- start page title -->

    <div class="row "  >
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Modules</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                        <li class="breadcrumb-item active">Modules</li>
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
                    <h4 class="card-title">Modifier un module</h4>
                </div>
                <form id="moduleForm" class="needs-validation" novalidate
                      action="{{ route('modules.update', $module->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="container">
                            <div class="row mb-2">
                                <label for="nom" class="form-label">Nom </label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                       value="{{ old('nom', $module->nom) }}" name="nom" id="nom"
                                       placeholder="Nom du module">
                                @error('nom')
                                <div class="my-4">
                                    <span class="alert alert-danger">{{ $message }}</span>
                                </div>
                                @enderror
                            </div>
                            <div class="row mb-2">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          name="description" id="description"
                                          placeholder="Description du module">{{ old('description', $module->description) }}</textarea>
                                @error('description')
                                <div class="my-4">
                                    <span class="alert alert-danger">{{ $message }}</span>
                                </div>
                                @enderror
                            </div>
                            <div class="row mb-1">
                                <div class="col-md-12">
                                    <label for="prix" class="form-label">Prix</label>
                                    <input type="text" class="form-control @error('prix') is-invalid @enderror"
                                        value="{{ old('prix') }}" name="prix" id="prix"
                                        placeholder="Prix du module">

                                    @error('prix')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div> <!-- end container -->
                    </div>
                    <div class="card-footer d-flex flex-row ">

                        <button class="btn btn-primary waves-effect waves-light me-2" type="submit">
                            <i class="fa fa-save"></i>
                            Enregistrer
                        </button>
                        <button class="btn btn-danger waves-effect waves-light " type="reset">
                            <i class="fa fa-recycle"></i>
                            Réinitialiser
                        </button>
                    </div>
                </form> <!-- end form -->
            </div>
        </div>
        <div class="col-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Liste des modules</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">

                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>Nom</th>
                                <th>Détails</th>
                                <th>Prix</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($modules as $key => $module)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $module->nom }}</td>
                                    <td>{{ mb_substr($module->description, 0, 30) . '...' }}</td>
                                    <td>{{ $module->prix }}</td>
                                    <td>
                                            <span class="d-flex justify-content-between">
                                                <a href="{{ route('modules.show', $module->id) }}"
                                                   class="btn btn-info btn-sm" title="Voir plus">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('modules.edit', $module->id) }}"
                                                   class="btn btn-primary btn-sm" title="Modifier le module">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('modules.destroy', $module->id) }}"
                                                      method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i
                                                            class="fa fa-trash"></i></button>
                                                </form>
                                            </span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->
                </div>
            </div>
            <!-- end cardaa -->
        </div>

    </div>
        </div>

    </div>

@endsection
