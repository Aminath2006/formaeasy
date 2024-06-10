@extends('dashboard.layouts.master')

@section('tilte', 'Modifier un module')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Modifier un module</h4>
    </div>
    <form id="moduleForm" class="needs-validation" novalidate action="{{ route('modules.update', $module->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="container">
                <div class="row mb-2">
                    <label for="nom" class="form-label">Nom </label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $module->nom) }}" name="nom" id="nom" placeholder="Nom du module">
                    @error('nom')
                    <div class="my-4">
                        <span class="alert alert-danger">{{ $message }}</span>
                    </div>
                    @enderror
                </div>
                <div class="row mb-2">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" placeholder="Description du module">{{ old('description', $module->description) }}</textarea>
                    @error('description')
                    <div class="my-4">
                        <span class="alert alert-danger">{{ $message }}</span>
                    </div>
                    @enderror
                </div>
            </div> <!-- end container -->
        </div>
        <div class="card-footer d-flex flex-row justify-content-between">
            <button class="btn btn-primary waves-effect waves-light" type="reset">
                <i class="fa fa-refresh"></i>
                Réinitialiser
            </button>
            <button class="btn btn-primary waves-effect waves-light" type="submit">
                <i class="fa fa-edit"></i>
                Modifier
            </button>
        </div>
    </form> <!-- end form -->
</div>
@endsection
