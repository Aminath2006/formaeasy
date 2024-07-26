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
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des épreuve</h4>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table id="epreuve-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom de l'epreuve</th>
                                            <th>Cours</th>
                                            <th>Date Limite</th>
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
                                                    <td class="d-flex justify-content-between">
                                                        @if ($epreuve->file)
                                                            <span class="d-flex justify-content-between">
                                                                <a target="blank" href="{{ '/storage/' . $epreuve->file }}"
                                                                    class="btn btn-info btn-sm" title="Voir plus">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </span>
                                                            <span class="d-flex justify-content-between">
                                                                <a download="" href="{{ '/storage/' . $epreuve->file }}"
                                                                    class="btn btn-light btn-sm"
                                                                    title="Télécharger le epreuve">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                            </span>
                                                            @else
                                                            <span class="d-flex justify-content-between">
                                                                <form action="" method="POST" enctype="multipart/form-data" class="d-flex justify-content-between">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input class="form-control" type="file" required name="file" >
                                                                    <input type="hidden" name="id" value="{{ $epreuve->id }}">
                                                                    <button class="btn btn-primary btn-sm" type="submit">Soumettre</button>
                                                                </form>
                                                            </span>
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
    </script>

@endsection
