@extends('dashboard.layouts.master')

@section('title', 'Notes')

@section('content')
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

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Customization</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Customization</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <div class="col-6">
                <form action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-5">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Modify Logo</h4>
                                </div>
                                <div class="card-body">
                                    <label for="logo" class="form-label">Logo</label>
                                    <input type="file" id="fileInput1" accept="image/*" onchange="updateImage('fileInput1', 'img1')"
                                           class="form-control @error('logo') is-invalid @enderror" name="logo">
                                    @error('logo')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card mt-3">
                                <div class="card-body">
                                    <img id="img1" class="img-fluid" alt="Logo">
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Modify Login Background</h4>
                                </div>
                                <div class="card-body">
                                    <label for="login-background" class="form-label">Background Image</label>
                                    <input type="file" id="fileInput2" accept=".jpg" onchange="updateImage('fileInput2', 'img2')"
                                           class="form-control @error('login-background') is-invalid @enderror" name="login-background">
                                    @error('login-background')
                                        <div class="my-4">
                                            <span class="alert alert-danger">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card mt-3">
                                <div class="card-body">
                                    <img  id="img2" class="img-fluid" alt="Login Background">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                            <i class="fa fa-edit"></i> Modify
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-6">
                <div class="row">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Modify Seal</h4>
                            </div>
                            <div class="card-body">
                                <label for="seal" class="form-label">Seal</label>
                                <input type="file" id="fileInput3" accept="image/*" onchange="updateImage('fileInput3', 'img3')"
                                       class="form-control @error('seal') is-invalid @enderror" name="seal">
                                @error('seal')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-body">
                                <img  id="img3" class="img-fluid" alt="Seal">
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Modify Signature</h4>
                            </div>
                            <div class="card-body">
                                <label for="signature" class="form-label">Signature</label>
                                <input type="file" id="fileInput4" accept="image/*" onchange="updateImage('fileInput4', 'img4')"
                                       class="form-control @error('signature') is-invalid @enderror" name="signature">
                                @error('signature')
                                    <div class="my-4">
                                        <span class="alert alert-danger">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-body">
                                <img  id="img4" class="img-fluid" alt="Signature">
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <form action="{{ route('customize.signature_cachet') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="seal" id="cacher">
                            <input type="hidden" name="signature" id="signature">
                            <button class="btn btn-primary" type="submit"><i class="fa fa-edit"></i> Modify</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-2">
                <div class="card">
                    <div class="card-header">
                        <h5>Modify Platform Name</h5>
                    </div>
                    <div class="card-body">
                        <span><b>Current Name:</b> {{ $siteName }} </span>
                    </div>
                    <div class="d-flex justify-content-start m-3">
                        <button class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                data-bs-target="#staticBackdropname" title="Modify Personal Info">
                            <i class="fa fa-edit me-1"></i> Modify
                        </button>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="staticBackdropname" data-bs-backdrop="static"
                         data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
                         aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Modify Platform Name</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('customize.name.store') }}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="text" class="form-control" name="site_name" value="{{ $siteName }}">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Modify</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div class="card">
                    <div class="card-header">
                        <h5>Modify Price Per Hour</h5>
                    </div>
                    <div class="card-body">
                        <span><b>Current Price:</b> {{ $prixPH }} </span>
                    </div>
                    <div class="d-flex justify-content-start m-3">
                        <button class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                data-bs-target="#staticBackdropprixPH" title="Modify Personal Info">
                            <i class="fa fa-edit me-1"></i> Modify
                        </button>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="staticBackdropprixPH" data-bs-backdrop="static"
                         data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
                         aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Modify Price Per Hour</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('customize.prixPH.store') }}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="number" min="1.00" class="form-control" name="prix_par_heure" value="{{ $prixPH }}">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Modify</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">List of Descriptions</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Description</th>
                                        <th>Modify</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($descriptions as $description)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $description->description }}</td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm waves-effect waves-light"
                                                        data-bs-toggle="modal" data-bs-target="#staticBackdrop{{ $description->id }}"
                                                        title="Modify Description">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Modal -->
                                        <div class="modal fade" id="staticBackdrop{{ $description->id }}" data-bs-backdrop="static"
                                             data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
                                             aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="staticBackdropLabel">Description No. {{ $description->id }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('customize.descriptions.store') }}" method="post">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="{{ $description->id }}">
                                                            <textarea class="form-control" name="description" rows="8">{{ $description->description }}</textarea>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Modify</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateImage(inputId, imgId) {
        const input = document.getElementById(inputId);
        const img = document.getElementById(imgId);
        const file = input.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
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
        updateImage('fileInput2', 'img2');
        updateImage('fileInput3', 'img3');
        updateImage('fileInput4', 'img4');
    }
</script>
@endsection
