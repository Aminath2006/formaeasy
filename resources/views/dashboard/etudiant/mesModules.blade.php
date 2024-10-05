@extends('dashboard.layouts.master')

@section('content')

@section('title', 'personnels')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Mes modules</h4>

{{--                    <div class="page-title-right">--}}
{{--                        <ol class="breadcrumb m-0">--}}
{{--                            <li class="breadcrumb-item"><a href="javascript: void(0);">Table</a></li>--}}
{{--                            <li class="breadcrumb-item active">Mes modules</li>--}}
{{--                        </ol>--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Liste des modules</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-2 mt-md-0 ">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">N°</th>
                                <th>Formation</th>
                                <th>Module</th>
                                <th>Cours</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mesModules as $mesModule)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $mesModule['nomFormation'] }}</td>
                                    <td>{{ $mesModule['nomModule'] }}</td>
                                    <td>
                                        @if (count($mesModule['cours']) > 0)
                                            @foreach ($mesModule['cours'] as $cours)
                                                <li class="list-group-item"><span class="badge bg-info me-1">{{ $cours }}</span></li>
                                            @endforeach
                                        @else
                                            Aucun cours disponible
                                        @endif
                                    </td>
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
