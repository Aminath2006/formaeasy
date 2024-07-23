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
                                        <input value="{{$logo}}" type="file" id="fileInput1" accept="image/*"
                                               onchange="updateImage('fileInput1', 'img1')"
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
                                        <input value={{$background}} type="file" id="fileInput2" accept=".jpg"
                                               onchange="updateImage('fileInput2', 'img2')"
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
                <div class="row">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <img src="" id="img1" width="100%" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <img src="/storage/customize/login_background/login-background.jpg" id="img2"
                                     width="100%" alt="">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="d-flex justify-content-center">
                    <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                        <i class="fa fa-plus-circle"></i> Modifier
                    </button>
                </div>
            </form>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des Descriptions</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">

                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Description</th>
                                    <th>Modifier</th>

                                </tr>
                                </thead>
                                <tbody>

                                @foreach($descriptions as $description)
                                    <tr>
                                        <td>Description N° {{$description->id}}</td>
                                        <td>{{ $description->description }} </td>

                                        <td>
                                                    <span class="d-flex justify-content-between">

                                                        <button type="button"
                                                                class="btn btn-primary btn-sm waves-effect waves-light"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#staticBackdrop{{$description->id}}"
                                                                title="Modifier info. personnel">
                                                                                                            <i class="fa fa-edit"></i>

                                            </button>


                                                    </span>
                                        </td>
                                    </tr>
                                    <div class="card-body">
                                        <div>


                                            <!-- Static Backdrop Modal -->
                                            <div class="modal fade" id="staticBackdrop{{$description->id}}"
                                                 data-bs-backdrop="static"
                                                 data-bs-keyboard="false" tabindex="-1" role="dialog"
                                                 aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="staticBackdropLabel">Description
                                                                N°{{$description->id}}</h5>
                                                            <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <form action="{{route('customize.descriptions.store')}}"
                                                                  method="post">
                                                                @csrf
                                                                <input type="hidden" name="id"
                                                                       value="{{$description->id}}">
                                                                <textarea class="form-control" name="description" id="{{$description->id}}" rows="8">{{$description->description}}</textarea>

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


            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <p>Mofifier Le Nom De La Plateforme</p>
                    </div>

                            <div class="card-body col-8">
                                <p>Nom Actuel: <strong><i>{{$siteName}}</i></strong> </p>
                            </div>
                                <button class="btn btn-primary btn-sm waves-effect waves-light"
                                        data-bs-toggle="modal"
                                        data-bs-target="#staticBackdropname"
                                        title="Modifier info. personnel" type="submit">Modifier
                                </button>

                    <!-- Static Backdrop Modal -->
                    <div class="modal fade" id="staticBackdropname"
                         data-bs-backdrop="static"
                         data-bs-keyboard="false" tabindex="-1" role="dialog"
                         aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Modifier le Nom de la
                                        Plateforme</h5>
                                    <button type="button" class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <form action="{{route('customize.name.store')}}"
                                      method="post">
                                    @csrf
                                    <div class="modal-body">

                                        <input type="text" class="form-control" name="site_name"
                                               value="{{$siteName}}">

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


            </div><!-- end row -->


                <div class="row">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Changer Le Cachet</h4>
                            </div>
                            <div class="card-body">
                                <img id="img1" width="100%" alt="">
                            </div>
                            <div class="car-footer">
                                @error('cachet')
                                <div class="my-4">
                                    <span class="alert alert-danger">{{ $message }}</span>
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Changer La Signature</h4>
                            </div>
                            <div class="card-body">
                                <img src="/storage/customize/login_background/login-background.jpg" id="img2"
                                     width="100%" alt="">
                            </div>
                            <div class="car-footer">
                                @error('signature')
                                <div class="my-4">
                                    <span class="alert alert-danger">{{ $message }}</span>
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="flex ">
                        <div class="text-center">
                            <form action="">
                                <input value="" type="hidden" id="cacher" accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror"
                                       name="cachet">
                                <input value="" type="hidden" id="signature" accept="image/*"
                                       class="form-control @error('image') is-invalid @enderror"
                                       name="cachet">
                                <div class="">
                                    <button class="btn btn-primary" type="submit">Modifier</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


        </div>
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
