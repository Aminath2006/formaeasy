@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails du module')

<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Détails du module</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('modules.index') }}">Modules</a></li>
                            <li class="breadcrumb-item active">Détails</li>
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
                        <h4 class="card-title">Module: {{ $module->nom }}</h4>
                    </div>
                    <div class="card-body">
                        <b class="text-decoration-underline fs-5">Nom</b>
                        <p> {{ $module->nom }}</p>
                        <b class="text-decoration-underline fs-5">Description</b>
                        <p> {{ $module->description }}</p>
                        <a href="{{ route('modules.index') }}" class="btn btn-primary">Retour à la liste</a>
                    </div>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
