@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Emargements')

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
                    <h4 class="mb-sm-0 font-size-18">Emargements</h4>

{{--                    <div class="page-title-right">--}}
{{--                        <ol class="breadcrumb m-0">--}}
{{--                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                            <li class="breadcrumb-item active">Emargements</li>--}}
{{--                        </ol>--}}
{{--                    </div>--}}

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Mes Emargements</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-md-8">
                            <form action="" id="emargementForm" method="GET" class="row mb-3">
                                <div class="col-md-3">
                                    <label for="cours">Cours</label>
                                    <select class="form-select @error('cours') is-invalid @enderror" name="cours"
                                        id="cours">
                                        <option value="">Tous les Cours</option>
                                        @foreach ($cours as $cour)
                                            <option value="{{ $cour['id'] }}"
                                                @if ($current !== null) {{ $cour['id'] == $current['id'] ? 'selected' : '' }} @endif>
                                                {{ $cour['nom'] }} </option>
                                        @endforeach
                                    </select>
                                    @error('cours')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="date-debut">Date début</label>
                                    <input type="date" value="{{ old('date-debut', $_GET['date-debut'] ?? '') }}" class="form-control"
                                        name="date-debut" id="date-debut">
                                    @error('date-debut')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="date-fin">Date fin</label>
                                    <input class="form-control" value="{{ old('date-fin', $_GET['date-fin'] ?? '') }}" type="date"
                                        name="date-fin" id="date-fin">
                                    @error('date-fin')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-3" style="margin-top: 29px">
                                    <input type="hidden" name="filter">
                                    <button type="submit" class="btn-primary btn"><i
                                            class="fa fa-filter mx-1"></i>Filtrer
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table id="emargement-table" class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Cours</th>
                                        <th>Durée</th>
                                        <th>Jour</th>
{{--                                        <th>Paiement Comfirmer</th>--}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($emargements->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($emargements as $emargement)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $emargement->cours }} </td>
                                                <td>{{ $emargement->duration }}</td>
                                                <td>{{ $emargement->created_at }}</td>
{{--                                                <td class="text-center">--}}
{{--                                                    @if ($emargement->paid == 1)--}}
{{--                                                        @if ($emargement->paiement->status == 1)--}}
{{--                                                        <i class="fa fa-check-circle text-success"></i> <span class="text-success">Payé</span>--}}
{{--                                                        @else--}}
{{--                                                            <form action="{{ route('paiements.comfirmePaiements') }}"--}}
{{--                                                                method="post">--}}
{{--                                                                @csrf--}}
{{--                                                                <input type="hidden" name="paiement_id"--}}
{{--                                                                    value="{{ $emargement->paiement->id }}">--}}
{{--                                                                <button type="submit"--}}
{{--                                                                    class="btn btn-primary btn-sm btn-info">--}}
{{--                                                                    Comfirmer--}}
{{--                                                                </button>--}}
{{--                                                            </form>--}}
{{--                                                        @endif--}}
{{--                                                    @else--}}
{{--                                                        <i class="fa fa-times-circle text-danger"></i><span class="text-danger">Payé</span>--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            {{ $emargements->links() }}
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->

        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

<script src="dashboard/emargement/js/input-tel.js"></script>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#emargementForm').on('submit', function(e) { // Ajout de 'function(e)' manquant
            e.preventDefault(); // Empêcher la soumission par défaut du formulaire
            var dateDebut = $('#date-debut').val();
            var dateFin = $('#date-fin').val();

            // Validation des dates
            if (dateDebut !== '' || dateFin !== '') {
                if (dateDebut !== '' && dateFin !== '' && dateDebut > dateFin) {
                    showNotification('error', 'Erreur',
                        'La date de fin doit être supérieure à la date de début');
                } else if (dateDebut !== '' && dateFin === '') {
                    showNotification('error', 'Erreur', 'Veuillez entrer la date de fin');
                } else if (dateDebut === '' && dateFin !== '') {
                    showNotification('error', 'Erreur', 'Veuillez entrer la date de début');
                } else {
                    $('#emargementForm')[0]
                        .submit(); // Soumission du formulaire si toutes les conditions sont remplies
                }
            } else {
                $('#emargementForm')[0]
                    .submit(); // Soumission du formulaire si aucune date n'est saisie
            }
        });
    });
</script>

@endsection
