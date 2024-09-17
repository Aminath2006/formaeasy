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
                    <h4 class="mb-sm-0 font-size-18">Paiements En Attente</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Paiements</a></li>
                            <li class="breadcrumb-item active">En  Attente</li>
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
                                    <tr class="">
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                        @forelse($paiements as $paiement)
                                            <tr class="">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $paiement->nom}}</td>
                                                <td class="d-flex flex-row" >
                                                   <div>
                                                       <form action=""  method="post" onsubmit="return confirm('Voulez-vous vraiment confirmer ce paiement ?');">
                                                           @csrf
                                                           <input type="hidden" name="paiement_id" value="{{$paiement->id}}">
                                                           <button type="submit" name="btn-confirme" class="btn btn-primary btn-sm btn-success" title="comfirmer">
                                                               <i class="fa fa-check-circle "></i>
                                                           </button>
                                                       </form>
                                                   </div>
                                                    <div class="ms-2" >
                                                        <form action=""  method="post" onsubmit="return confirm('Voulez-vous vraiment rejeter ce paiement ?');">
                                                            @csrf
                                                            <input type="hidden" name="paiement_id" value="{{$paiement->id}}">
                                                            <button type="submit" name="btn-rejeter" class="btn  btn-sm btn-danger" title="Rejeter">
                                                                <i class="fa fa-window-close "></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                    <div class="ms-2" >
                                                        <bouton class="btn btn-info btn-sm someButton" data-paiement-id="{{$paiement->id}}" title="détails" data-bs-toggle="modal" data-bs-target="#staticBackdrop" >
                                                            <i class="fa fa-eye"></i>
                                                        </bouton>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @endforelse

                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2">
                            {{ $paiements->links() }}
                        </div><!-- end table-responsive-->
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->
            <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <!-- Button trigger modal -->

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Liste des émargements associés au paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="emargementsContainer">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('scripts')
    <script>

        $(document).ready(function() {
            // Lorsque le bouton est cliqué pour charger les émargements
            $('.someButton').on('click', function() {
                var paiementId = $(this).data('paiement-id');
                var url = "{{ route('liste-emargement-paiement', ['id' => ':id']) }}";
                url = url.replace(':id', paiementId);
                $.ajax({
                    url: url,
                    method: 'GET', // ou 'POST' selon ce que tu utilises dans ta route
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            // Injecter le HTML renvoyé dans un élément de la page
                            $('#emargementsContainer').html(response.html);

                        } else {
                            alert("Erreur lors du chargement des données.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur AJAX : ", error);
                        alert("Une erreur est survenue lors de la requête.");
                    }
                });
            });
        });


    </script>
@endsection

