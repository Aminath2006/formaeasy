@extends('dashboard.layouts.master')

@section('title', 'Fichier')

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
                        <h4 class="mb-sm-0 font-size-18">Fichiers</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Documents</a></li>
                                <li class="breadcrumb-item active">Fichiers</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un fichier</h4>
                        </div>
                        <form id="etudiantForm" class="needs-validation" novalidate action="{{ route('fichiers.store') }}"
                            enctype="multipart/form-data" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                value="{{ old('nom') }}" name="nom" id="nom"
                                                placeholder="Nom du fichier">
                                            @error('nom')
                                                <div class="my-4">
                                                    <span class="alert alert-danger">{{ $message }}</span>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="file" class="form-label">Fichier <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" accept=".pdf" name="file"
                                                @error('file')is-invalid @enderror required class="form-control">
                                            @error('file')
                                                <div class=" my-4 ">
                                                    <span class="alert alert-danger">{{ $message }}</span>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    {{--                                    <div class="row mb-1"> --}}
                                    {{--                                        <div class="col-md-12"> --}}
                                    {{--                                            <label for="cours" class="form-label">Cours <span class="text-danger" >*</span> </label> --}}
                                    {{--                                            <select required class="form-select @error('cours') is-invalid @enderror" name="cours" --}}
                                    {{--                                                id="cours"> --}}
                                    {{--                                                <option value="">Selectionner un cours</option> --}}
                                    {{--                                                @foreach ($cours as $cour) --}}
                                    {{--                                                    <option value="{{ $cour['id'] }}">{{ $cour['nom'] }}</option> --}}
                                    {{--                                                @endforeach --}}
                                    {{--                                            </select> --}}
                                    {{--                                            @error('cours') --}}
                                    {{--                                                <div class="my-4"> --}}
                                    {{--                                                    <span class="alert alert-danger">{{ $message }}</span> --}}
                                    {{--                                                </div> --}}
                                    {{--                                            @enderror --}}
                                    {{--                                        </div> --}}
                                    {{--                                    </div> --}}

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
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des fichers</h4>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table id="fichier-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom de l'fichier</th>

                                            <th>Date d'ajout</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($fichiers->isEmpty())
                                            <tr>
                                                <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @else
                                            @foreach ($fichiers as $fichier)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $fichier->nom }}</td>
                                                    <td>{{ $fichier->created_at->format('D, M Y') }}</td>
                                                    <td class="d-flex ">
                                                        <form action="{{ route('fichier.pdfs', $fichier->id) }}" method="GET">
                                                            <button type="submit" name="ViewBtn" class="btn btn-info btn-sm"
                                                                title="Voir plus">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                            <button type="submit" name="downloadBtn" class="btn btn-light btn-sm" title="Télécharger le fichier">
                                                                <i class="fa fa-download"></i>
                                                            </button>
                                                        </form>
                                                        <form class="ms-2"
                                                            onsubmit="return confirm('Voulez-vous Vraiment Supprimer Cette Formation');"
                                                            action="{{ route('fichiers.destroy', $fichier->id) }}"
                                                            method="post">
                                                            @method('DELETE')
                                                            @csrf
                                                            <span class="d-flex justify-content-between">
                                                                <button type="submit" class="btn btn-danger btn-sm"
                                                                    title="Supprimer l'épreuve">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </span>
                                                        </form>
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
        $('#fichier-table').DataTable({

        });
    </script>

@endsection
