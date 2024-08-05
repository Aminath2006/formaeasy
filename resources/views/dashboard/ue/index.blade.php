@extends('dashboard.layouts.master')

@section('content')

@section('title', 'UE')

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
                    <h4 class="mb-sm-0 font-size-18">UE - Unités D'Enseignement</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">UE</li>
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
                        <h4 class="card-title">Liste des UEs</h4>
                        <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                            data-bs-target="#staticBackdrop"><i class="fa fa-plus-square btn-sm me-2"></i>Ajouter
                            UE</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ues as $ue)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $ue->nom }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('ue.show', $ue->id) }}" class="btn btn-primary h4"
                                                    type="button"><i type="button" class="fa fa-eye btn-sm"></i></a>
                                                <button class="btn btn-danger h4" type="button"><i type="button"
                                                        class="fa fa-trash-alt btn-sm"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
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
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Ajouter UE </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="loader-container">
                </div>
                <form action="{{ route('ue.store') }}" id="addForm" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom de l'UE</label>
                        <input type="text" class="form-control" name="nom" id="nom">
                        <div id="nomError" style="color: red; display: none;">Le format doit être "UE" suivi d'un
                            chiffre.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        function validateInput() {
            let value = $('#nom').val();
            let regex = /^UE\d+$/;

            if (!regex.test(value)) {
                $('#nomError').show();
                return false;
            } else {
                $('#nomError').hide();
                return true;
            }
        }

        $('#nom').on('input', function() {
            validateInput();
        });

        $('#addForm').submit(function(e) {
            e.preventDefault();
            if (validateInput()) {
                var form = $(this);
                var url = form.attr('action');
                $.ajax({
                    type: "POST",
                    url: url,
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#staticBackdrop').modal('hide');
                            $('#addForm')[0].reset();
                            location.reload();
                            setTimeout(function() {
                                Toastify({
                                    text: response.message,
                                    duration: 3000,
                                    close: true,
                                    backgroundColor: "green",
                                }).showToast();
                            }, 1000); // Message affiché après le rechargement
                        } else {
                            Toastify({
                                text: response.message,
                                duration: 3000,
                                close: true,
                                backgroundColor: "red",
                            }).showToast();
                        }
                    },
                    error: function(data) {
                        console.log('Error:', data);
                    }
                });
            }
        });
    });
</script>
@endsection
