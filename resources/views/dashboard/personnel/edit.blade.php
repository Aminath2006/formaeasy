@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Éditer Personnel')

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Éditer Enseignant</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Éditer personnel</li>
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
                            <h4 class="card-title">Formulaire d'édition d'personnel</h4>
                        </div>
                        <div class="card-body">
                            <form id="enseignantForm" class="needs-validation" novalidate
                                  action="{{ route('personnels.update', $personnel->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                @include('dashboard.personnel.form')
                            </form>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->

        </div> <!-- container-fluid -->
    </div> <!-- page-content -->

@endsection
