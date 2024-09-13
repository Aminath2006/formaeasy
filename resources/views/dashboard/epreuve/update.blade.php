@extends('dashboard.layouts.master')

@section('title', 'epreuve')

@section('content')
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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Epreuves</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Epreuves</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Modifier l'épreuve</h4>
                        </div>
                        <form id="etudiantForm" class="needs-validation" novalidate
                              action="{{ route('epreuves.edit', $epreuve->id) }}" enctype="multipart/form-data"
                              method="post">
                            @method('PATCH')
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                   value="{{ $epreuve->nom }}" name="nom" id="nom"
                                                   placeholder="Nom de l'épreuve">
                                            @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="file" class="form-label">Date Limite <span
                                                    class="text-danger">*</span> </label>
                                            <input type="date" min="{{ date('Y-m-d') }}"
                                                   value="{{ $epreuve->date_limite }}" name="date_limite"
                                                   @error('date_limite')is-invalid @enderror required
                                                   class="form-control">
                                            @error('date_limite')
                                            <div class=" my-4 ">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mt-2" >
                                        <label for="id_label_single">
                                            Cours (Cours lié à un professeur) <span class="text-danger">*</span> </label>
                                        <select id="cours" name="formation_module_cours_personnels_id"  class="js-exemple-theme-single  form-control @error('formation_module_cours_personnels_id') is-invalid @enderror "   >
                                            <option value="">Sélectionner un cours</option>
                                            @foreach ($cours as $cour)
                                                <option value="{{ $cour['id'] }}" {{ $epreuve->formation_module_cours_personnels_id == $cour['id'] ? 'selected' : '' }} >{{ $cour['nom'] }}</option>
                                            @endforeach
                                        </select>

                                        @error('formation_module_cours_personnels_id')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>

                                    <div id="apercu">

                                    </div>

                                    <div class="d-flex ">
                                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                            <i class="fa fa-save"></i> Metre à jour
                                        </button>
                                    </div>
                                </div> <!-- end container -->
                            </div>
                        </form>
                    </div>

                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des épreuves</h4>
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="row mb-2">
                                    <div class="col-md-6 ">
                                        <select required
                                                class=" js-exemple-theme-single form-control @error('cours') is-invalid @enderror"
                                                name="cours"
                                                id="coursfilter">
                                            <option value="all">Tout les cours</option>
                                            @foreach ($cours as $cour)
                                                <option value="{{ $cour['id'] }}">{{ $cour['nom'] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="alert alert-danger d-none" id="error-formation_id"></div>
                                    </div>
                                    <div class="col-md-2 ">
                                        <form action="{{route('epreuves.pdf')}}" method="post">
                                            <input type="hidden" name="fmcp" value="all" id="fmcp">
                                            @csrf
                                            <button id="pdf" class="btn btn-light waves-effect waves-light "
                                                    title="Exporter" type="submit" name="print">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                                <span>Exporter</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="epreuve-table" class="table table-bordered align-middle mb-0">
                                    <input type="hidden" id="epreuv" value="{{ json_encode($epreuves) }}">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom de l'épreuve</th>
                                        <th>Cours</th>
                                        <th>Date d'ajout</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody id="epreuve-tbody">
                                    @if ($epreuves->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($epreuves as $epreuve)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $epreuve->nom }}</td>
                                                <td>{{ $epreuve->cours }}</td>
                                                <td>{{ $epreuve->date_limite}}</td>
                                                <td class="d-flex">
                                                    @if ($epreuve->file)
                                                        <span class="d-flex  ms-2 justify-content-between">
                                                                <a target="blank"
                                                                   href="{{ '/storage/' . $epreuve->file }}"
                                                                   class="btn btn-info btn-sm" title="Voir plus">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </span>
                                                        <span class="d-flex ms-2 justify-content-between">
                                                                <a download=""
                                                                   href="{{ '/storage/' . $epreuve->file }}"
                                                                   class="btn btn-light btn-sm"
                                                                   title="Télécharger le fichier">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                            </span>
                                                    @endif
                                                    <span class="d-flex ml-2 ms-2 justify-content-between">
                                                            <a type="button"
                                                               href="{{ route('epreuves.edit', $epreuve->id) }}"
                                                               class="btn btn-primary btn-sm" title="Modifier">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                        </span>
                                                    @if (!$epreuve->file)
                                                        <span>
                                                                <form class="ms-2"
                                                                      onsubmit="return confirm('Voulez-vous Vraiment Supprimer Cette épreuve');"
                                                                      action="{{ route('epreuves.destroy', $epreuve->id) }}"
                                                                      method="post">
                                                                    @csrf
                                                                    <span class="d-flex justify-content-between">
                                                                        <button type="submit"
                                                                                class="btn btn-danger btn-sm"
                                                                                title="Supprimer l'épreuve">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </span>
                                                                </form>
                                                            </span>
                                                        @endif

                                                        </span>


                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>

                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                </div> <!-- end col -->

            </div> <!-- end row -->
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        var table = $('#epreuve-table').DataTable({});

        // In your Javascript (external .js resource or <script> tag)
        $(".js-exemple-theme-single").select2({
            thème: "dark"
        });


        $('#coursfilter').on('change', function () {
            let cours_id = $('#coursfilter').val();
            $('#fmcp').val(cours_id);

            if (cours_id) {
                $.ajax({
                    url: "{{ route('epreuve.getcours') }}",
                    type: "GET",
                    data: {
                        fmc_id: cours_id,
                        user_type: 'admin'
                    },
                    success: function (response) {
                        if (response.success) {
                            table.destroy();
                            $('#epreuve-table').html(response.html);
                            table = $('#epreuve-table').DataTable({});
                        } else {
                            $('#epreuve-tbody').html(
                                `<tr> <td colspan="7" class="text-center">Aucune donnée dans le tableau </td> </tr>`
                            );
                        }
                    },
                    error: function (xhr, status, error) {
                        $('#epreuve-tbody').html('');
                        console.error('Erreur lors de la recupération des epreuves :', error);
                    }
                });
            } else {
                $('#epreuve-tbody').html('');
            }

        });
    </script>
@endsection
