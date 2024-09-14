@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Étudiants')

    <div class="page-content">
        <div class="container-fluid">


            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Étudiants</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Étudiants</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des étudiants</h4>
                    </div>
                    <div class="card-body">

                        <div>
                            <form  method="GET">
                               @csrf
                                @method('GET')
                                <div class="row" >
                                    <div class="col-md-3" >
                                        <select id="formation-module-select" class="form-select" name="formation-module-select">
                                            <option value="">Tous les étudiants</option>
                                            @foreach ($formation_modules as $formation_module)
                                                <option value="{{ $formation_module->id }}"
                                                    {{ request('formation-module-select') == $formation_module->id ? 'selected' : '' }}>
                                                    {{ $formation_module->formation->nom . ' | ' . $formation_module->module->nom }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="col-md-2 mt-2 mt-md-0 " >
                                        <input type="text" name="search"
                                               value="{{ request('search') }}"
                                               class="form-control" placeholder="Search...">
                                    </div>
                                    <div class=" col-3 mt-2 mt-md-0 col-md-1" >
                                            <button class="btn btn-primary ml-2"
                                                    title="Filtre" type="submit" name="filtre">
                                                <i class="bx bx-filter-alt me-2"></i>Filtrer
                                            </button>
                                    </div>
                                    <div class=" mt-2 mt-md-0 col-4 col-md-2">
                                        <button class="btn btn-warning" title="Réinitialiser le Filtre"
                                                type="submit" name="reset">
                                            <i class="fa fa-sync-alt me-2"></i>Réinitialiser
                                        </button>
                                    </div>
                                    <div class=" mt-2 mt-md-0 col-3 col-md-4 d-flex justify-content-md-end" >

                                            <button class="btn btn-light waves-effect waves-light ml-2"
                                                    title="Exporter" type="submit" name="print">
                                                <i class="bi bi-file-earmark-pdf-fill me-2"></i>Exporter
                                            </button>

                                    </div>

                                </div>

                            </form>

                        </div>



                        <div class="table-responsive mt-2">
                            <table id="etudiant-table" class="table table-bordered align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom complet</th>
                                    <th>Sexe</th>
                                    <th>Téléphone</th>
                                    <th>Formation-Module</th>
                                    <th>Badge</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody id="etudiants_body">
                                @if ($etudiants->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                    </tr>
                                @else
                                    @foreach ($etudiants as $etudiant)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                                            <td>{{ $etudiant->sexe }}</td>
                                            <td>{{ $etudiant->telephone }}</td>
                                            <td>
                                                @foreach ($etudiant->formation_module as $formationModule)
                                                    {!! $formationModule->formation->nom . ' | ' . $formationModule->module->nom !!}
                                                    <br>
                                                @endforeach
                                            </td>
                                            <td>
                                                @if (!$etudiant->user)
                                                    <a href="{{ route('user.detail-etudiant', $etudiant->id) }}"
                                                       title="Ajouter un compte" class="btn btn-outline-light btn-sm">
                                                        <i class="fa fa-plus me-2"></i>Créer un compte à l'etudiant
                                                    </a>
                                                @elseif ($etudiant->formation_module->isEmpty())
                                                    <a href="{{ route('etudiants.show', $etudiant->id) }}"
                                                       title="Ajouter un module" class="btn btn-outline-light btn-sm">
                                                        <i class="fa fa-plus me-2"></i>Ajouter un module l'etudiant
                                                    </a>
                                                @else
                                                    <a href="{{ route('get-badge-etudiants', $etudiant->id) }}"
                                                       class="btn btn-light btn-sm" title="Générer le badge">
                                                        <i class="fa fa-sync me-2"></i>Générer badge
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="d-flex flex-row">
                                                    <a href="{{ route('etudiants.show', $etudiant->id) }}"
                                                       class="btn btn-info btn-sm me-1" title="Voir plus">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('etudiants.edit', $etudiant->id) }}"
                                                       class="btn btn-primary btn-sm mx-1"
                                                       title="Modifier info. étudiant">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('etudiants.destroy', $etudiant->id) }}"
                                                          method="POST" class="d-inline mx-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm "><i
                                                                class="fa fa-trash"></i> </button>
                                                    </form>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach

                                @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2">
                            {{ $etudiants->links() }}
                        </div><!-- end table-responsive-->
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        {{--$('#etudiant-table').DataTable({--}}
        {{--    searching: false, // Désactiver la barre de recherche--}}
        {{--    lengthChange: false,--}}
        {{--    info: false,--}}
        {{--    paging: false,--}}
        {{--});--}}

        {{--$('#formation-module-select').on('change', function() {--}}
        {{--    $.ajax({--}}
        {{--        type: "POST",--}}
        {{--        url: '{{ route('etudiant.filter_by_formation_module') }}',--}}
        {{--        data: {--}}
        {{--            '_token': '{{ csrf_token() }}',--}}
        {{--            'fm_id': $(this).val(),--}}
        {{--        },--}}
        {{--        success: function(response) {--}}
        {{--            if (response.success) {--}}
        {{--                $('#etudiants_body').empty()--}}
        {{--                $('#etudiants_body').html(response.html);--}}

        {{--            } else {--}}
        {{--                showNotification('error', 'Erreur', 'Erreur Lors Du Filtrage')--}}
        {{--            }--}}
        {{--        },--}}
        {{--        error: function(data) {--}}
        {{--            console.log('Error:', data);--}}
        {{--        }--}}
        {{--    });--}}

        {{--})--}}
    </script>
@endsection
