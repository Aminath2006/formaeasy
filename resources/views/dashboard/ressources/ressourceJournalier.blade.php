@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Ressources Journalier')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Ressources</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Ressources Journalier</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="col-md my-3">
            <select class="form-control @error('type') is-invalid @enderror" name="type" id="type">
                <option value="">Choisir un type</option>
                <option value="financier">Financier</option>
                <option value="materiel">Matériel</option>
            </select>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des ressources</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Description</th>
                                        <th>Formation</th>
                                        <th>Heure</th>
                                        <th>Prix</th>
                                    </tr>
                                </thead>
                                <tbody id="ressource-list">

                                </tbody>
                                <tfoot id="ressource-list-total">

                                </tfoot>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->

        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection

@section('scripts')
<script>
    $('#type').change(function() {
        var type_ressource = $(this).val();

        if (type_ressource) {
            $.ajax({
                url: "{{ route('get.ressource.journalier') }}",
                type: "GET",
                data: {
                    _token: "{{ csrf_token() }}",
                    type_ressource: type_ressource, // Assurez-vous que type_ressource contient la valeur attendue
                },
                success: function(response) {
                    $('#ressource-list').empty();
                    $('#ressource-list').append(response.html);

                    $('#ressource-list-total').empty();
                    $('#ressource-list-total').append(
                        '<tr class="text-center h5"> <td colspan="5">Total</td> <td>' + response
                        .sommeTotal + '</td> </tr>'
                    );
                },
                error: function(xhr, status, error) {
                    console.error('Erreur lors de la récupération des ressources:', error);
                }
            });
        }
    });
</script>
@endsection
