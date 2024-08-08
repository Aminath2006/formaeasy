@php
    use Carbon\Carbon;Carbon::setLocale('fr');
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
                                <li class="breadcrumb-item active">{{$personnel->nom . ' ' . $personnel->prenom}}</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <h6>Filtrer Par Cours</h6>
                    </div>
                    <div class="col-md-4">
                        <h6>Filtrer Par Periode: Date Début</h6>
                    </div>
                    <div class="col-md-4">
                        <h6>Filtrer Par Periode: Date Fin</h6>
                    </div>


                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <select required class="form-select @error('cours') is-invalid @enderror"
                                name="cours" id="cours">
                            <option value="">Selectionner un cours</option>
                            @foreach ($cours as $cour)
                                <option value="{{ $cour['id'] }}">{{ $cour['nom'] }}</option>
                            @endforeach
                        </select>
                        @error('cours')
                        <div class="my-4">
                            <span class="alert alert-danger">{{ $message }}</span>
                        </div>
                        @enderror
                    </div>
                    <div class="col-8">
                        <form action="{{route('paiements.filterByPeriode')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-5">
                                    <input type="date" required class="form-control" name="date-debut" id="date-debut">
                                    @error('date-debut')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-md-5">
                                    <input class="form-control" required type="date" name="date-fin" id="date-fin">
                                    @error('date-fin')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                                <input type="hidden" name="personnel_id" value="{{$personnel->id}}">
                                <div class="col-md-2">
                                    <button type="submit" class="btn-sm btn-primary btn">Filtrer</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row d-flex justify-content-between">
                                <div class="col-11">
                                    <h4 class="card-title">Liste des Emargements Non Payées</h4>
                                </div>
                                <div class="col">
                                    <button type="" id="select-all" class="btn btn-sm btn-primary ">Tout Sélectionner
                                    </button>
                                </div>

                            </div>
                        </div>
                        <div class=" card-body">
                            <div class="table-responsive">
                                <table id="emargement-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr class="text-center">
                                        <th>N°</th>
                                        <th>Sélectionner</th>
                                        <th>Cours</th>
                                        <th>Durée</th>
                                        <th>Jour</th>
                                        <th>Montant</th>
                                    </tr>
                                    </thead>
                                    <tbody id="emargement-body">

                                    @if ($emargements->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($emargements as $emargement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="text-center">
                                                    <input type="checkbox" data-montant="{{$emargement->montant}}"
                                                           class="form-check-input checked"
                                                           name="{{$emargement->id}}" id="checked-{{$emargement->id}}">
                                                </td>
                                                <td>{{ $emargement->formation_module_cours->cours->nom }} </td>
                                                <td>{{ $emargement->duration }}</td>
                                                <td>{{ $emargement->created_at }}</td>
                                                <td>{{$emargement->montant}}</td>

                                            </tr>
                                            @error('emargements_id')
                                            <div class=" my-4 ">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        @endforeach
                                    @endif
                                    </tbody>
                                    <tfoot>
                                    <tr class="text-center">
                                        <td colspan="2.5">
                                            <div class=""><h4>Somme Total</h4></div>
                                        </td>
                                        <td colspan="2.5">
                                            <div class=""><h4>Montant Sélectionner</h4></div>
                                        </td>
                                        <td rowspan="2" colspan="2">
                                            <form action="" method="post">
                                                @csrf
                                                <input type="hidden" name="emargements_id" id="list-checked" value="">
                                                <input type="hidden" name="montant" id="montant">
                                                <button type="submit" id="submit-btn" class="btn btn-primary btn-sm ">
                                                    Payer
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td colspan="2.5">
                                            <input type="hidden" id="somme-total" value="{{$somme_total}}">
                                            <div class=""><h6 id="montant-total">{{$somme_total}}</h6></div>
                                        </td>
                                        <td colspan="2.5">
                                            <div class=""><h6 id="montant-select">0</h6></div>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->

            </div>
                <!-- End Page-content -->

                @endsection

                @section('scripts')
                    <script>

                        $(document).ready(function () {
                            var somme_sellectionner = 0;
                            var montant_total = document.getElementById('somme-total').value;
                            let montant_selectionner = document.getElementById('montant-select');

                            function updateMontantSelectionner(somme_sellectionner) {
                                montant_selectionner.innerHTML = somme_sellectionner;
                            }

                            $('body').on('click', '.checked', function () {
                                if ($(this).is(':checked')) {
                                    somme_sellectionner += $(this).data('montant');
                                } else {
                                    somme_sellectionner -= $(this).data('montant');
                                }

                                updateMontantSelectionner(somme_sellectionner);
                            });

                            var buttons = document.getElementsByClassName('checked');

                            $('body').on('click', '#select-all', function () {

                                var i = 1;
                                while (i <= buttons.length) {
                                    buttons[i - 1].checked = true;

                                    i++;
                                }
                                somme_sellectionner = montant_total;
                                updateMontantSelectionner(somme_sellectionner)
                            })

                            $('#submit-btn').on('click', function (e) {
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

                            $('#cours').select2({
                                theme: "dark"
                            });

                            $('#cours').on('change', function () {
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
                                        personnel_id: "{{$personnel->id}}"
                                    },
                                    dataType: "json",
                                    success: function (response) {
                                        if (response.success) {
                                            $('#emargement-body').empty().append(response.html);
                                        } else {

                                        }
                                    },
                                    error: function (xhr, status, error) {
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

                            $('#date-debut').on('change', function () {
                                var dateDebut = $(this).val();
                                $('#date-fin').attr('min', dateDebut);
                                $('#date-fin').val(dateDebut);
                            });
                        });

                    </script>

@endsection

