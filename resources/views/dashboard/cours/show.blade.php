@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails du Cours')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Détails du Cours</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('cours.index') }}">Cours</a></li>
                            <li class="breadcrumb-item active">Détails du Cours</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Détails du Cours</h4>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <div class="row mb-3">
                                <div class="col-md-2"><strong>Nom:</strong></div>
                                <div class="col-md-10">{{ $cour->nom }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-2"><strong>Description:</strong></div>
                                <div class="col-md-10">{{ $cour->Description }}</div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('cours.index') }}" class="btn btn-secondary">Retour</a>
                            </div>
                        </div> <!-- end container -->
                    </div>
                </div>
                <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
