@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'liste paiement')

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
                        <h4 class="mb-sm-0 font-size-18">Liste Paiements</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Paiements</a></li>
                                <li class="breadcrumb-item active">Liste</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <!-- end col -->
                <div class="col-12">

                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-">
                                    <h4 class="card-title">Liste des paiements</h4>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="GET" id="FilterForm">
                                @csrf
                                <div class="row my-2">
                                    @can('filtre-par-personne-paiement')
                                        <div class="col-md-3">
                                            <label for="personne">Personnels</label>
                                            <select class="form-select" name="personne" id="personne">
                                                <option value="">Tous</option>
                                                @foreach ($personnels as $item)
                                                    <option value="{{ $item->id }}" {{ old('personne', $_GET['personne'] ?? '') == $item->id ? 'selected' : '' }}>
                                                        {{ $item->nom }} {{ $item->prenom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endcan

                                    <div class="col-md-3">
                                        <label for="etat">État</label>
                                        <select class="form-select" name="etat" id="etat">
                                            <option value="">Tous</option>
                                            <option value="1" {{ old('etat', $_GET['etat'] ?? '') == '1' ? 'selected' : '' }}>Payer</option>
                                            <option value="2" {{ old('etat', $_GET['etat'] ?? '') == '2' ? 'selected' : '' }}>Rejeter</option>
                                            <option value="0" {{ old('etat', $_GET['etat'] ?? '') == '0' ? 'selected' : '' }}>En attente</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 my-1">
                                        <label for="date-debut">Date début</label>
                                        <input type="date" class="form-control" name="date-debut" id="date-debut" value="{{ old('date-debut', $_GET['date-debut'] ?? '') }}">
                                        @error('date-debut')
                                        <div class="my-2">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 my-1">
                                        <label for="date-fin">Date fin</label>
                                        <input type="date" class="form-control" name="date-fin" id="date-fin" value="{{ old('date-fin', $_GET['date-fin'] ?? '') }}">
                                        @error('date-fin')
                                        <div class="my-2">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex flex-row mt-2">
                                    <div>
                                        <button type="submit" class="btn-primary btn" name="filtre">
                                            <i class="fa fa-filter mx-1"></i>Filtrer
                                        </button>
                                    </div>
                                    <div class="ms-2">
                                        <button type="submit" class="btn-info btn" name="reset">
                                            <i class="fa fa-sync-alt me-2"></i>Réinitialiser
                                        </button>
                                    </div>
                                </div>
                            </form>



                            <div class="table-responsive">
                                <table id="personnel-table" class=" text-center table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Personnel</th>
                                        <th>Nom</th>
                                        <th>date de paiement</th>
                                        <th>Status</th>
                                        <th>Total d'heure</th>
                                        <th>Montant</th>

                                    </tr>
                                    </thead>
                                    <tbody id="personnel-body">
                                    @if ($paiements == [])
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($paiements as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{  $item->personnel->nom }} {{  $item->personnel->prenom }} </td>
                                                <td>{{  $item->nom }} </td>
                                                <td>{{  $item->created_at }} </td>
                                                <td class="d-flex justify-content-around">
                                                    @if($item->rejeter == 1) <span class=" badge bg-success" >payer</span>
                                                    @elseif($item->rejeter == 0)
                                                        <span class="badge bg-info" >En attente de validation</span>
                                                    @elseif($item->rejeter == 2)
                                                        <span class=" badge bg-danger" >Rejeter</span>
                                                    @endif
                                                </td>

                                                <td>{{  $item->heureTotal }}</td>
                                                <td>{{ number_format( $item->montant, 0, ',', ' ') }}</td>

                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                    <tr>
                                        <td class="text-left" colspan="6" >Total</td>
                                        <td>{{number_format($totale, 0, ',', ' ')}}</td>
                                    </tr>
                                </table>
                            </div> <!-- end table-responsive-->
                            <div class="mt-2">
                                {{ $paiements->links() }}
                            </div><!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->
                <!-- end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        @endsection

        @section('scripts')
            <script>
                $('#personnel-table').DataTable({
                    searching: false, // Désactiver la barre de recherche
                    lengthChange: false,
                    info: false,
                    paging: false,
                });

                $('#FilterForm').on('submit', function(e) { // Ajout de 'function(e)' manquant
                   // Empêcher la soumission par défaut du formulaire
                    var dateDebut = $('#date-debut').val();
                    var dateFin = $('#date-fin').val();

                    // Validation des dates
                    if (dateDebut !== '' || dateFin !== '') {
                        if ( dateDebut !== '' && dateFin !== '' && dateDebut > dateFin) {
                            showNotification('error', 'Erreur',
                                'La date de fin doit être supérieure à la date de début');
                            e.preventDefault();
                        } else if (dateDebut !== '' && dateFin === '') {
                            showNotification('error', 'Erreur', 'Veuillez entrer la date de fin');
                            e.preventDefault();
                        } else if (dateDebut === '' && dateFin !== '') {
                            showNotification('error', 'Erreur', 'Veuillez entrer la date de début');
                            e.preventDefault();
                        }
                    }
                });
            </script>
@endsection
