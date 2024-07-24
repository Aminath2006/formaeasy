@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Formations')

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
                <div class="col-3">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter une formation</h4>
                        </div>
                        <form id="formationForm" class="needs-validation" novalidate
                              action="{{ route('formations.store') }}" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="mb-2">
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
                                    <div class="mb-2">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea type="text"
                                                  class="form-control @error('description') is-invalid @enderror"
                                                  value="{{ old('description') }}" name="description" id="description"
                                                  placeholder="Description de la formation">
                                        </textarea>
                                        @error('description')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-2">
                                        <label for="date_debut" class="form-label">Date de début</label>
                                        <input type="date"
                                               class="form-control @error('date_debut') is-invalid @enderror"
                                               value="{{ old('date_debut') }}" name="date_debut" id="date_debut">
                                        @error('date_debut')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="mb-2">
                                        <label for="date_fin" class="form-label">Date de fin</label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                               value="{{ old('date_fin') }}" name="date_fin" id="date_fin">
                                        @error('date_fin')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="d-flex flex-row  ">
                                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                                            <i class="fa fa-plus-circle"></i> Ajouter
                                        </button>
                                    </div>
                                </div> <!-- end container -->
                            </div>
                        </form> <!-- end form -->
                    </div>
                </div>

                <div class="col-9">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des formations</h4>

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
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Description</th>
                                        <th>Date de début</th>
                                        <th>Date de fin</th>
                                        <th>Module</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if ($formations->isEmpty())
                                        <tr>
                                            <td colspan="8" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($formations as $formation)
                                            <tr>
                                                <td>{{ $formation->id }}</td>
                                                <td>{{ $formation->nom }}</td>
                                                <td>{{ mb_substr($formation->description, 0, 25) . '...' }}</td>
                                                <td>{{ $formation->date_debut }}</td>
                                                <td>{{ $formation->date_fin }}</td>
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
                                                        <form
                                                            action="{{ route('formations.cloture', $formation->id) }}"
                                                            method="post">
                                                            @csrf
                                                            @method('POST')
                                                            <button type="submit"

                                                                    @if($formation->cloture == 0)
                                                                        title="Cloturer La Formation"
                                                                    class="btn  btn-sm btn-dark ">
                                                                <i class="fa fa-lock"></i>
                                                            @elseif($formation->cloture == 1)
                                                                    title="Ouvrir La Formation" class="btn  btn-sm
                                                                    btn-success ">

                                                                    <i class="fa fa-unlock"></i>
                                                                @endif

                                                                </button>
                                                        </form>
                                                    </span>

                                                </td>
                                                @if($formation->cloture == 1)
                                                    <td>
                                                        <form action="{{route('formations.rapport', $formation->id)}}"
                                                              method="post">
                                                            @csrf
                                                            <button class="btn btn-light waves-effect waves-light me-2"
                                                                    title="Exporter"
                                                                    type="submit"
                                                                    name="print">
                                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                @endif

                                            </tr>

                                        @endforeach
                                        {{ $formations->links() }}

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
