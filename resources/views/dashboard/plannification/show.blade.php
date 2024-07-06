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
                    <h4 class="mb-sm-0 font-size-18">Détails de la Plannification</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Détails</h4>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" value="{{ $plannification->nom }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="date_debut" class="form-label">Date de début</label>
                                <input type="text" class="form-control" value="{{ $plannification->date_debut }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="date_fin" class="form-label">Date de fin</label>
                                <input type="text" class="form-control" value="{{ $plannification->date_fin }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="formation" class="form-label">Formation</label>
                                <input type="text" class="form-control" value="{{ $plannification->formation->nom }}" readonly>
                            </div>
                        </div> <!-- end container -->
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('plannification.index') }}" class="btn btn-secondary">Retour</a>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
