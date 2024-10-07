@php
    use Carbon\Carbon;
    Carbon::setLocale('fr');
@endphp
@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'personnels')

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
                        <h4 class="mb-sm-0 font-size-18">Paiements</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Paiements</a></li>
                                <li class="breadcrumb-item ">Personnels</li>
                                <li class="breadcrumb-item active">{{ $personnel->nom . ' ' . $personnel->prenom }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            {{-- Emargements Table --}}
            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Liste des Emargements Non Payées</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="GET">
                                @csrf
                                <div class="row my-2">
                                    <div class="col-md-3">
                                        <label for="cours">Cours</label>
                                        <select class="form-select @error('cours') is-invalid @enderror" name="cours"
                                                id="cours">
                                            <option value="">Tous les cours</option>
                                            @foreach ($cours as $cour)
                                                <option value="{{ $cour['id'] }}">{{ $cour['nom'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('cours')
                                        <div class="my-2">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 ">
                                        <label for="date-debut">Date début</label>
                                        <input type="date" class="form-control" name="date-debut" id="date-debut">
                                        @error('date-debut')
                                        <div class="my-2">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3 ">
                                        <label for="date-fin">Date fin</label>
                                        <input class="form-control" type="date" name="date-fin" id="date-fin">
                                        @error('date-fin')
                                        <div class="my-2">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                    <input type="hidden" name="personnel_id" value="{{ $personnel->id }}">
                                    <div class="col-md-3" style="margin-top: 27px">
                                        <button type="submit" class="btn-primary btn" name="filtre" ><i
                                                class="fa fa-filter mx-1"></i>Filtrer
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div>
                            <input type="checkbox" class="form-check-input mx-3" id="select-all">
                            <label for="select-all">Tout sélectionner</label>
                        </div>
                        <div class="table-responsive">
                            <table id="emargement-table" class="table table-bordered align-middle mb-0">
                                <thead class="text-center">
                                <tr>
                                    <th>N°</th>
                                    <th class="d-flex flex-row border-0 text-justify">
                                        cours
                                    </th>
                                    <th>Durée</th>
                                    <th>Jour</th>

                                </tr>
                                </thead>
                                <tbody id="emargement-body">
                                @if ($emargements->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center">Aucune donnée dans le tableau</td>
                                    </tr>
                                @else
                                    @foreach ($emargements as $emargement)
                                        <tr class="text-center">
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="d-flex flex-row  border-0 text-justify">
                                                <input type="checkbox" class="form-check-input mx-3 checked checkbox-input "
                                                       data-montant="{{ $emargement->montant }}"
                                                       data-id="{{ $emargement->id }}"
                                                       >
                                                <label
                                                    for="select-all{{ $emargement->id }}">{{ $emargement->formation_module_cours->cours->nom }}</label>
                                            </td>
                                            <td>{{ $emargement->duration }}</td>
                                            <td>{{ $emargement->created_at->format('d-m-Y') }}</td>

                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                                <tfoot class="text-center">
                                <tr>
                                    <td colspan="2">
                                        <h4>Durée totale</h4> <span>
                                                <h6 id="duree-total">0</h6>
                                            </span>
                                    </td>
                                    <td colspan="2">
                                        <h4>Montant Totale</h4>
                                        <h6 id="montant-select">0</h6><span>FCFA</span>
                                    </td>
                                </tr>

                                </tfoot>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>

                    <form action="{{route('initier-paiement-personnel')}}" method="post" id="formPaiement"  onsubmit="return confirm('Voulez-vous vraiment initier ce paiement ?');">
                        @csrf
                        <input type="hidden" name="emargements" id="list-checked">
                        <input type="hidden" name="montantinput" id="montantinput">
                        <input type="hidden" name="duree-total-input" id="duree-total-input">
                        <input type="hidden" name="personnels_id" value="{{$personnel->id}}" >
                        <button type="submit" id="btn-payer" class="btn btn-primary">
                            <i class="fa fa-money-check mx-1"></i>Payer
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@section('scripts')
    <script>

        $(document).ready(function () {

            const hourlyRate = parseInt({{$tarifHoraire}}); // Taux horaire en FCFA
            let inputTabEmargement = [];
            let inputDurer = 0;
            let inputMontantTotale = 0;

            // Fonction pour convertir une durée en heures et minutes en minutes
            function durationToMinutes(duration) {
                const [hours, minutes] = duration.split(':').map(Number);
                return hours * 60 + minutes;
            }

            // Fonction pour convertir les minutes totales en heures
            function minutesToHours(minutes) {
                return minutes / 60;
            }

            // Fonction pour mettre à jour les informations basées sur les emargements sélectionnés
            function updateSelection() {
                let totalMinutes = 0;
                let totalHours = 0;
                let totalAmount = 0;
                let selectedIds = [];


                $('#emargement-body .checkbox-input:checked').each(function() {
                    const $row = $(this).closest('tr');
                    const duration = $row.find('td:nth-child(3)').text().trim();
                    const amount = parseFloat($(this).data('montant'));
                    const id = $(this).data('id');

                    totalMinutes += durationToMinutes(duration);
                    totalAmount += amount;
                    selectedIds.push(id);
                });
                let totaleHeurs = Math.floor(totalMinutes / 60);
                let remainingMinutes = totalMinutes % 60;

                let heures = `${String(totaleHeurs).padStart(2, '0')}:${String(remainingMinutes).padStart(2, '0')}`;

                // Convertir les minutes totales en heures
                totalHours = minutesToHours(totalMinutes);

                // Calculer le montant total basé sur le taux horaire
                const calculatedAmount = totalHours * hourlyRate;

                // Mise à jour du tableau HTML
                $('#duree-total').text(heures);
                $('#montant-select').text(calculatedAmount.toFixed(2));

                // Mise à jour des champs cachés dans le formulaire
                $('#list-checked').val(selectedIds.join(','));
                $('#montant').val(calculatedAmount.toFixed(2));

                inputTabEmargement = selectedIds;
                inputDurer = heures;
                inputMontantTotale = calculatedAmount.toFixed(2);

            }

            // Attacher la fonction d'événement pour les cases à cocher individuelles
            $('#emargement-body').on('change', '.checkbox-input', updateSelection);

            // Fonction pour sélectionner ou désélectionner toutes les cases à cocher
            function toggleAllCheckboxes(checked) {
                $('#emargement-body .checkbox-input').prop('checked', checked);
                updateSelection(); // Recalculer les totaux après modification
            }

            // Attacher la fonction d'événement pour la case à cocher "Tout sélectionner"
            $('#select-all').on('change', function() {
                toggleAllCheckboxes(this.checked);
            });

            $('#formPaiement').on('submit', function(e) {

                if (inputMontantTotale == 0 ){
                    showNotification('error', 'Erreur',
                        'Vous devez sélectionné au moin un émargement');
                    e.preventDefault();
                }
                // soumission formulaire
                $('#list-checked').val(JSON.stringify(inputTabEmargement));
                $('#montantinput').val(inputMontantTotale);
                $('#duree-total-input').val(inputDurer);

            })

            // Initialisation du montant total et de la durée totale
            updateSelection();

        });
    </script>
@endsection
