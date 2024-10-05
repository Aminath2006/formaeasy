@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'dépense Journalier')

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Dépenses Journalier</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Point de la journée</a></li>
                                <li class="breadcrumb-item active">Dépenses Journalier </li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des dépenses de la journée</h4>
                        </div>
                        <div class="card-body">
                            <form method="get" class="formfilter">
                                <div class="row mb-md-2">
                                    <div class="col-md-3">
                                        <label for="tab-formation_id" class="form-label">Formation <span class="text-danger">*</span></label>
                                        <select class="form-select" name="tab-formation_id" id="tab-formation_id">
                                            @foreach($formations as $formation)
                                                <option value="{{ $formation->id }}" {{ request()->get('tab-formation_id') == $formation->id ? 'selected' : '' }}>
                                                    {{ $formation->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @can('filtre-par-personne-depense')
                                        <div class="col-md-3">
                                            <label for="tab-personnel_id" class="form-label">Personnel</label>
                                            <select class="form-select" name="tab-personnel_id" id="tab-personnel_id">
                                                <option value="">Tout</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->personnel_id }}" {{ request()->get('tab-personnel_id') == $user->personnel_id ? 'selected' : '' }}>
                                                        {{ $user->name }} <!-- Afficher le nom de l'utilisateur -->
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endcan
                                    <div class="col-md-3">
                                        <label for="nom">Nom dépense</label>
                                        <input type="text" class="form-control" name="nom" id="nom" value="{{ request()->get('nom') }}">
                                    </div>

                                    <div class="col-3 btn-perso " style="margin-top: 27px">
                                        <button class="btn btn-primary" type="submit" name="filterd">
                                            <i class="fa fa-filter"></i>
                                            <span>Filtrer</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <div class="mb-2 mt-2">
                                <form id="exportForm" action="{{ route('pdf-point-journalier-depense') }}" method="get">
                                    @csrf
                                    <input type="hidden" name="nom_input" id="nom_input">
                                    <input type="hidden" name="tab-formation_id_input" id="tab_formation_id_input">
                                    <input type="hidden" name="tab-personnel_id_input" id="tab-personnel_id_input">
                                    <button class="btn btn-light waves-effect waves-light me-2"
                                            title="Exporter" type="submit" name="print" id="print">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>Exporter
                                    </button>
                                </form>
                            </div>
                            <div class="table-responsive">
                                <table id="ressource-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Description</th>

                                        <th>Date</th>
                                        <th>Formation</th>
                                        <th>Prix</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($ressources as $key => $ressource)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $ressource->nom }}</td>
                                            <td>{{ mb_substr($ressource->Description, 0, 30) . '...' }}</td>
                                            <td>{{ $ressource->created_at}}</td>
                                            <td>{{ $ressource->formation->nom }}</td>
                                            <td>{{  number_format( $ressource->prix, 0, ',', ' ') }}</td>

                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @endforelse

                                    <tr>
                                        <td colspan="5" class="text-left">Total</td>
                                        <td  class="text-left">{{ number_format($sommeTotal, 0, ',', ' ')}}</td>
                                    </tr>

                                    </tbody>
                                </table>
                                <div class="mt-2">
                                    {{ $ressources->links() }}
                                </div>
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

        $('#exportForm').on('submit', function(event) {
            // Charger les valeurs des filtres dans les champs cachés
            $('#nom_input').val($('#nom').val());
            $('#tab_formation_id_input').val($('#tab-formation_id').val());
            $('#tab-personnel_id_input').val($('#tab-personnel_id').val());

        });


    </script>
@endsection
