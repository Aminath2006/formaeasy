@extends('dashboard.layouts.master')

@section('content')
    @section('title', 'Notes')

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
        </div>

                    <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des formations</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">

                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>formation</th>
                                    <th>Détails</th>

                                </tr>
                                </thead>
                                <tbody>
                                {{$i= 1}}
                                @foreach($formations as $formation)
                                    <tr>
                                        <td>formation N° {{$i}}</td>
                                        <td>{{ $formation->formation }} </td>

                                        <td>
                                                    <span class="d-flex justify-content-between">

                                                        <button type="button"
                                                                class="btn btn-primary btn-sm waves-effect waves-light"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#staticBackdrop{{$formation->id}}"
                                                                title="Modifier info. personnel">
                                                                                                            <i class="fa fa-edit"></i>

                                            </button>


                                                    </span>
                                        </td>
                                        {{$i++}}
                                    </tr>
                                    <div class="card-body">
                                        <div>


                                            <!-- Static Backdrop Modal -->
                                            <div class="modal fade" id="staticBackdrop{{$formation->id}}"
                                                 data-bs-backdrop="static"
                                                 data-bs-keyboard="false" tabindex="-1" role="dialog"
                                                 aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="staticBackdropLabel">formation
                                                                N°{{$formation->id}}</h5>
                                                            <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{route('customize.formations.store')}}"
                                                              method="post">
                                                            @csrf
                                                            <div class="modal-body">

                                                                <input type="hidden" name="id"
                                                                       value="{{$formation->id}}">
                                                                <textarea name="formation" id="{{$formation->id}}"
                                                                          cols="30" rows="10">
                                                                {{$formation->formation}}
                                                            </textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light"
                                                                        data-bs-dismiss="modal">Close
                                                                </button>
                                                                <button type="submit" class="btn btn-primary">
                                                                    Modifier
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->

                                @endforeach

                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->

    </div>
@endsection



