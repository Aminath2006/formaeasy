@extends('dashboard.layouts.master')

@section('title', 'Liste bulletin')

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
                        <h4 class="mb-sm-0 font-size-18">Bulletins</h4>
{{--                        <div class="page-title-right">--}}
{{--                            <ol class="breadcrumb m-0">--}}
{{--                                <li class="breadcrumb-item"><a href="javascript: void(0);">Bulletins</a></li>--}}
{{--                                <li class="breadcrumb-item active">Bulletin</li>--}}
{{--                            </ol>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter bulletin</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('bulletins.store') }}" method="POST">
                                @csrf
                                @method('POST')
                                <div class="form-group">
                                    <label for="nom">Nom</label>
                                    <input type="text" class="form-control" placeholder="Nom du bulletin" id="nom"
                                        name="nom" required>
                                </div>
                                <div class="form-group">
                                    <label for="formations_id">Formations </label>
                                    <Select class="form-select" id="formationSelect" name="formations_id">
                                        <option value="">Selectionner formation</option>
                                        @foreach ($formations as $formation)
                                            <option value="{{ $formation->id }}">{{ $formation->nom }}</option>
                                        @endforeach
                                    </Select>
                                </div>
                                {{--                            <div class="form-group"> --}}
                                {{--                                <label for="plannifications_id">Plannifications</label> --}}
                                {{--                                <Select class="form-select" id="periodeSelect"  name="plannifications_id" > --}}
                                {{--                                    <option value="">Selectionner période</option> --}}
                                {{--                                    @foreach ($periodes as $periode) --}}
                                {{--                                        <option value="{{$periode->id}}"> {{$periode->nom}} </option> --}}
                                {{--                                    @endforeach --}}
                                {{--                                </Select> --}}
                                {{--                            </div> --}}
                                {{--                            <div class="form-group mt-2"> --}}
                                {{--                                <label for="critere_de_validation_formations_id">Critère de validation formations ID</label> --}}
                                {{--                                <input type="checkbox" class="form-check" id="critere_de_validation_formations" name="critere_de_validation_formations_id"> --}}
                                {{--                            </div> --}}
                                <div class="mt-2">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-plus-circle mx-1"></i>Ajouter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Tableau des bulletins</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nom</th>
                                            <th>Formations</th>
                                            {{--                                        <th>Plannifications</th> --}}
                                            {{--                                        <th>Critère de validation formations</th> --}}
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($bulletins as $bulletin)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $bulletin->nom }}</td>
                                                <td>{{ $bulletin->formations->nom }}</td>
                                                {{--                                            <td>{{ $bulletin->plannifications->nom }}</td> --}}
                                                {{--                                            <td>{{ $bulletin->critere_de_validation_formations_id == 1 ? 'oui' : 'non' }}</td> --}}
                                                <td>
                                                    <a href="{{ route('bulletins.edit', $bulletin->id) }}"
                                                        class="btn btn-primary btn-sm "><i class="fa fa-edit"></i></a>
                                                    <form action="{{ route('bulletins.destroy', $bulletin->id) }}"
                                                        onsubmit="return confirm('Voulez-vous Vraiment Supprimer Ce Bulletin');"
                                                        method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i
                                                                class="fa fa-trash"></i> </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">Aucun bulletin disponible</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
