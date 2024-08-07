@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'UE')

    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div
                    class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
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
                        <form class="needs-validation" novalidate
                              action="" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom</label>
                                            <input type="text" name="nom" id="nom"
                                                   class="form-control @error('nom') is-invalid @enderror"
                                                   value="{{ old('nom') }}"
                                                   placeholder="Nom de l'UE">
                                            <div id="nomError" style="color: red; display: none;">Le format doit être
                                                "UE"
                                                suivi d'un
                                                chiffre.
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row mb-3j">
                                        <div class="col-md-12">
                                            <label for="bulletin" class="form-label">Sélectionner Un Bulletin</label>
                                            <select type="text"
                                                    class="form-select @error('prenom') is-invalid @enderror"
                                                    name="bulletin_id" id="bulletin-select">
                                                <option>Sélectionner Un Bulletin</option>
                                                @foreach($bulletins as $bulletin)
                                                    <option value="{{$bulletin->id}}">{{$bulletin->nom}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <label for="bulletin" class="form-label">Sélectionner Une Pair Formation ||
                                                Module </label>
                                            <select type="text"
                                                    class="form-select @error('prenom') is-invalid @enderror"
                                                    name="formation_module_id" id="formation_module-select">
                                                <option>Sélectionner Une Pair Formation || Module</option>
                                                @foreach($formations_modules as $formation_module)
                                                    <option
                                                        value="{{$formation_module['id']}}">{{$formation_module['name']}}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-start">
                                        <button id="addForm" class="btn btn-primary waves-effect waves-light my-2"
                                                type="submit">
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
                            <div class="row mb-1">
                                <div class="col-4">
                                    <label for="bulletin" class="form-label">Filtrer Par Bulletin</label>
                                </div>
                                <div class="col-4">
                                    <label for="bulletin" class="form-label">Filtrer Par Formation-Module</label>
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-4">
                                    <select type="text" class="form-select @error('bulletin_id') is-invalid @enderror"
                                            name="bulletin_id" id="bulletin-filter">
                                        <option value="all">Tout Les Bulletins</option>
                                        @foreach($bulletins as $bulletin)
                                            <option value="{{$bulletin->id}}">{{$bulletin->nom}}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col-4">
                                    <select type="text"
                                            class="form-select @error('prenom') is-invalid @enderror"
                                            name="formation_module_id" id="formation_module-filter">
                                        <option value="all">Toutes Les Formation || Module</option>
                                        @foreach($formations_modules as $formation_module)
                                            <option
                                                value="{{$formation_module['id']}}">{{$formation_module['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="ue-table" class="text-center table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom</th>
                                        <th>Bulletin</th>
                                        <th>Formation || Module</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="ue-body">
                                    @foreach ($ues as $ue)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $ue->nom }}</td>
                                            <td class="text-center">{{ $ue->bulletin ? $ue->bulletin->nom : 'Non Defnis'}}</td>
                                            <td class="text-center">{{ $ue->formation_module->formation->nom . ' || '.  $ue->formation_module->module->nom }}</td>
                                            <td class="text-center ">
                                                <a href="{{ route('ue.show', $ue->id) }}"
                                                   class="btn btn-primary btn-sm">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <form action="{{route('ue.destroy', $ue->id)}}" method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger ms-3" type="submit"><i
                                                            class="fa fa-trash"></i></button>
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
        $(document).ready(function () {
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


            $('#nom').on('input', function () {
                validateInput();
            });

            $('#ue-table').DataTable({});

            $('#bulletin-filter').on('change', function (e) {
                var bulletin_id = $(this).val();
                var formation_module_id = $('#formation_module-filter').val()
                filter(bulletin_id, formation_module_id);
            });
            $('#formation_module-filter').on('change', function (e) {
                var formation_module_id = $(this).val(), bulletin_id = $('#bulletin-filter').val();
                filter(bulletin_id, formation_module_id);
            });

            function filter(bulletin_id, formation_module_id) {
                $.ajax({
                    type: "POST",
                    url: '{{route('ue.filter')}}',
                    data: {
                        '_token': '{{csrf_token()}}',
                        'bulletin_id': bulletin_id,
                        'formation_module_id': formation_module_id,
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#ue-body').empty().append(response.html);
                            setTimeout(function () {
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
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });

            }


        });
    </script>
@endsection
