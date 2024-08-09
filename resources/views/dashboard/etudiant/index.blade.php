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
                    <div class="row d-flex align-items-center justify-content-between">
                        <form class="app-search d-none d-lg-block">
                            <div class="row d-flex ">
                                <div class="col-4"></div>
                                <div class="col-6">
                                    <h6>Filtrer Par Formation Module</h6>
                                </div>
                                <div class="col-4"></div>

                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="row">
                                        <div class="row">
                                            <div class="col-8">
                                                <div class="position-relative">
                                                    <input type="text" name="search"
                                                           @if (isset($q)) value = "{{ $q }}" @endif
                                                           class="form-control" placeholder="Search...">
                                                    <button class="btn btn-primary" name="sort"
                                                            type="submit"><i
                                                            class="bx bx-search-alt align-middle"></i></button>
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="row d-flex align-items-center justify-content-between">
                                                    <div class="col-6">
                                                        <button class="btn btn-primary"
                                                                title="Réinitialiser le Filtre" type="submit"
                                                                name="reset"><i class="fa fa-sync-alt">
                                                            </i></button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <select id="formation-module-select" class="form-select">
                                        <option value="all">Toutes Les Formations Module</option>
                                        @foreach($formation_modules as $formation_module)
                                            <option
                                                value="{{$formation_module->id}}">{{$formation_module->formation->nom .'-'. $formation_module->module->nom}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-light waves-effect waves-light me-2" title="Exporter"
                                            type="submit" name="print">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                    </button>
                                </div>

                            </div>
                        </form>


                    </div>

                    <div class="table-responsive">
                        <table id="etudiant-table" class="table table-bordered align-middle mb-0">

                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>Nom complet</th>
                                <th>Sexe</th>
                                <th>Téléphone</th>
                                <th>Formation-Module</th>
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
                                            @foreach($etudiant->formation_module as $formationModule)
                                                {!! $formationModule->formation->nom . '-' . $formationModule->module->nom !!}
                                                <br>
                                            @endforeach
                                        </td>
                                        <td>
                                                    <span class="d-flex justify-content-between">
                                                        <a href="{{ route('etudiants.show', $etudiant->id) }}"
                                                           class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('etudiants.edit', $etudiant->id) }}"
                                                           class="btn btn-primary btn-sm"
                                                           title="Modifier info. étudiant">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('etudiants.destroy', $etudiant->id) }}"
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"><i
                                                                    class="fa fa-trash"></i> </button>
                                                        </form>
                                                    </span>
                                        </td>
                                    </tr>
                                @endforeach
                                {{ $etudiants->links() }}
                            @endif
                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->
                </div>
            </div>
            <!-- end cardaa -->
        </div> <!-- end col -->
    </div>
</div>
@endsection
@section('scripts')
<script>
    $('#etudiant-table').DataTable({
        searching: false, // Désactiver la barre de recherche
        lengthChange: false,
        info: false,
        paging: false,
    });

    $('#formation-module-select').on('change', function () {
        $.ajax({
            type: "POST",
            url: '{{route('etudiant.filter_by_formation_module')}}',
            data: {
                '_token': '{{csrf_token()}}',
                'fm_id': $(this).val(),
            },
            success: function (response) {
                if (response.success) {
                    $('#etudiants_body').empty().append(response.html);
                    showNotification('success', 'Succès', 'Filtrage Effectué Avec Succès')

                } else {
                    showNotification('error', 'Erreur', 'Erreur Lors Du Filtrage')

                }
            },
            error: function (data) {
                console.log('Error:', data);
            }
        });

    })
</script>
@endsection
