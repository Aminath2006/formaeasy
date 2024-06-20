@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails du module')

<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Détails du module</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('modules.index') }}">Modules</a></li>
                            <li class="breadcrumb-item active">Détails</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Module: {{ $modules->nom }}</h4>
                    </div>
                    <div class="card-body">
                        <b class="text-decoration-underline fs-5">Nom</b>
                        <p> {{ $modules->nom }}</p>
                        <b class="text-decoration-underline fs-5">Description</b>
                        <p> {{ $modules->description }}</p>
                        <b class="text-decoration-underline fs-5">Prix</b>
                        <p> {{ $modules->prix }}</p>
                        <a href="{{ route('modules.index') }}" class="btn btn-primary">Retour à la liste</a>
                    </div>
                </div>
            </div>
        </div> <!-- end row -->

        {{-- <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des cours</h4>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-5">
                            <label for="formationSelect" class="form-label">Formation</label>
                            <input type="text" class="form-control" hidden id="formationSelect" value="{{ $formations }}">
                        </div>
                        <div class="col-md-5">
                            <label for="moduleSelect" class="form-label">Module</label>
                            <input type="text" class="form-control" hidden id="moduleSelect" value="{{ $modules }}">
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Liste des cours</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>N°</th>
                                                        <th>Nom</th>
                                                        <th>Détails</th>
                                                        <th>Prix</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="courseTableBody">
                                                    <!-- Les cours seront chargés ici via AJAX -->
                                                </tbody>
                                            </table>
                                        </div> <!-- end table-responsive-->
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Cours ajoutés</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>N°</th>
                                                        <th>Nom</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="body-course">
                                                    <!-- Les cours ajoutés seront chargés ici via AJAX -->
                                                </tbody>
                                            </table>
                                        </div> <!-- end table-responsive-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- container-fluid -->
                </div>
            </div>
        </div> --}}
    </div>
</div>
<!-- End Page-content -->

@endsection


{{-- @section('scripts')
<script>
    $(document).ready(function() {
        $('#formationSelect').change(function() {
            let formationId = $(this).val();

            if (formationId) {
                $.ajax({
                    url: '{{ url("getModules") }}/' + formationId,
                    method: 'GET',
                    success: function(data) {
                        let moduleSelect = $('#moduleSelect');
                        moduleSelect.empty().append('<option value="" selected disabled>Choisissez un module</option>');

                        data.modules.forEach(module => {
                            moduleSelect.append('<option value="' + module.id + '">' + module.nom + '</option>');
                        });
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }
        });

        $('#moduleSelect').change(function() {
            let moduleId = $(this).val();

            if (moduleId) {
                $.ajax({
                    url: '{{ url("getCourses") }}/' + moduleId,
                    method: 'GET',
                    success: function(data) {
                        let courseTableBody = $('#courseTableBody');
                        let bodyCourse = $('#body-course');
                        courseTableBody.empty();
                        bodyCourse.empty();

                        data.courses.forEach((course, index) => {
                            courseTableBody.append(`
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${course.nom}</td>
                                    <td>${course.description.substring(0, 30)}...</td>
                                    <td>
                                        <button id="addCourse${course.id}" data-course="${course.id}" data-module="${moduleId}" class="btn btn-primary btn-sm addCourse ${course.existe ? 'hiddenElement' : ''}" title="Ajouter cours">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                        <button id="removeCourse${course.id}" data-course="${course.id}" data-module="${moduleId}" class="btn btn-danger btn-sm removeCourse ${!course.existe ? 'hiddenElement' : ''}" title="Retirer cours">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                            `);

                            if (course.existe) {
                                bodyCourse.append(`
                                    <tr id="courseRow${course.id}">
                                        <td>${index + 1}</td>
                                        <td>${course.nom}</td>
                                    </tr>
                                `);
                            }
                        });

                        bindCourseActions();
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }
        });

        function bindCourseActions() {
            $('.addCourse').click(function() {
                let courseId = $(this).data('course');
                let moduleId = $(this).data('module');

                $.ajax({
                    url: '{{ route("associerCours") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        cours_id: courseId,
                        module_id: moduleId
                    },
                    success: function(response) {
                        if (response.attacher) {
                            $('#addCourse' + courseId).addClass('hiddenElement');
                            $('#removeCourse' + courseId).removeClass('hiddenElement');
                            $('#body-course').append('<tr id="courseRow' + courseId + '"><td>' + ($('#body-course tr').length + 1) + '</td><td>' + response.nom + '</td></tr>');
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });

            $('.removeCourse').click(function() {
                let courseId = $(this).data('course');
                let moduleId = $(this).data('module');

                $.ajax({
                    url: '{{ route("dissocierCours") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        cours_id: courseId,
                        module_id: moduleId
                    },
                    success: function(response) {
                        if (!response.attacher) {
                            $('#addCourse' + courseId).removeClass('hiddenElement');
                            $('#removeCourse' + courseId).addClass('hiddenElement');
                            $('#courseRow' + courseId).remove();
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        }
    });
</script>
@endsection --}}
