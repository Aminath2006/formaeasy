@extends('dashboard.layouts.master')

@section('title', 'Notes')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        @if (session('success') || session('error'))
        <div class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-all me-2"></i>
            {{ session('success') ?? session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Customization</h4>
{{--                    <div class="page-title-right">--}}
{{--                        <ol class="breadcrumb m-0">--}}
{{--                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>--}}
{{--                            <li class="breadcrumb-item active">Customization</li>--}}
{{--                        </ol>--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Carte 1: Logo et Arrière-plan de Connexion -->
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Modifier Logo et Arrière-plan de Connexion</h4>
                    </div>
                    <form action="" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            @error('logo')
                            <div class="my-4">
                                <span class="alert alert-danger">{{ $message }}</span>
                            </div>
                            @enderror
                            @error('login-background')
                            <div class="my-4">
                                <span class="alert alert-danger">{{ $message }}</span>
                            </div>
                            @enderror
                            <div class="row">
                                <!-- Section Logo -->
                                <div class="col-md-6">
                                    <h5>Logo</h5>
                                    <input type="file" id="fileInput1" accept="image/*" onchange="updateImage('fileInput1', 'img1')" class="form-control @error('logo') is-invalid @enderror" name="logo">

                                    <div class="mt-3">
                                        <img id="img1" src="{{asset('storage/customize/logo/logo.png') }}" class="img-fluid" alt="Logo">
                                    </div>
                                </div>

                                <!-- Section Arrière-plan de Connexion -->
                                <div class="col-md-6">
                                    <h5>Arrière-plan</h5>
                                    <input type="file" id="fileInput2" accept=".jpg" onchange="updateImage('fileInput2', 'img2')" class="form-control @error('login-background') is-invalid @enderror" name="login-background">

                                    <div class="mt-3">
                                        <img id="img2" src="{{asset('storage/customize/login_background/login-background.jpg') }}" class="img-fluid" alt="Arrière-plan de Connexion">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                <i class="fa fa-save"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Carte 2: Sceau et Signature -->
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Modifier Sceau et Signature</h4>
                    </div>
                    <form action="{{ route('customize.signature_cachet') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            @error('seal')
                            <div class="my-4">
                                <span class="alert alert-danger">{{ $message }}</span>
                            </div>
                            @enderror
                            @error('signature')
                            <div class="my-4">
                                <span class="alert alert-danger">{{ $message }}</span>
                            </div>
                            @enderror
                            <div class="row">
                                <!-- Section Sceau -->
                                <div class="col-md-6">
                                    <h5>Sceau</h5>
                                    <input type="file" id="fileInput3" accept="image/*" onchange="updateImage('fileInput3', 'img3')" class="form-control @error('seal') is-invalid @enderror" name="seal">

                                    <div class="mt-3">
                                        <img id="img3" src="{{asset('storage/customize/'. $customize->cachet) }}" class="img-fluid" alt="Sceau">
                                    </div>
                                </div>

                                <!-- Section Signature -->
                                <div class="col-md-6">
                                    <h5>Signature</h5>
                                    <input type="file" id="fileInput4" accept="image/*" onchange="updateImage('fileInput4', 'img4')" class="form-control @error('signature') is-invalid @enderror" name="signature">

                                    <div class="mt-3">
                                        <img id="img4" src="{{asset('storage/customize/'. $customize->signature) }}" class="img-fluid" alt="Signature">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer mt-3">
                            <button class="btn btn-primary" type="submit"> <i class="fa fa-save"></i> Enregistrer</button>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Modifier le nom de la plateforme</h5>
                    </div>
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span class="col-md-10"><b>Nom actuel :</b> {{ $siteName }}</span>
                        <button class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#staticBackdropname" title="Modifier le nom du site" aria-label="Modifier le nom">
                            <i class="fa fa-edit me-1"></i>
                        </button>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="staticBackdropname" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Modifier le nom de la plateforme</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('customize.name.store') }}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="text" class="form-control" name="site_name" value="{{ $siteName }}">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                                        <button type="submit" class="btn btn-primary"> <i class="fa fa-save mx-2"></i>Metter a jour</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Modifier le prix par heure</h5>
                    </div>
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span><b>Prix actuel :</b> {{ $prixPH }}</span>
                        <button class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#staticBackdropprixPH" title="Modifier le prix par heure" aria-label="Modifier le prix">
                            <i class="fa fa-edit me-1"></i>
                        </button>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="staticBackdropprixPH" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                                        <button type="submit" class="btn btn-primary"> <i class="fa fa-save mx-2"></i>Metter a jour</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Liste des descriptions de la page de connexion</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($descriptions as $description)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $description->description }}</td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#staticBackdrop{{ $description->id }}" title="Modify Description">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal -->
                                <div class="modal fade" id="staticBackdrop{{ $description->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                                                    <textarea class="form-control" name="description" rows="6">{{ $description->description }}</textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                                                    <button type="submit" class="btn btn-primary"> <i class="fa fa-save mx-2"></i>Metter a jour</button>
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
