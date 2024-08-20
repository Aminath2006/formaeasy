@extends('dashboard.layouts.master')

@section('style')
    <style>
        .select2-container {
            z-index: 99999; /* Assurez-vous que Select2 est au-dessus du modal */
            width: 100% !important; /* Forcer la largeur à 100% */
        }

        .select2-dropdown {
            z-index: 99999;
        }

        .select2-selection--single {
            height: calc(1.5em + 0.75rem + 2px) !important; /* Ajuste la hauteur pour correspondre aux autres champs de formulaire */
            line-height: 1.5 !important;
        }

        .select2-container--dark .select2-selection--single {
            background-color: #333;
            border: 1px solid #444;
            color: #fff;
        }

        .select2-container--dark .select2-dropdown {
            background-color: #333;
            border: 1px solid #444;
            color: #fff;
        }

        .select2-container--dark .select2-results__option {
            background-color: #333;
            color: #fff;
        }

        .select2-container--dark .select2-results__option--highlighted {
            background-color: #444;
        }
    </style>
@endsection
@section('content')

    @section('title', 'Emargements')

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
                        <h4 class="mb-sm-0 font-size-18">Emargements</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Emargements</li>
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
                                <div class="col-5">
                                    <h4 class="card-title">Liste des Emargements</h4>
                                </div>
                                <div class="col-md-4">
                                    <select required class="form-select @error('cours') is-invalid @enderror"
                                            name="cours-select" id="cours-select">
                                        <option value="all">Tous Les Cours</option>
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
                                <div class="col-1">
                                    <button data-bs-toggle="modal"
                                            data-bs-target="#staticBackdrop" class="btn btn-sm btn-primary btn-success">
                                        <i class="fa fa-plus-square"></i>
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="emargement-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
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
                                                <td>{{ $emargement->cours }} </td>
                                                <td>{{ $emargement->duration }}</td>
                                                <td>{{ $emargement->created_at }}</td>
                                                <td>@if($emargement->paid == 1)
                                                        @if($emargement->paiement->status == 1)
                                                            <i class="bi bi-check text-success fs-3"></i>
                                                        @else
                                                            <form action="{{route('paiements.comfirmePaiements')}}" method="post">
                                                                @csrf
                                                                <input type="hidden" name="paiement_id"
                                                                       value="{{$emargement->paiement->id}}">
                                                                <button type="submit"
                                                                        class="btn btn-primary btn-sm btn-info">
                                                                    Comfirmer
                                                                </button>
                                                            </form>
                                                        @endif

                                                    @else
                                                        <i class="bi bi-x text-danger fs-3"></i>
                                                    @endif</td>

                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                                {{$emargements->links()}}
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

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Ajouter Un Emargement </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="loader-container">
                    </div>
                    <form id="emargementForm" class="needs-validation" novalidate
                          action="{{ route('emargements.store') }}"
                          enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="card-body">

                            <div class="row mb-1">
                                <div class="col-md-12">
                                    <label for="cours" class="form-label">Cours</label>
                                    <select required class="form-select @error('cours') is-invalid @enderror"
                                            name="cours"
                                            id="cours">
                                        <option value="">Sélectionner un cours</option>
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
                            </div>

                            <div class="row mb-1">
                                <div class="col-md-12">
                                    <label for="duration" class="form-label">Durée (hh:mm)</label>
                                    <input type="text" pattern="^([0-9]{1,2}):([0-9]{2})$" required
                                           class="form-control @error('duration') is-invalid @enderror"
                                           name="duration" id="duration" placeholder="hh:mm">
                                    @error('duration')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex ">
                                <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                    <i class="fa fa-plus-circle"></i> Ajouter
                                </button>
                            </div>
                        </div> <!-- end container -->
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('#cours').select2({
                theme: "dark",
                dropdownParent: $('#emargementForm').closest('.modal')
            });
            $('#cours-select').select2({
                theme: "dark",
            });

            $('#exampleModal').on('shown.bs.modal', function () {
                $('#cours').select2({
                    theme: "dark",
                    dropdownParent: $('#emargementForm').closest('.modal')
                });
            });
            $('.select2-selection--single').required = true;
        });
    </script>

    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function () {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }

                        form.classList.add('was-validated')
                    }, false)
                })
        })()


        $('#cours-select').on('change', function () {
            let cours_id = $(this).val();
            if (cours_id) {
                filter(cours_id);
            } else {
                $('#epreuve-tbody').html('');
            }

        });


        function filter(cours_id) {
            $.ajax({
                url: "{{ route('emargements.filter') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    fmc_id: cours_id,
                    personnel_id: "{{$personnel->id}}"
                },
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        $('#emargement-table').empty().append(response.html);

                    } else {

                    }
                },
                error: function (xhr, status, error) {
                    console.error('Erreur lors de la sélection des cours:', error);
                }
            });
        }
    </script>

@endsection
