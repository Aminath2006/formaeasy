@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'comptabilier')

    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div
                    class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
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
                        <h4 class="mb-sm-0 font-size-18">Comptabilités</h4>

                        <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                    <li class="breadcrumb-item">Comptabilités</li>
                                    <li class="breadcrumb-item active">Point Journalier</li>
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
                            <h4 class="card-title">Point Journalier</h4>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="compte-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>Etudiants</th>
                                        <th>Formation</th>
                                        <th>Module</th>
                                        <th>Scolarité</th>
                                        <th>Somme Payé</th>
                                        <th>Restante</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach ($details as $detail)
                                        <tr>
                                            <td>{{$detail['etudiant']}}</td>
                                            <td>{{$detail['formation']}}</td>
                                            <td>{{$detail['module']}}</td>
                                            <td>{{$detail['scolarité']}}</td>
                                            <td>{{$detail['somme payé']}}</td>
                                            <td>{{$detail['somme restante']}}</td>
                                            <td>
                                                      <span class=" ">
                                                        <a href="{{ route('get-comptabilite-etudiant', $detail['id']) }}"
                                                            class="btn btn-info btn-sm" title="Voir plus">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>

                    </div>

                </div>


            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('#compte-table').DataTable({
                language: {
                }
            });
        });

    </script>
@endsection
