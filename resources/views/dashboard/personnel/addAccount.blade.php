@extends('dashboard.layouts.master')
@section('title', 'personnels')
@section('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    {{--    <script src="js/select2.min.js"></script>--}}
@endsection
@section('content')
    <div class=" col-8" style="margin-top: 20vh;">
        <div>

            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Ajouter un personnel</h4>
                </div>
                <form id="enseignantForm" class="needs-validation" novalidate
                      action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="container">
                            <div class="row mb-1">
                                <div class="col-md-12">
                                    <select name="personnel" id="personnel-select" class="form-control js-example-basic-single bg-dark"
                                    multiple>
                                    </select>
                                </div>
                            </div>


                            <div class="row mb-1">
                                <div class="col-md-12">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" name="email" id="email"
                                           placeholder="Email de l'personnel">
                                    @error('email')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                    <i class="fa fa-plus-circle"></i> Ajouter
                                </button>
                            </div>
                        </div> <!-- end container -->
                    </div>
                </form>


            </div>

        </div> <!-- end col -->

            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des personnels</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Email</th>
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
                                                 <td>{{ $personnel->email }}</td>
                                                <td>
                                                    <span class="d-flex justify-content-between">
                                                        <a href="{{ route('personnels.show', $personnel->id) }}"
                                                            class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('personnels.edit', $personnel->id) }}"
                                                            class="btn btn-primary btn-sm"
                                                            title="Modifier info. personnel">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <form
                                                            action="{{ route('personnels.destroy', $personnel->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"><i
                                                                    class="fa fa-trash"></i> </button>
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
        </div> <!-- container-fluid -

    </div> <!-- container-fluid -->

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('.js-example-basic-single').select2({
                placeholder: "Select an option", // Placeholder text
                maximumSelectionLength: 1 // Maximum selection length (single select)
            });
        });

        $(document).ready(function () {
            $.ajax({
                type: "GET",
                url: "/personnel/add_account/personnelData", // Laravel route for search endpoint
                success: function (data) {
                    const personnels = data.personnels;
                    const select = $('#personnel-select');

                    personnels.forEach(function (personnel) {
                        const option = $('<option></option>')
                            .attr('value', personnel.id)
                            .text(personnel.nom);
                        select.append(option);
                    });
                },
                error: function (XMLHttpRequest, textStatus, errorThrown) {
                    console.log("Status: " + textStatus); // Log the status text
                    console.log("Error: " + errorThrown); // Log the error thrown
                },
            });
        });
    </script>
@endsection

