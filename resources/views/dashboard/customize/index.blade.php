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


            <form action="" method="post" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Changer Le Logo</h4>
                            </div>

                            <div class="card-body">
                                <div class="container">

                                    <div class="col-md-12">
                                        <label for="logo" class="form-label">Logo</label>
                                        <input type="file"
                                               class="form-control @error('image') is-invalid @enderror"
                                               name="logo">
                                        @error('image')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                            </div> <!-- end container -->
                        </div>


                    </div>
                    <div class="col-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Changer L'image de Fond de Connexion</h4>
                            </div>

                            <div class="card-body">
                                <div class="container">

                                    <div class="col-md-12">
                                        <label for="login-background" class="form-label">Fond de Connexion</label>
                                        <input type="file"
                                               class="form-control @error('image') is-invalid @enderror"
                                               name="login-background">
                                        @error('image')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                        @enderror
                                    </div>
                                </div>


                            </div> <!-- end container -->
                        </div>


                    </div>

                </div>
            </form>

            <div class="row">
                <div class="col-6">
                <div class="card">
                    <div class="card-body">

                    <img src="./images/small/img-6.jpg" alt="">
                </div>
                    </div>
                </div>

                <div class="col-6">
                    <img src="./images/small/img-6.jpg" alt="">
                </div>
            </div>
        </div><!-- end row -->
    </div>


    </div> <!-- container-fluid -->

@endsection

@section('scripts')

@endsection
