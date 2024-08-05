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
                                        <th>Cours</th>
                                        <th>Durée</th>
                                        <th>Jour</th>
                                        <th>Payé</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @if ($emargements->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($emargements as $emargement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $emargement->formation_module_cours->cours->nom }} </td>
                                                <td>{{ $emargement->duration }}</td>
                                                <td>{{ $emargement->created_at }}</td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="form-check-input checked"
                                                           name="{{$emargement->id}}" id="checked-{{$emargement->id}}">
                                                </td>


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
                                        <td rowspan="2">
                                            <form action="" method="post">
                                                @csrf
                                                <input type="hidden" name="emargements_id" id="list-checked" value="Z">
                                                <button type="submit" id="submit-btn" class="btn btn-primary btn-sm ">
                                                    Payer
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td colspan="2.5">
                                            <div class=""><h6>Somme Total</h6></div>
                                        </td>
                                        <td colspan="2.5">
                                            <div class=""><h6>Montant Sélectionner</h6></div>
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
                    var buttons = document.getElementsByClassName('checked');
                    $('#select-all').on('click', function (e) {

                        var i = 1;
                        while (i <= buttons.length) {
                            buttons[i - 1].checked = true;
                            i++;
                        }
                    })

                    $('#submit-btn').on('click', function (e) {
                        var i = 1;
                        var checkeds = [];

                        while (i <= buttons.length) {
                            if (buttons[i - 1].checked) {
                                console.log(buttons[i - 1].name);
                                checkeds.push([buttons[i - 1].name] ) ;
                            }
                            i++;
                        }
                        console.log(checkeds);
                        var  input = document.getElementById('list-checked');
                        input.value = checkeds ;
                        console.log(input.value);
                    })
                });
            </script>
@endsection

