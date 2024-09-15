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
                        <div class="row my-2">
                            <div class="col-md-4 my-md-2">
                                <label for="cours">Cours</label>
                                <select class="form-select @error('cours') is-invalid @enderror" name="cours"
                                    id="cours">
                                    <option value="all">Tous les cours</option>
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

                            <form action="{{ route('paiements.filterByPeriode') }}" method="POST"
                                class="col-md-8 my-md-2">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3 my-1">
                                        <label for="date-debut">Date début</label>
                                        <input type="date" class="form-control" name="date-debut" id="date-debut">
                                        @error('date-debut')
                                            <div class="my-2">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3 my-1">
                                        <label for="date-fin">Date fin</label>
                                        <input class="form-control" type="date" name="date-fin" id="date-fin">
                                        @error('date-fin')
                                            <div class="my-2">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <input type="hidden" name="personnel_id" value="{{ $personnel->id }}">
                                    <div class="col-md-3" style="margin-top: 32px">
                                        <button type="submit" class="btn-primary btn"> <i
                                                class="fa fa-filter mx-1"></i>Filtrer</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table id="emargement-table" class="table table-bordered align-middle mb-0">
                                <thead class="text-center">
                                    <tr>
                                        <th>N°</th>
                                        <th class="d-flex flex-row border-0 text-justify">
                                            <input type="checkbox" class="form-check-input mx-3" id="select-all">
                                            <label for="select-all">Cours</label>
                                        </th>
                                        <th>Durée</th>
                                        <th>Jour</th>
                                        <th>Montant</th>
                                    </tr>
                                </thead>
                                <tbody id="emargement-body">
                                    @if ($emargements->isEmpty())
                                        <tr>
                                            <td colspan="6" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($emargements as $emargement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="d-flex flex-row  border-0 text-justify">
                                                    <input type="checkbox" class="form-check-input mx-3 checked"
                                                    data-montant="{{ $emargement->montant }}"
                                                    name="{{ $emargement->id }}" id="select-all{{ $emargement->id }}">
                                                <label for="select-all{{ $emargement->id }}">{{ $emargement->formation_module_cours->cours->nom }}</label>
                                                </td>
                                                <td>{{ $emargement->duration }}</td>
                                                <td>{{ $emargement->created_at->format('d-m-Y') }}</td>
                                                <td>{{ $emargement->montant }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                                <tfoot class="text-center">
                                    <tr>
                                        <td colspan="2">
                                            <h4>Somme totale</h4> <span><input type="hidden" id="somme-total"
                                                    value="{{ $somme_total }}">
                                                <h6 id="montant-total">{{ $somme_total }}</h6> <span>FCFA</span>
                                            </span>
                                        </td>
                                        <td colspan="2">
                                            <h4>Montant sélectionné</h4>
                                            <h6 id="montant-select">0</h6><span>FCFA</span>
                                        </td>
                                        <td colspan="2">
                                            <form method="post">
                                                @csrf
                                                <input type="hidden" name="emargements_id" id="list-checked">
                                                <input type="hidden" name="montant" id="montant">
                                                <button type="submit" id="submit-btn" class="btn btn-primary">
                                                    <i class="fa fa-money-check mx-1"></i>Payer
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                </tfoot>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(document).ready(function() {
        var somme_sellectionner = 0;
        var montant_total = document.getElementById('somme-total').value;
        let montant_selectionner = document.getElementById('montant-select');
        let all_checked = true;

        function updateMontantSelectionner(somme_sellectionner) {
            montant_selectionner.innerHTML = somme_sellectionner;
        }

        $('body').on('click', '.checked', function() {
            if ($(this).is(':checked')) {
                somme_sellectionner += $(this).data('montant');
            } else {
                somme_sellectionner -= $(this).data('montant');
            }

            updateMontantSelectionner(somme_sellectionner);
        });

        var buttons = document.getElementsByClassName('checked');

        $('body').on('click', '#select-all', function() {

            var i = 1;
            if (all_checked) {
                while (i <= buttons.length) {
                    buttons[i - 1].checked = true;
                    i++;
                    all_checked = false;
                    somme_sellectionner = montant_total;
                }
            } else {
                while (i <= buttons.length) {
                    buttons[i - 1].checked = false;
                    i++;
                    all_checked = true;
                    somme_sellectionner = 0;

                }
            }

            updateMontantSelectionner(somme_sellectionner)
        })

        $('#submit-btn').on('click', function(e) {
            var i = 1;
            var checkeds = [];

            while (i <= buttons.length) {
                if (buttons[i - 1].checked) {
                    checkeds.push([buttons[i - 1].name]);
                }
                i++;
            }


            var input = document.getElementById('list-checked');
            input.value = checkeds;
        })

        // $('#cours').select2({
        //     theme: "dark"
        // });

        $('#cours').on('change', function() {
            let cours_id = $('#cours').val();
            if (cours_id) {
                filter(cours_id);
            } else {
                $('#epreuve-tbody').html('');
            }

        });


        function filter(cours_id) {
            $.ajax({
                url: "{{ route('paiements.filter') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    fmc_id: cours_id,
                    personnel_id: "{{ $personnel->id }}"
                },
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        $('#emargement-body').empty().append(response.html);
                        while (i <= buttons.length) {
                            buttons[i - 1].checked = true;
                            i++;
                        }
                    } else {

                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur lors de la sélection des cours:', error);
                }
            });
        }

        // Fonction pour obtenir la date actuelle au format YYYY-MM-DD
        function getFormattedDate(date) {
            var year = date.getFullYear();
            var month = (date.getMonth() + 1).toString().padStart(2, '0'); // Mois commence à 0
            var day = date.getDate().toString().padStart(2, '0');
            return year + '-' + month + '-' + day;
        }

        // Définir la date maximale pour #date-debut et #date-fin à aujourd'hui
        $('#date-debut').attr('max', getFormattedDate(new Date()));
        $('#date-fin').attr('max', getFormattedDate(new Date()));

        $('#date-debut').on('change', function() {
            var dateDebut = $(this).val();
            $('#date-fin').attr('min', dateDebut);
            $('#date-fin').val(dateDebut);
        });
    });
</script>
@endsection
