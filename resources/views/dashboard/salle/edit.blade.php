@extends('dashboard.layouts.master')

@section('title', 'Modifier la salle')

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

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Modifier la salle</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('salle.index') }}">salles</a></li>
                            <li class="breadcrumb-item active">Modifier la salle</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-5">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Modifier la salle</h4>
                    </div>
                    <form id="editClassForm" class="needs-validation" novalidate
                        action="{{ route('salle.update', $salle->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="container">
                                <div class="mb-2">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span> </label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                        value="{{ old('nom', $salle->nom) }}" name="nom" id="nom"
                                        placeholder="Nom de la salle">
                                    @error('nom')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-start">
                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                        <i class="fa fa-save"></i> Mettre à jour
                                    </button>
                                </div>
                            </div> <!-- end container -->
                        </div>
                    </form> <!-- end form -->
                </div>
            </div>
            <!-- end card -->
            <div class="col-7">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des salles</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="salle-table" class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                         <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($salles->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($salles as $salle)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $salle->nom }}</td>
                                                 <td>
                                                    <span class="d-flex flex-row">
                                                        {{-- <a href="{{ route('salle.show', $salle->id) }}"
                                                            class="btn btn-info btn-sm me-1" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a> --}}
                                                        <a href="{{ route('salle.edit', $salle->id) }}"
                                                            class="btn btn-primary btn-sm me-1" title="Modifier la salle">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('salle.destroy', $salle->id) }}"
                                                            method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm me-1"
                                                                title="Supprimer la salle">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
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
                <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end col -->
    </div> <!-- end row -->
</div> <!-- container-fluid -->
</div>
<!-- End Page-content -->
@endsection

@section('scripts')
    <script>
        $('#salle-table').DataTable({
            searching: false, // Désactiver la barre de recherche
            lengthChange: false,
            info: false,
            paging: false,
        });
    </script>
@endsection
