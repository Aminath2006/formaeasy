@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Éditer Personnel')

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Éditer Enseignant</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Éditer personnel</li>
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
                            <h4 class="card-title">Formulaire d'édition d'personnel</h4>
                        </div>
                        <div class="card-body">
                            <form id="enseignantForm" class="needs-validation" novalidate
                                  action="{{ route('personnels.update', $personnel->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                @include('dashboard.personnel.form')
                            </form>
                        </div>
                    </div>
                </div> <!-- end col -->
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des personnels</h4>
                        </div>
                        <div class="card-body">
                            <form class="app-search d-none d-lg-block">
                                <div class="row">
                                    <div class="col-9 row">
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
                                    <div class="col-3">
                                        <button class="btn btn-sm btn-light waves-effect waves-light me-2"
                                                title="Exporter" type="submit" name="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                            <span>Exporter</span>
                                        </button>

                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="personnel-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom complet</th>
                                            <th>Sexe</th>
                                             <th>Téléphone</th>
                                            <th>Adresse</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($personnels->isEmpty())
                                            <tr>
                                                <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @else
                                            @foreach ($personnels as $personnel)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
                                                    <td>
                                                        @if ($personnel->sexe == 'M')
                                                            Masculin
                                                        @else
                                                            Féminin
                                                        @endif
                                                    </td>
                                                     <td>{{ $personnel->phone }}</td>
                                                    <td>{{ $personnel->adresse }}</td>
                                                    <td>
                                                        <span class="d-flex ">
                                                            <a href="{{ route('personnels.show', $personnel->id) }}"
                                                                class="btn btn-info btn-sm ms-2" title="Voir plus">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('personnels.edit', $personnel->id) }}"
                                                                class="btn btn-primary btn-sm ms-2"
                                                                title="Modifier info. personnel">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <form
                                                                action="{{ route('personnels.destroy', $personnel->id) }}"
                                                                method="POST" class="d-inline ms-2">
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
    </div> <!-- page-content -->

@endsection
