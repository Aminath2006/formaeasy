@extends('dashboard.layouts.master')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Modifier Plannification</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Modifier</h4>
                    </div>
                    <form id="plannificationForm" class="needs-validation" novalidate action="{{ route('plannification.update', $plannification->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="container">
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $plannification->nom) }}" name="nom" id="nom" placeholder="Nom de la plannification">
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="date_debut" class="form-label">Date de début</label>
                                    <input type="date" class="form-control @error('date_debut') is-invalid @enderror" value="{{ old('date_debut', $plannification->date_debut) }}" name="date_debut" id="date_debut">
                                    @error('date_debut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="date_fin" class="form-label">Date de fin</label>
                                    <input type="date" class="form-control @error('date_fin') is-invalid @enderror" value="{{ old('date_fin', $plannification->date_fin) }}" name="date_fin" id="date_fin">
                                    @error('date_fin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="formation_id" class="form-label">Formation</label>
                                    <select class="form-control @error('formation_id') is-invalid @enderror" name="formation_id" id="formation_id">
                                        <option value="">Sélectionner une formation</option>
                                        @foreach ($formations as $formation)
                                            <option value="{{ $formation->id }}" {{ old('formation_id', $plannification->formation_id) == $formation->id ? 'selected' : '' }}>{{ $formation->nom }}</option>
                                        @endforeach
                                    </select>
                                    @error('formation_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div> <!-- end container -->
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            <a href="{{ route('plannification.index') }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form> <!-- end form -->
                </div>
            </div>
        </div>

    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
