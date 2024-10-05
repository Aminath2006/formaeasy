@extends('dashboard.layouts.master')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Dashboard</h4>

{{--                        <div class="page-title-right">--}}
{{--                            <ol class="breadcrumb m-0">--}}
{{--                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>--}}
{{--                                <li class="breadcrumb-item active">Dashboard</li>--}}
{{--                            </ol>--}}
{{--                        </div>--}}

                    </div>
                </div>
            </div>
            <!-- end page title -->
            @canany([ 'admin', 'ajouter-plannification', 'ajouter-utilisateur',
                'ajouter-depense',])
             <div class="row">
                <div class="col-md-3 ">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <span class="text-muted mb-3 lh-1 d-block text-truncate">Formations</span>
                                    <h4 class="mb-3">
                                        <span class="counter-value" data-target="{{ $formationCount > 0 ? $formationCount : 0 }}">0</span>
                                    </h4>
                                </div>


                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->

                <div class="col-md-3 ">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <span class="text-muted mb-3 lh-1 d-block text-truncate">Modules</span>
                                    <h4 class="mb-3">
                                        <span class="counter-value" data-target="{{ $moduleCount > 0 ? $moduleCount : 0 }}">0</span>
                                    </h4>
                                </div>

                            </div>

                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col-->

                <div class="col-md-3 ">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <span class="text-muted mb-3 lh-1 d-block text-truncate">Cours</span>
                                    <h4 class="mb-3">
                                        <span class="counter-value" data-target="{{ $coursCount > 0 ? $coursCount : 0 }}">0</span>
                                    </h4>
                                </div>

                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->

                <div class="col-md-3 ">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <span class="text-muted mb-3 lh-1 d-block text-truncate">Inscrits</span>
                                    <h4 class="mb-3">
                                        <span class="counter-value" data-target="{{ $inscritCount > 0 ? $inscritCount : 0 }}">0</span>
                                    </h4>
                                </div>

                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
            </div><!-- end row-->
            @endcanany

            @can('ajouter-presence')
<div class="row">
                <div class="col-md-3 ">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <span class="text-muted mb-3 lh-1 d-block text-truncate">Formations</span>
                                    <h4 class="mb-3">
                                        <span class="counter-value" data-target="{{ $formationCountEnseignant > 0 ? $formationCountEnseignant : 0 }}">0</span>
                                    </h4>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->

                <div class="col-md-3 ">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <span class="text-muted mb-3 lh-1 d-block text-truncate">Modules</span>
                                    <h4 class="mb-3">
                                        <span class="counter-value" data-target="{{ $moduleCountEnseignant > 0 ? $moduleCountEnseignant : 0 }}">0</span>
                                    </h4>
                                </div>

                            </div>

                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col-->

                <div class="col-md-3 ">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <span class="text-muted mb-3 lh-1 d-block text-truncate">Cours</span>
                                    <h4 class="mb-3">
                                        <span class="counter-value" data-target="{{ $coursCountEnseignant > 0 ? $coursCountEnseignant : 0 }}">0</span>
                                    </h4>
                                </div>

                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
            </div><!-- end row-->
            @endcan

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
@endsection
