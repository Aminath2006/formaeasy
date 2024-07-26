@extends('dashboard.layouts.master')

@section('title', 'epreuve')

@section('content')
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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">epreuves</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">epreuves</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un epreuve</h4>
                        </div>
                        <form id="etudiantForm" class="needs-validation" novalidate action="{{ route('epreuves.store') }}"
                            enctype="multipart/form-data" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom</label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                value="{{ old('nom') }}" name="nom" id="nom"
                                                placeholder="Nom de l'epreuve">
                                            @error('nom')
                                                <div class="my-4">
                                                    <span class="alert alert-danger">{{ $message }}</span>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="file" class="form-label">Date Limite</label>
                                            <input type="date" min="{{ date('Y-m-d') }}" name="date_limite"
                                                @error('date_limite')is-invalid @enderror required class="form-control">
                                            @error('date_limite')
                                                <div class=" my-4 ">
                                                    <span class="alert alert-danger">{{ $message }}</span>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="cours" class="form-label">Cours</label>
                                            <select required class="form-select @error('cours') is-invalid @enderror"
                                                name="cours" id="cours">
                                                <option value="">Selectionner un cours</option>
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

                                    <div id="apercu">

                                    </div>

                                    <div class="d-flex ">
                                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                            <i class="fa fa-plus-circle"></i> Ajouter
                                        </button>
                                    </div>
                                </div> <!-- end container -->
                            </div>
                        </form>
                    </div>

                </div>
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">

                            <div class="row d-flex align-items-center justify-content-between">
                                <div class="col">
                                    <h4 class="card-title">Liste des épreuve</h4>
                                </div>


                                <div class="col">
                                    <form class=" app-search d-none d-lg-block">
                                        <div class="row">
                                            <div class="col-8">
                                                <div class="position-relative">
                                                    <input type="text" name="search"
                                                        @if (isset($q)) value = "{{ $q }}" @endif
                                                        class="form-control" placeholder="Search...">
                                                    <button class="btn btn-primary" name="sort" type="submit"><i
                                                            class="bx bx-search-alt align-middle"></i></button>
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="row d-flex align-items-center justify-content-between">
                                                    <div class="col-6">
                                                        <button class="btn btn-primary" title="Réinitialiser le Filtre"
                                                            type="submit" name="reset"><i class="fa fa-sync-alt">
                                                            </i></button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>



                            </div>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">
                                <table id="epreuve-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom de l'epreuve</th>
                                            <th>Cours</th>
                                            <th>Date d'ajout</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($epreuves->isEmpty())
                                            <tr>
                                                <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @else
                                            @foreach ($epreuves as $epreuve)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $epreuve->nom }}</td>
                                                    <td>{{ $epreuve->cours->nom }}</td>
                                                    <td>{{ $epreuve->date_limite }}</td>
                                                    <td class="d-flex flex-row">
                                                        @if ($epreuve->file)
                                                            <span class="d-flex justify-content-between">
                                                                <a target="blank"
                                                                    href="{{ '/storage/' . $epreuve->file }}"
                                                                    class="btn btn-info btn-sm" title="Voir plus">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </span>
                                                            <span class="d-flex justify-content-between mx-2">
                                                                <a download=""
                                                                    href="{{ '/storage/' . $epreuve->file }}"
                                                                    class="btn btn-light btn-sm"
                                                                    title="Télécharger le epreuve">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                            </span>
                                                        @else
                                                            Aucune Epreuve Uploader
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->

            </div> <!-- end row -->
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $('#epreuve-table').DataTable({

        });

        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('#cours').select2();
        });
    </script>


@endsection
