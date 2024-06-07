@extends('dashboard.layouts.master')

@section('content')

@section('title', 'enseignants')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Enseignant</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Enseignants</li>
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
                        <h4 class="card-title">Liste des enseignants</h4>
                    </div>
                    <div class="card-body">

                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom</th>
                                    <th>Détails</th>
                                    <th>cours</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>


                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <span class="d-flex justify-content-between">
                                            <a href="#" style="border-radius: 30px" class="btn btn-primary"
                                                title="Voir plus" data-toggle="modal" data-target="#edit-modal">
                                                <i class="fa fa-eye"></i> </a>
                                            <a href="#" style="border-radius: 30px" class="btn btn-primary"
                                                title="Modifier la eleve" data-toggle="modal" data-target="#edit-modal">
                                                <i class="fa fa-edit"></i> </a>
                                            <form action="" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    style="border-radius: 30px"><i class="fa fa-trash"></i>
                                                </button>
                                            </form>

                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

@endsection
