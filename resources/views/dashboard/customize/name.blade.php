customize@extends('dashboard.layouts.master')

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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Paragraphes de Description</h4>
                            </div>

                            <div class="card-body">
                                <div class="container">

                                    <div class="col-md-6">
                                        <label for="logo" class="form-label">Paragraphes 1:</label>
                                        <textarea name="" id="" cols="30" rows="10"></textarea>
                                        @error('p1')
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
                <div class="d-flex justify-content-center">
                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                        <i class="fa fa-plus-circle"></i> Modifier
                    </button>
                </div>
            </form>


        </div><!-- end row -->

    </div>

<!-- container-fluid -->

@endsection

@section('scripts')
    <script>

        function updateImage(inputId, imgId) {
            const input = document.getElementById(inputId);
            const img = document.getElementById(imgId);
            const file = input.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            initializeImages();
        });

        function initializeImages() {
            updateImage('fileInput1', 'img1');
            updateImage('fileInput2', 'img2')


        }
    </script>
@endsection
