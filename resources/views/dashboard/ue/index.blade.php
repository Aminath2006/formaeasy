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
            <div class="col-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter un UE</h4>
                    </div>
                    <form  class="needs-validation" novalidate
                          action="" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" name="nom" id="nom"
                                               class="form-control @error('nom') is-invalid @enderror"
                                               value="{{ old('nom') }}"
                                               placeholder="Nom de l'UE">
                                        <div id="nomError" style="color: red; display: none;">Le format doit être "UE"
                                            suivi d'un
                                            chiffre.
                                        </div>
                                    </div>

                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="bulletin" class="form-label">Sélectionner Un Bulletin</label>
                                        <select type="text" class="form-control @error('prenom') is-invalid @enderror"
                                                name="bulletin_id" id="bulletin-select">
                                                <option>Sélectionner Un Bulletin</option>
                                                @foreach($bulletins as $bulletin)
                                                <option value="{{$bulletin->id}}">{{$bulletin->nom}}</option>
                                                @endforeach
                                        </select>

                                    </div>
                                </div>
                                <div class="d-flex justify-content-start">
                                    <button id="addForm" class="btn btn-primary waves-effect waves-light my-2" type="submit">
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
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h4 class="card-title">Liste des UEs</h4>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="text-center table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Action</th>
                                        <th>Bulletin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ues as $ue)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $ue->nom }}</td>
                                            <td class="text-center">{{ $ue->bulletin->nom }}</td>
                                            <td class="d-flex justify-content-around">
                                                <a href="{{ route('ue.show', $ue->id) }}" class="btn btn-primary btn-sm">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <form action="" method="POST" class="d-inline">
                                                    <input type="hidden" name="ue_id" value="{{$ue->id}}">
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger" type="submit"><i class="fa fa-trash"></i></button>
                                                </form>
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

        $('#bulletin-select').select2({
            theme: "dark",
        })

        $('#nom').on('input', function() {
            validateInput();
        });

    });
</script>
@endsection
