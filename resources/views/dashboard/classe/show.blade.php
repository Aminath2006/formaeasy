@extends('dashboard.layouts.master')

@section('title', 'Détails de la Classe')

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

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Détails de la Classe</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('classe.index') }}">Classes</a></li>
                            <li class="breadcrumb-item active">Détails de la Classe</li>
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
                        <h4 class="card-title">Détails de la Classe</h4>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom :</label> <span> {{ $classe->nom }} </span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('classe.index') }}" class="btn btn-secondary">Retour</a>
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
