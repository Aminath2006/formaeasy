@extends('dashboard.layouts.master')

@section('title', 'réduction')

@section('content')

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Réductions</h4>
{{--                        <div class="page-title-right">--}}
{{--                            <ol class="breadcrumb m-0">--}}
{{--                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                                <li class="breadcrumb-item active">réductions</li>--}}
{{--                            </ol>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Formulaire d'ajout -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter une réduction</h4></div>
                        <div class="card-body">
                            <form action="{{ route('reductions.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="nom">Nom <span class="text-danger" >*</span> </label>
                                    <input type="text" name="nom" id="nom" placeholder="Nom de la réduction" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="percentage">Pourcentage <span class="text-danger" >*</span> </label>
                                    <input type="number" name="pourcentage" placeholder="Pourcentage de réduction" id="percentage" class="form-control"
                                           min="0"
                                           max="100" required>
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" placeholder="description de réduction" class="form-control"
                                              rows="3"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="start_date">Date de début</label>
                                    <input type="date" name="start_date"  id="start_date" class="form-control" value="{{ old('start_date') }}">
                                </div>
                                <div class="form-group">
                                    <label for="end_date">Date de fin</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}">
                                </div>

                                <div class="d-flex ">
                                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                        <i class="fa fa-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tableau des réductions -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Réductions</h4>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nom</th>
                                        <th>Pourcentage</th>

                                        <th>Description</th>
                                        <th>Date début </th>
                                        <th>Date fin</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($reductions as $reduction)
                                        <tr>
                                            <td>{{ $reduction->id }}</td>
                                            <td>{{ $reduction->nom }}</td>
                                            <td>{{ $reduction->pourcentage }}%</td>

                                            <td>{{ $reduction->description }}</td>
                                            <td>{{ $reduction->start_date }}</td>
                                            <td>{{ $reduction->end_date }}</td>
                                            <td>
                                                <!-- Formulaire de mise à jour -->
                                                <a class="btn btn-info btn-sm" href="{{ route('reductions.edit', $reduction->id)}}" ><i class="fa fa-edit"></i>
                                                </a>
                                                <!-- Formulaire de suppression -->
                                                <form action="{{ route('reductions.destroy', $reduction) }}"
                                                      method="POST"
                                                      style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            @if($reduction->is_deleted)
                                                            class="btn btn-danger btn-sm me-2"
                                                    @else
                                                                class="btn btn-success btn-sm me-2"
                                                        @endif
                                                    >
                                                        @if($reduction->is_deleted)
                                                            <i class="fa fa-lock"></i>

                                                        @else
                                                            <i class="fa fa-lock-open"></i>
                                                        @endif</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Liens de pagination -->
                            <div class="pagination">
                                {{ $reductions->links() }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#start_date').on('change', function(e) {
                $('#end_date').attr('min', $(this).val());
            });

            $('#end_date').on('change', function(e) {
                $('#start_date').attr('max', $(this).val());
            });
        });
    </script>
@endsection
