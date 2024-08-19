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
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Modifier une formation</h4>
                        </div>
                        <form id="formationForm" class="needs-validation" novalidate
                            action="{{ route('formations.update', $formation->id) }}" method="post" >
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
                                        <textarea class="form-control @error('Description') is-invalid @enderror" name="Description" id="description"
                                            placeholder="Description de la formation">{{ old('Description', $formation->Description) }}</textarea>
                                        @error('Description')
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
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des formations</h4>

                    </div>

                    <div class="card-body">
                        <div class="row d-flex align-items-center justify-content-between">
                            <form class="app-search d-none d-lg-block">

                                <div class="row">
                                    <div class="col-7">
                                        <div class="row">


                                            <div class="row">
                                                <div class="col-8">
                                                    <div class="position-relative">
                                                        <input type="text" name="search"
                                                            @if (isset($q)) value = "{{ $q }}" @endif
                                                            class="form-control" placeholder="Search...">
                                                        <button class="btn btn-primary" name="sort" type="submit"><i
                                                                class="bx bx-search-alt align-middle"></i></button>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="row d-flex align-items-center justify-content-between">
                                                        <div class="col-6">
                                                            <button
                                                                class="btn btn-primary btn btn-sm  waves-effect waves-lightme-2"
                                                                title="Réinitialiser le Filtre" type="submit"
                                                                name="reset"><i class="fa fa-sync-alt"> </i>
                                                                <span>Réinitialiser</span>
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <button class="btn btn-sm btn-light waves-effect waves-light me-2"
                                            title="Exporter" type="submit" name="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                            <span>Exporter</span>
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
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{ $formation->nom }}</td>
                                                <td>{{ $formation->date_debut }}</td>
                                                <td>{{ $formation->date_fin }}</td>
                                                <td class="w-25">
                                                    @if ($formation->modules->isEmpty())
                                                        <span class="badge bg-secondary">Aucun module associé à la
                                                            formation</span>
                                                    @else
                                                        @foreach ($formation->modules as $module)
                                                            <span class="badge bg-info">{{ $module->nom }}</span>
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="d-flex">
                                                        <a href="{{ route('formations.show', $formation->id) }}"
                                                            class="btn btn-info btn-sm " title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                         @if($formation->cloture == 0)
                                                        <a href="{{ route('formations.edit', $formation->id) }}"
                                                            class="btn btn-primary btn-sm ms-2"
                                                            title="Modifier la formation">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form
                                                            action="{{ route('formations.destroy', $formation->id) }}"
                                                            method="post" class="ms-2" onsubmit="return confirm('Voulez-vous Vraiment Supprimer Cette Formation');" >
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                title="Supprimer la formation" >
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                        @endif
                                                        <form
                                                            action="{{ route('formations.cloture', $formation->id) }}"
                                                            method="post" class="ms-2">
                                                            @csrf
                                                            @method('POST')
                                                            <button type="submit"
                                                                @if ($formation->cloture == 0) title="Cloturer La Formation"
                                                                    class="btn  btn-sm btn-dark">
                                                                <i class="fa fa-lock"></i>

                                                            @elseif($formation->cloture == 1)
                                                                    title="Ouvrir La Formation" class="btn  btn-sm
                                                                    btn-success ">

                                                                    <i class="fa fa-unlock"></i>

                                                                @endif
                                                                </button>
                                                        </form>

                                                            @if($formation->cloture == 1)
                                                            <form
                                                                action="{{ route('formations.rapport', $formation->id) }}"
                                                                method="post" class="ms-2">
                                                            @csrf
                                                            <button class="btn btn-sm btn-light waves-effect waves-light me-2"
                                                                    title="Voir le rapport" type="submit"
                                                                    name="print">
                                                                <i class="fa fa-file-alt"></i>
                                                            </button>
                                                        </form>
                                                        @endif
                                                    </span>

                                                </td>

                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>

                            </table>
                             <div class="mt-2">
                                {{ $formations->links() }}
                            </div>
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
