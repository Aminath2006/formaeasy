@extends('dashboard.layouts.master')

@section('content')

@section('title', 'personnels')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Mes cours</h4>

{{--                    <div class="page-title-right">--}}
{{--                        <ol class="breadcrumb m-0">--}}
{{--                            <li class="breadcrumb-item"><a href="javascript: void(0);">T</a></li>--}}
{{--                            <li class="breadcrumb-item active">Mes cours</li>--}}
{{--                        </ol>--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Liste des cours</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-2 mt-md-0 ">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Formation</th>
                                <th>Module</th>
                                <th>Cours</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mesCours as $key => $mesCour)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $mesCour['nomFormation'] }}</td>
                                    <td>{{ $mesCour['nomModule'] }}</td>
                                    <td>{{ $mesCour['nomCours'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Aucune donnée disponible</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> <!-- end table-responsive-->
            </div>
        </div>
    </div>
</div>
@endsection
