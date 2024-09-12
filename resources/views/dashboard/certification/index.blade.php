@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Formations')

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
                        <h4 class="mb-sm-0 font-size-18">Certifications</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Certification</li>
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
                            <h4 class="card-title">Liste Des Étudiants</h4>
                        </div>
                        <div class="card-body">
                            <form  method="GET" >
                                @csrf
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="formation-select">Formation</label>
                                                <select required class="form-control" id="formation-select"
                                                        name="formation-select">
                                                        <option value="">Sélectionner une formation</option>
                                                    @foreach($formations as $formation)
                                                        <option value="{{$formation->id}}">{{$formation->nom}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="module-select">Module</label>
                                                <select required class="form-control" id="module-select"
                                                        name="module-select">
                                                        <option value="">Sélectionner un module</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="">Nom</label>
                                                <input type="text" name="search" class="form-control"
                                                       placeholder="Search ..."
                                                       aria-label="Search Result">
                                            </div>
                                            <div class="col-md-2 mb-2 mt-2">
                                                <button class="btn btn-primary" name="btn-filter" title="Filtrer">Filtrer</button>
                                            </div>
                                        </div>

                            </form>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="etudiant-list">
                                    @if(isset($etudiants))
                                        @foreach($etudiants as  $etudiant)
                                            <tr>
                                                <td>{{$etudiant->nom}}</td>
                                                <td>{{$etudiant->prenom}}</td>
                                                <td>
                                                    <form action="{{route('certification.generate')}}" method="post">
                                                        @csrf
                                                        <input type="hidden" name="formation"
                                                               value="{{$curr_formation->id}}">
                                                        <input type="hidden" name="module" value="{{$curr_module->id}}">
                                                        <input type="hidden" name="etudiant" value="{{$etudiant->id}}">
                                                        <button title="Générer le certificat" class="btn-primary btn">
                                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3" >Aucune donnée disponible</td>
                                        </tr>

                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Charger les modules lorsque la formation est sélectionnée
            $('#formation-select').on('change', function () {
                let formationId = $(this).val();
                if (formationId) {
                    $.ajax({
                        type: 'GET',
                        url: '{{ route("get-ajax-modules-formation", ":id") }}'.replace(':id', formationId),
                        success: function (response) {
                            if (response.success) {
                                let moduleSelect = $('#module-select');
                                moduleSelect.empty().append('<option value="">Sélectionner un module</option>');
                                response.module.forEach(function (module) {
                                    moduleSelect.append('<option value="' + module.id + '">' + module.nom + '</option>');
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(error);
                        }
                    });
                } else {
                    $('#module-select').empty().append('<option value="">Sélectionner un module</option>');
                }
            });

            $(`#search-button`).on('click', function () {
                let search = $(`#search`).val();
                let formation = $(`#formation-select`).val();
                let module = $(`#module-select`).val();
                if (search) {
                    $.ajax({
                        type: 'POST',
                        url: '{{route('certification.search-etudiant-formation-module')}}',
                        data: {
                            'formation_id': formation,
                            'module_id': module,
                            'search': search,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            if (response.success) {
                                console.log(formation, search, module)

                                $(`#etudiant-list`).empty().append(response.html);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(error);
                        }
                    })
                }
            })

        });

    </script>
@endsection
