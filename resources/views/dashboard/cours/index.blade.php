@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'cours')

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

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Cours</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Cours</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Ajouter un cours</h4>
                        </div>
                        <form id="coursForm" class="needs-validation" novalidate action="/cours" method="post">
                            @csrf
                            <div class="card-body">
                                <div class="container">
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="nom" class="form-label">Nom</label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                   value="{{ old('nom') }}" name="nom" id="nom"
                                                   placeholder="Nom du cours">

                                            @error('nom')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-12">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control @error('Description') is-invalid @enderror"
                                                      name="description" id="description"
                                                      placeholder="Description du cours">{{ old('Description') }}</textarea>

                                            @error('Description')
                                            <div class="my-4">
                                                <span class="alert alert-danger">{{ $message }}</span>
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="d-flex ">
                                        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
                                            <i class="fa fa-plus-circle"></i> Ajouter
                                        </button>
                                    </div>
                                </div> <!-- end container -->
                            </div>
                        </form> <!-- end form -->
                    </div>
                </div>
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Liste des cours</h4>
                        </div>
                        <div class="card-body">
                            <div class="row d-flex align-items-center justify-content-between">
                                <form class="app-search d-none d-lg-block">

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="row">


                                                <div class="row">
                                                    <div class="col-8">
                                                        <div class="position-relative">
                                                            <input type="text" name="search"
                                                                   @if(isset($q)) value = "{{$q}}"
                                                                   @endif
                                                                   class="form-control"
                                                                   placeholder="Search...">
                                                            <button class="btn btn-primary" name="sort" type="submit"><i
                                                                    class="bx bx-search-alt align-middle"></i></button>
                                                        </div>
                                                    </div>

                                                    <div class="col-2">
                                                        <div
                                                            class="row d-flex align-items-center justify-content-between">
                                                            <div class="col-6">
                                                                <button class="btn btn-primary"
                                                                        title="Réinitialiser le Filtre" type="submit"
                                                                        name="reset"><i
                                                                        class="fa fa-sync-alt"> </i></button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <button class="btn btn-light waves-effect waves-light me-2"
                                                    title="Exporter"
                                                    type="submit"
                                                    name="print">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                            </button>
                                        </div>

                                    </div>
                                </form>


                            </div>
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
                                    @forelse ($cours as $key => $cours)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $cours->nom }}</td>
                                            <td class="scrollable-{{ $cours->id }}"
                                                data-full-text="{{ $cours->description }}">{{ mb_substr($cours->description, 0, 30) . '...' }}</td>
                                            <td>
                                                <span class="d-flex justify-content-between">
                                                    <a href="{{ route('cours.show', $cours->id) }}"
                                                       class="btn btn-info btn-sm" title="Voir plus">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('cours.edit', $cours->id) }}"
                                                       class="btn btn-primary btn-sm" title="Modifier le cours">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('cours.destroy', $cours->id) }}"
                                                          method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i
                                                                class="fa fa-trash"></i></button>
                                                    </form>
                                                </span>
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
                    <!-- end card -->
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('td[class^="scrollable-"]').hover(
                function () {
                    // Lorsque la souris survole la cellule
                    let fullText = $(this).data('full-text');
                    $(this).data('short-text', $(this).text());  // Sauvegarder le texte court
                    $(this).text(fullText);
                    $(this).parent('tr').css('height', 'auto');  // Augmenter la hauteur de la ligne si nécessaire
                },
                function () {
                    // Lorsque la souris quitte la cellule
                    let shortText = $(this).data('short-text');
                    $(this).text(shortText);
                    $(this).parent('tr').css('height', '');  // Réinitialiser la hauteur de la ligne
                }
            );
        });
    </script>
@endsection
