@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'comptabilier')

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

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <button class="btn btn-success h4" type="button"> Facture en cours </button>
                            <a class="btn btn-info h4" href="{{ route('solder-comptabilite-etudiants', $id ) }}"><i type="button"></i>Facture soldée</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Formation</th>
                                        <th>Module</th>
                                        <th>Scolarité</th>
                                        <th>Montant payé</th>
                                        <th>Montant restant</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                        @forelse ($comptabiliters as $comptabiliter)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $comptabiliter->souscription->formation_module->formation->nom  }}</td>
                                                <td>{{ $comptabiliter->souscription->formation_module->module->nom  }}</td>
                                                <td>{{ $comptabiliter->montant }}</td>
                                                <td>{{ $comptabiliter->payer }}</td>
                                                <td>{{ $comptabiliter->montant - $comptabiliter->payer }}</td>
                                                <td>
                                                    <span class=" ">
                                                        <button class="btn btn-success btn-sm ms-2 payer " data-id="{{$comptabiliter->id}}" data-bs-toggle="modal" data-bs-target="#staticBackdrop" >Payer</button>
                                                        <button data-id="{{$comptabiliter->id}}" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                                           class="btn btn-info btn-sm me-2 details "  title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </button>
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune facture en cours</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>

                    </div>

                </div>


            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg ">
            <div class="modal-content   ">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel"><span id="titre-formation" ></span> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="loader-container">
                        <div class="loader"></div>
                    </div>

                </div>

            </div>
        </div>
    </div>

@endsection
@section('scripts')

    <script>


        function getcomptabiliter(comptabiliter) {

            $.ajax({
                type: 'GET',
                url: '{{ route("get-comptabiliter", ":id") }}'.replace(':id', comptabiliter),
                success: function(response) {
                    console.log(response);
                    $('.modal-body').empty();
                    $('.modal-body').append(response.html);
                    $('#titre-formation').text(response.formation)
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function getDetailscomptabiliter(comptabiliter) {

            $.ajax({
                type: 'GET',
                url: '{{ route("get-details-comptabiliter", ":id") }}'.replace(':id', comptabiliter),
                success: function(response) {
                    console.log(response);
                    $('.modal-body').empty();
                    $('.modal-body').append(response.html);
                    $('#titre-formation').text(response.formation)
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        $('.payer').on('click',function (){
            let comptabiliter = $(this).attr('data-id')
            $('.modal-body').empty();
            $('.modal-body').append('<div class="loader-container"> <div class="loader"></div></div>')
            $('#titre-formation').text('')
            getcomptabiliter(comptabiliter)
        })

        $('.details').on('click',function (){
            let comptabiliter = $(this).attr('data-id')
            $('.modal-body').empty();
            $('.modal-body').append('<div class="loader-container"> <div class="loader"></div></div>')
            $('#titre-formation').text('')
            getDetailscomptabiliter(comptabiliter)
        })

        $(document).on('submit', 'form', function(event) {
            var montantInsere = parseInt($('#montant-insere').val());
            var montantRestant = parseInt($('#montant-restant').val());

            if (montantInsere > montantRestant) {
                alert("Le montant que vous avez inséré est supérieur au montant restant pour l'étudiant");
                event.preventDefault();
            }
        });

    </script>

@endsection
