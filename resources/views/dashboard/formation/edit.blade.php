@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Modifier une formation')

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Modifier une formation</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('formations.index') }}">Formations</a></li>
                            <li class="breadcrumb-item active">Modifier une formation</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Modifier une formation</h4>
                    </div>
                    <form id="formationForm" class="needs-validation" novalidate action="{{ route('formations.update', $formation->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="nom" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom', $formation->nom) }}" name="nom" id="nom"
                                            placeholder="Nom de la formation">
                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="description" class="form-label">Description</label>
                                        <input type="text" class="form-control @error('description') is-invalid @enderror"
                                            value="{{ old('description', $formation->description) }}" name="description" id="description"
                                            placeholder="Description de la formation">
                                        @error('description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="modules" class="form-label">Modules</label>
                                        <select class="form-select @error('modules') is-invalid @enderror"
                                            aria-label="Select modules" name="modules[]" id="modules" multiple>
                                            @foreach ($modules as $module)
                                                <option class="form-control" value="{{ $module->id }}"
                                                    {{ in_array($module->id, $formation->modules->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                    {{ $module->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('modules')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="prix" class="form-label">Prix</label>
                                        <input type="text" class="form-control @error('prix') is-invalid @enderror"
                                            value="{{ old('prix', $formation->prix) }}" name="prix" id="prix"
                                            placeholder="Prix de la formation">
                                        @error('prix')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex flex-row align-items-center">
                                    <button class="btn btn-primary waves-effect waves-light" type="submit">
                                        <i class="fa fa-save"></i> Mettre à jour
                                    </button>
                                </div>
                            </div> <!-- end container -->
                        </div>
                    </form> <!-- end form -->
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
