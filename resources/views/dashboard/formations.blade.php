@extends('dashboard.layouts.master')

@section('content')

@section('title', 'formations')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Formations</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Formations</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-5">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter une formation</h4>
                    </div>
                    <form id="formationForm" class="needs-validation" novalidate action="" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="nom" class="form-label">Nom </label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Nom de la formation">

                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="description" class="form-label">Description
                                        </label>
                                        <input type="text"
                                            class="form-control @error('description') is-invalid @enderror"
                                            value="{{ old('description') }}" name="description" id="description"
                                            placeholder="Description de la formation">

                                        @error('description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label for="formcategory" class="form-label">Categorie
                                        </label>
                                        <select class="form-select @error('category') is-invalid @enderror"
                                            aria-label="Select category" value="{{ old('category') }}"
                                            name="formation_category_id" id="formcategory">
                                            <option selected disabled>...</option>
                                            @foreach ($categories as $category)
                                                <option class="form-control" value="{{ $category->id }}">
                                                    {{ $category->nom }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('category')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="prix" class="form-label">Prix </label>
                                        <input type="text" class="form-control @error('prix') is-invalid @enderror"
                                            value="{{ old('prix') }}" name="prix" id="prix"
                                            placeholder="Prix de la formation ">

                                        @error('prix')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex flex-row align-items-center">
                                    <button class="btn btn-primary waves-effect waves-light" type="submit"> <i
                                            class="fa fa-plus-circle"></i>
                                        Ajouter</button>
                                </div>

                            </div> <!-- end container -->
                        </div>

                    </form> <!-- end form -->
                </div>

                {{-- <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Ajouter une catégorie </h4>
                    </div>
                    <form id="formationForm" class="needs-validation" novalidate action="" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <label for="nom" class="form-label">Nom </label>
                                        <input type="text"
                                            class="form-control @error('nom') is-invalid @enderror"
                                            value="{{ old('nom') }}" name="nom" id="nom"
                                            placeholder="Ex: Sur whatsapp">

                                        @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex flex-row justify-content-between">
                            <button class="btn btn-primary waves-effect waves-light" type="submit">
                                <i class="fa fa-plus-circle"></i>
                                Ajouter
                                </button>
                        </div> <!-- end card footer -->
                    </form>
                </div> --}}
            </div>
            <div class="col-7">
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
                                        <th>Nom</th>
                                        <th>Détails</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <span class="d-flex justify-content-between">
                                                <a href="#" class="btn btn-info btn-sm" title="Voir plus"
                                                    data-toggle="modal" data-target="#edit-modal">
                                                    <i class="fa fa-eye"></i> </a>
                                                <a href="#" class="btn btn-primary btn-sm"
                                                    title="Modifier la eleve" data-toggle="modal"
                                                    data-target="#edit-modal">
                                                    <i class="fa fa-edit"></i> </a>
                                                <form action="" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i
                                                            class="fa fa-trash"></i>
                                                    </button>
                                                </form>

                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
                <!-- end cardaa -->
            </div> <!-- end col -->

        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->


@endsection
