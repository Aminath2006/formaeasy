@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Ressources Journalier')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Dépenses</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Dépenses Journalier</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter une depenses</h4>
                    </div>

                    <div class="card-body">
                        <div class="container">
                            <form  class="needs-validation" novalidate action="{{ route('ressources.store') }}" method="post">
                                @csrf
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="formation_id" class="form-label">Formation <span class="text-danger" >*</span> </label>
                                        <select class="form-select @error('formation_id') is-invalid @enderror" name="formation_id" id="formation_id">
                                            <option value="">Choisir une formation</option>
                                            @foreach($formations as $formation)
                                                <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                            @endforeach
                                        </select>

                                        @error('formation_id')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">

                                    <div class="col-md-12">
                                        <label for="nom" class="form-label">Nom <span class="text-danger" >*</span> </label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                               value="{{ old('nom') }}" name="nom" id="nom"
                                               placeholder="Nom de la depnses">

                                        @error('nom')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                                  placeholder="Entrez une description">{{ old('description') }}</textarea>

                                        @error('description')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <label for="prix" class="form-label">Prix <span class="text-danger" >*</span></label>
                                        <input type="number" class="form-control @error('prix') is-invalid @enderror"
                                               value="{{ old('prix') }}" name="prix" id="prix"
                                               placeholder="Entrez le prix">

                                        @error('prix')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                                {{--                                <div class="row mb-1">--}}
                                {{--                                    <div class="col-md-12">--}}
                                {{--                                        <label for="type" class="form-label">Type</label>--}}
                                {{--                                        <select class="form-select @error('type') is-invalid @enderror" name="type" id="type">--}}
                                {{--                                            <option value="">Choisir un type</option>--}}
                                {{--                                            <option value="financier">Financier</option>--}}
                                {{--                                            <option value="materiel">Matériel</option>--}}
                                {{--                                        </select>--}}

                                {{--                                        @error('type')--}}
                                {{--                                            <div class="my-4">--}}
                                {{--                                                <span class="alert alert-danger">{{ $message }}</span>--}}
                                {{--                                            </div>--}}
                                {{--                                        @enderror--}}
                                {{--                                    </div>--}}
                                {{--                                </div>--}}

                                <div class="d-flex ">
                                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </form> <!-- end form -->
                        </div> <!-- end container -->
                    </div>
                </div>

            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des dépenses de la journée</h4>
                    </div>
                    <div class="card-body">
                        <form method="get" class="formfilter">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="tab-formation_id" class="form-label">Formation <span class="text-danger">*</span></label>
                                    <select class="form-select" name="tab-formation_id" id="tab-formation_id">
                                        @foreach($formations as $formation)
                                            <option value="{{ $formation->id }}" {{ request()->get('tab-formation_id') == $formation->id ? 'selected' : '' }}>
                                                {{ $formation->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 "">
                                    <label for="nom">Nom dépense</label>
                                    <input type="text" class="form-control" name="nom" id="nom" value="{{ request()->get('nom') }}">
                                </div>

                                <div class="col-md-4  col-6 mt-md-3" style="margin-top: 27px">
                                    <button class="btn btn-primary" type="submit" name="filterd">
                                        <i class="fa fa-filter"></i>
                                        <span>Filtrer</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div class="mb-2 col-md-4  mt-md-0 mt-2">
                            <form id="exportForm" action="{{ route('get-ressource-journalier-dpf') }}" method="get">
                                @csrf
                                <input type="hidden" name="nom_input" id="nom_input">
                                <input type="hidden" name="tab-formation_id_input" id="tab_formation_id_input">
                                <button class="btn btn-light waves-effect waves-light me-2"
                                        title="Exporter" type="submit" name="print" id="print">
                                    <i class="bi bi-file-earmark-pdf-fill"></i>Exporter
                                </button>
                            </form>
                        </div>
                        <div class="table-responsive mt-md-0 mt-2">
                            <table id="ressource-table" class="table table-bordered align-middle mb-0">

                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Formation</th>
                                    <th>Prix</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($ressources as $key => $ressource)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $ressource->nom }}</td>
                                        <td>{{ mb_substr($ressource->Description, 0, 30) . '...' }}</td>
                                        <td>{{ $ressource->created_at}}</td>
                                        <td>{{ $ressource->formation->nom }}</td>
                                        <td>{{ number_format( $ressource->prix, 0, ',', ' ') }}</td>
                                        <td>
                                                <span class="d-flex justify-content-between">
                                                    <a href="{{ route('ressources.edit', $ressource->id) }}"
                                                       class="btn btn-primary btn-sm" title="Modifier la ressource">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('ressources.destroy', $ressource->id) }}"
                                                          method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i
                                                                class="fa fa-trash"></i></button>
                                                    </form>
                                                </span>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                    </tr>
                                @endforelse

{{--                                <tr>--}}
{{--                                    <td colspan="5" class="text-left">Total</td>--}}
{{--                                    <td  class="text-left">{{number_format($sommeTotal, 0, ',', ' ')}}</td>--}}
{{--                                </tr>--}}

                                </tbody>
                            </table>
                            <div class="mt-2">
                                {{ $ressources->links() }}
                            </div>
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

    $('#exportForm').on('submit', function(event) {
        // Charger les valeurs des filtres dans les champs cachés
        $('#nom_input').val($('#nom').val());
        $('#tab_formation_id_input').val($('#tab-formation_id').val());

    });


</script>
@endsection
