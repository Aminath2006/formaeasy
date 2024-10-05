@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'gestion  scolarité')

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
                        <h4 class="mb-sm-0 font-size-18">Gestion scolarité</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Gestion scolarité</a></li>
                                <li class="breadcrumb-item active">Liste des étudiants</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{--                <div class="row mb-2"> --}}
            {{--                    <div class="col-3"> --}}
            {{--                                <select id="formation-select" class="form-select"> --}}
            {{--                                    <option value="{{null}}">Sélectionner Une Formation</option> --}}
            {{--                                    @foreach ($formations as $formation) --}}
            {{--                                        <option value="{{$formation->id}}">{{$formation->nom}}</option> --}}
            {{--                                    @endforeach --}}
            {{--                                </select> --}}
            {{--                            </div> --}}
            {{--                            <div class="col-3"> --}}
            {{--                                <select id="module-select" class="form-select"> --}}
            {{--                                    <option value="{{null}}">Sélectionner Un Module</option> --}}
            {{--                                </select> --}}
            {{--                            </div> --}}
            {{--                </div> --}}
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Scolarité des élèves</h4>
                        </div>
                        <div class="card-body">

                          <div class="mb-5 mb-md-0 " >
                              <form class="app-search ">
                                  <div class="row d-flex justify-content-md-between ">
                                      <div class=" col-6 col-md-5">
                                          <div class="row ">
                                              <div class="position-relative col-12 col-md-8 ">
                                                  <input type="text" name="search"
                                                         @if (isset($q)) value = "{{ $q }}" @endif
                                                         class="form-control" placeholder="Search...">
                                                  <button class="btn btn-primary" name="sort" type="submit"><i
                                                          class="bx bx-search-alt align-middle"></i></button>
                                              </div>
                                              <div class=" d-none d-md-block col-md-3 ">
                                                  <button class="btn btn-primary"
                                                          title="Réinitialiser le Filtre" type="submit" name="reset">
                                                      <i class="fa fa-sync-alt me-2"></i>
                                                      Reinitialiser
                                                  </button>
                                              </div>
                                          </div>
                                      </div>
                                      <div class=" d-md-none col-6 col-md-3 ">
                                          <button class="btn btn-primary" title="Réinitialiser le Filtre"
                                                  type="submit" name="reset"><i class="fa fa-sync-alt me-2 ">
                                              </i>Reinitialiser
                                          </button>
                                      </div>
                                      <div class=" col-12 col-md-4 mt-2 mt-md-0 ">
                                          <button class="btn btn-light waves-effect waves-light" title="Exporter"
                                                  type="submit" name="print">
                                              <i class="bi bi-file-earmark-pdf-fill me-2"></i>Exporter
                                          </button>
                                      </div>
                                  </div>
                              </form>
                          </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0 compte-table">
                                    <thead>
                                    <tr>
                                        <th>Etudiants</th>
                                        <th>Scolarité Total</th>
                                        <th>Somme Payé</th>
                                        <th>Restante</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody id="details-body">
                                    @if (isset($details) && $details != [])
                                        @foreach ($details as $detail)
                                            <tr>
                                                <td>{{ $detail['etudiant'] }}</td>
                                                <td> {{ number_format($detail['total_scolarite'], 0, ',', ' ') }}</td>
                                                <td>{{ number_format($detail['total_payer'], 0, ',', ' ') }}</td>
                                                <td> {{ number_format($detail['total_restant'], 0, ',', ' ') }}</td>
                                                <td>
                                                    <span class=" ">
                                                        <a href="{{ route('get-comptabilite-etudiant', $detail['id']) }}"
                                                           class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center">Aucune Donnée</td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-2">
                                {{ $details->links() }}
                            </div><!-- end table-responsive-->
                        </div>

                    </div>

                </div>


            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>

@endsection


@section('scripts')
    <script>
        //   var table = $('.compte-table').DataTable();

        $(document).ready(function () {
            // Changement de la formation sélectionnée
            $('#formation-select').change(function () {
                var formation_id = $(this).val();
                var etudiants_id = $('#etudiants_id').val(); // Assurez-vous de récupérer la valeur ici
                if (formation_id) {
                    $.ajax({
                        url: "{{ route('get-modules-for-personnel', ':formation_id') }}".replace(
                            ':formation_id', formation_id),
                        type: "GET",
                        dataType: "json",
                        success: function (response) {
                            $('#module-select').empty();
                            $('#module-select').append(
                                '<option value="">Choisir un module</option>');
                            $.each(response.modules, function (key, module) {
                                $('#module-select').append('<option value="' + module
                                    .id + '">' + module.nom + '</option>');
                            });
                        },
                        error: function (xhr, status, error) {
                            console.error('Erreur lors de la récupération des modules:', error);
                        }
                    });
                    getcomptabiliterformation(formation_id, etudiants_id);
                }
            });
            $('#module-select').change(function () {
                var formation_id = $('#formation-select').val();
                var module_id = $(this).val();
                var etudiants_id = $('#etudiants_id').val(); // Assurez-vous de récupérer la valeur ici
                if (module_id && formation_id) {

                    getcomptabiliterformation(formation_id, etudiants_id, module_id);
                }
            });

            function getcomptabiliterformation(formation_id, etudiants_id, module_id = null) {
                $.ajax({
                    url: "{{ route('get-comptabiliter-details-formation') }}",
                    type: "POST",
                    data: {
                        'formation_id': formation_id,
                        'etudiants_id': etudiants_id,
                        '_token': '{{ csrf_token() }}',
                        'module_id': module_id
                    },
                    success: function (response) {
                        $('#details-body').empty();
                        $('#details-body').append(response.html);
                    },
                    error: function (xhr, status, error) {
                        console.error('Erreur lors de la récupération des modules:', error);
                    }
                });
            }

        });
    </script>
@endsection
