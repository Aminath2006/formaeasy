@extends('dashboard.layouts.master')

@section('content')

@section('title', 'personnels')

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
                    <h4 class="mb-sm-0 font-size-18">Paiements Non Comfirmer</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Paiements</a></li>
                            <li class="breadcrumb-item active">Non Comfirmer</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <!-- end col -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des paiements</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="personnel-table" class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr class="text-center">
                                        <th>N°</th>
                                        <th>Emargement N°</th>
                                         <th>En Attente Depuis Le </th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($paiementsEnAttente == [])
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                        </tr>
                                    @else
                                        @foreach ($paiementsEnAttente as $paiement)
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $paiement->emargement->id }}</td>
                                                <td>
                                                   {{ $paiement->created_at }}
                                                </td>
                                                <td class="text-center" >
                                                    <span class="text-center">
                                                        <form action=""  method="post">
                                                            @csrf
                                                            <input type="hidden" name="paiement_id" value="{{$paiement->id}}">
                                                            <button type="submit" class="btn btn-primary btn-sm btn-info">Comfirmer</button>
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
                <!-- end cardaa -->
            </div> <!-- end col -->
            <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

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

