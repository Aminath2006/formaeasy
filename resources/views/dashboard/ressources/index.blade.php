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
                        <h4 class="mb-sm-0 font-size-18">Liste des dépenses</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dépenses</a></li>
                                <li class="breadcrumb-item active">Liste des dépenses </li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">

                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des dépenses</h4>
                        </div>
                        <div class="card-body">
                            <form method="get" class="formfilter" id="formfilter">
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label for="tab-formation_id" class="form-label">Formation <span class="text-danger">*</span></label>
                                        <select class="form-select" name="tab-formation_id" id="tab-formation_id">
                                            <option value="">Tout</option>
                                            @foreach($formations as $formation)
                                                <option value="{{ $formation->id }}" {{ request()->get('tab-formation_id') == $formation->id ? 'selected' : '' }}>
                                                    {{ $formation->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @can('filtre-par-personne-depense')
                                    <div class="col-md-4">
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
                                    <div class="col-md-4">
                                        <label for="nom">Nom dépense</label>
                                        <input type="text" class="form-control" name="nom" id="nom" value="{{ request()->get('nom') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="date_debut">Date début</label>
                                        <input type="date" class="form-control" name="date_debut" id="date_debut" value="{{ request()->get('date_debut') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="date_fin">Date fin</label>
                                        <input type="date" class="form-control" name="date_fin" id="date_fin" value="{{ request()->get('date_fin') }}">
                                    </div>
                                    <div class="col-4" style="margin-top: 27px">
                                        <button class="btn btn-primary" type="submit" name="filterd">
                                            <i class="fa fa-filter"></i>
                                            <span>Filtrer</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <div class=" mb-2 d-flex justify-content-between " >
                                <div class="">
                                    <a class="btn btn-info"
                                       title="Réinitialiser le Filtre" type="submit"
                                       href="{{ Route('ressources.index') }}" ><i class="fa fa-sync-alt"> </i>
                                        <span>Réinitialiser</span>
                                    </a>
                                </div>

                                <div class="">
                                    <form id="exportForm" action="{{ route('pdf-ressources') }}" method="get" >
                                        @csrf
                                        <input type="hidden" name="nom_input" id="nom_input">
                                        <input type="hidden" name="tab-formation_id_input" id="tab_formation_id_input">
                                        <input type="hidden" name="date_debut_input" id="date_debut_input">
                                        <input type="hidden" name="date_fin_input" id="date_fin_input">
                                        <input type="hidden" name="tab-personnel_id_input" id="tab-personnel_id_input">
                                        <button class="btn btn-light waves-effect waves-light "
                                                title="Exporter" type="submit" name="print" id="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>Exporter
                                        </button>
                                    </form>
                                </div>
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
                                            <td>{{ number_format( $ressource->prix, 0, ',', ' ') }}</td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @endforelse
                                    <tr>
                                        <td colspan="5" class="text-left">Total</td>
                                        <td  class="text-left">{{number_format($sommeTotal, 0, ',', ' ')}}</td>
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
        // $('#ressource-table').DataTable({
        //     searching: false, // Désactiver la barre de recherche
        //     lengthChange: false,
        //     info: false,
        //     paging: false,
        // });

        $('#exportForm').on('submit', function(event) {
            // Charger les valeurs des filtres dans les champs cachés
            $('#nom_input').val($('#nom').val());
            $('#tab_formation_id_input').val($('#tab-formation_id').val());
            $('#date_debut_input').val($('#date_debut').val());
            $('#date_fin_input').val($('#date_fin').val());
            $('#tab-personnel_id_input').val($('#tab-personnel_id').val());
        });

        $('#formfilter').on('submit', function(event) {
            let date_debut = $('#date_debut').val();
            let date_fin = $('#date_fin').val();

            if ((date_debut && !date_fin) || (date_fin && !date_debut)) {
                event.preventDefault();
                showNotification('error', 'Erreur',
                    'Veuillez remplir les deux dates ou ne pas remplir les deux dates');
            }
        });

        $('#date_debut').on('change', function(e) {
            $('#date_fin').attr('min', $(this).val());
        });

        $('#date_fin').on('change', function(e) {
            $('#date_debut').attr('max', $(this).val());
        });

    </script>
@endsection

