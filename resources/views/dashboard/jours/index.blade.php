@extends('dashboard.layouts.master')


@section('content')

    @section('title', 'UE')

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
                        <h4 class="mb-sm-0 font-size-18">Jours</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Jours</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4 class="card-title">Liste des Jours</h4>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table id="ue-table" class="text-center table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Ouvrable</th>
                                        <th>Heures D'Ouverture</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="ue-body">
                                    @foreach ($jours as $jour)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $jour->nom }}</td>
                                            <td class="text-center">{{ $jour->ouvrable ? 'OUI' : 'NON' }}</td>
                                            <td class="text-center">{{ $jour->ouvrable ? $jour->ouvert .' À '. $jour->fermer : 'Non Définis' }}</td>
                                            <td class=" text-center">
                                                @if($jour->ouvrable)
                                                    <form action="{{route('jours.store')}}" method="post"
                                                          class="d-inline">
                                                        <input type="hidden" value="{{$jour->id}}" name="jours_id"
                                                               id="">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-danger">Rendre
                                                            Non-Ouvrable
                                                        </button>
                                                    </form>
                                                    <button data-id="{{$jour->id}}" data-ouvert="{{$jour->ouvert}}"
                                                            data-fermer="{{$jour->fermer}}" type="button"
                                                            class="showModal btn btn-sm btn-success">Heures D'Ouverture
                                                    </button>
                                                @else
                                                    <button data-id="{{$jour->id}}" data-ouvert="{{$jour->ouvert}}"
                                                            data-fermer="{{$jour->fermer}}" type="button"
                                                            class="showModal btn btn-sm btn-primary">Rendre
                                                        Ouvrable
                                                    </button>

                                                @endif
                                            </td>

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>

                    </div>

                </div>
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    <div class="modal modal" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Heures D'Ouverture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{route('jours.store')}}" method="POST">
                        <div class="row">
                            <div class="col-4">
                                <p>Ouvert à :</p>
                            </div>
                            <div class="col-4">
                                <p>Fermer Dès :</p>
                            </div>

                        </div>
                        @csrf
                        <div class="row">
                            <input type="hidden" value="" name="jours_id" id="jour_id">
                            <input type="hidden" value="ouvrir" name="type">
                            <div class="col-4">
                                <input class="form-control" type="time" name="ouvert" id="ouvert">

                            </div>
                            <div class="col-4">
                                <input class="form-control" type="time" name="fermer" id="fermer">
                            </div>

                            <div class="col-4">
                                <button type="submit" class="btn btn-primary btn-sm">Enrégistrer</button>
                            </div>

                        </div>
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
            $('.showModal').on('click', function (e) {
                $('.modal').modal('show');
                $('#jour_id').val($(this).data('id'));
                $('#ouvert').val($(this).data('ouvert'));
                $('#fermer').val($(this).data('fermer'));

            })

            $('#ouvert').on('change', function (e) {
                $('#fermer').attr('min', $(this).val());
            });

        });

    </script>
@endsection

