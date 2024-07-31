@extends('dashboard.layouts.master')

@section('title', 'Détails de L\'UE')

@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- Start Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Détails de L'UE</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('ue.index') }}">UEs</a></li>
                                <li class="breadcrumb-item active">Détails</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Page Title -->

            <div class="row">
                <!-- UE Details Card -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title my-2">UE: {{ $ue->nom }}</h4>
                        </div>
                        <input type="hidden" name="ue_id" id="ue_id" value="{{ $ue->id }}">
                    </div>
                </div>

                <!-- Add Course to UE Card -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-body d-flex justify-content-between">
                            <div class="me-2">
                                 <select required class="form-select @error('cours') is-invalid @enderror" name="cours"
                                    id="cours">
                                    <option value="">Sélectionner un cours à ajouter à l'UE</option>
                                    @foreach ($cours as $cour)
                                        <option value="{{ $cour['id'] }}">{{ $cour['nom'] }}</option>
                                    @endforeach
                                </select>
                                @error('cours')
                                    <div class="my-1">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            <div class="d-flex align-items-end">
                                <button id="addFormBtn" type="button" class="btn btn-primary">Ajouter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- End Add Course to UE -->

            <!-- Start Added Courses Table -->
            <div class="row d-flex justify-content-between mt-4">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Cours ajoutés à l'UE <span id="formation-name"></span></h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Formations</th>
                                            <th>Modules</th>
                                            <th>Cours</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cours-list">
                                        @foreach ($tables as $table)
                                            <tr>
                                                <td>{{ $table['formation'] }}</td>
                                                <td>{{ $table['module'] }}</td>
                                                <td>{{ $table['cours'] }}</td>
                                                <td class="text-center">
                                                    <button data-id="{{ $table['id'] }}" title="Retirer ce cours de l'UE"
                                                        class="deleteFormBtn btn btn-danger btn-sm">
                                                        <i class="fa fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- End Table Responsive -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Added Courses Table -->

        </div> <!-- End container-fluid -->
    </div>
    <!-- End Page-content -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {

            function addOrDeleteCoursFromUE(fmc_id) {
                let ue_id = $('#ue_id').val();
                $.ajax({
                    type: 'POST',
                    url: '{{ route('ue.addCoursUE') }}',
                    data: {
                        'ue_id': ue_id,
                        'fmc_id': fmc_id,
                        '_token': '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                            setTimeout(function() {
                                    Toastify({
                                        text: response.message,
                                        duration: 3000,
                                        close: true,
                                        backgroundColor: "green",
                                    }).showToast();
                                },
                                5000
                            ); // Afficher après 1 seconde pour donner le temps à la page de se recharger
                        } else {
                            Toastify({
                                text: response.message,
                                duration: 3000,
                                close: true,
                                backgroundColor: "red",
                            }).showToast();
                        }
                    }
                });
            }

            $('#addFormBtn').on('click', function() {
                let fmc_id = $('#cours').val();
                if (fmc_id) {
                    addOrDeleteCoursFromUE(fmc_id);
                }
            });

            $('.deleteFormBtn').on('click', function() {
                let fmc_id = $(this).data('id');
                addOrDeleteCoursFromUE(fmc_id);
            });

        });
    </script>
@endsection
