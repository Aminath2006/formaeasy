@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Associée cours à un personnel')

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
                    <h4 class="mb-sm-0 font-size-18">Associée cours à un personnel</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Cours</a></li>
                            <li class="breadcrumb-item active">Associée cours à un personnel</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Liste du personnel</h4>
                </div>
                <div class="card-body">
                    <form class="">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="app-search ">
                                    <div class="position-relative">
                                        <input type="text" name="search"
                                            @if (isset($q)) value = "{{ $q }}" @endif
                                            class="form-control" placeholder="Search...">
                                        <button class="btn btn-primary" name="sort" type="submit"><i
                                                class="bx bx-search-alt align-middle"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-6 mt-md-3   ">
                                <button class="btn btn-info   waves-effect waves-lightme-2"
                                    title="Réinitialiser le Filtre" type="submit" name="reset"><i
                                        class="fa fa-sync-alt"> </i>
                                    <span>Réinitialiser</span>
                                </button>
                            </div>

                            <div class="col-md-4 col-6 mt-md-3">
                                <div class="d-flex justify-content-end ">
                                    <button class="btn  btn-light waves-effect waves-light  " title="Exporter"
                                        type="submit" name="print">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                        <span>Exporter</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table id="personnel-table" class="table table-bordered align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom complet</th>
                                    <th>Sexe</th>
                                    <th>Téléphone</th>
                                    <th>Adresse</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($personnels->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                    </tr>
                                @else
                                    @foreach ($personnels as $personnel)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $personnel->nom }} {{ $personnel->prenom }}</td>
                                            <td>
                                                @if ($personnel->sexe == 'M')
                                                    Masculin
                                                @else
                                                    Féminin
                                                @endif
                                            </td>
                                            <td>{{ $personnel->phone }}</td>
                                            <td>{{ $personnel->adresse }}</td>
                                            <td>
                                                <span class="d-flex">
                                                    <a href="{{ route('personnels.show', $personnel->id) }}"
                                                        class="btn btn-info btn-sm ms-2" title="Voir plus">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                        {{ $personnels->links() }}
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
    $('#personnel-table').DataTable({
        searching: false, // Désactiver la barre de recherche
        lengthChange: false,
        info: false,
        paging: false,
    });
</script>
@endsection
