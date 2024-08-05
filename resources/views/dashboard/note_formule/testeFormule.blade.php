@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Notes')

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
                        <h4 class="mb-sm-0 font-size-18">Notes</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Notes</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>

            <div class="row" >
                <form method="POST" action="{{ route('teste-formule-calcule') }}">
                    @csrf

                    @foreach ($nomsVariables as $nom)
                        <label>{{ $nom }}:</label>
                        <input type="number" class="form-control" name="{{ $nom }}"><br>
                    @endforeach

                    <br>
                    <input type="submit" class="btn btn-primary"  value="Calculer">
                </form>
            </div>


        </div> <!-- end row -->
    </div> <!-- container-fluid -->

@endsection


