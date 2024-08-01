@extends('dashboard.layouts.master')

@section('title', 'Présences')

@section('style')
    <style>
        .select2-container--dark .select2-selection--single {
            background-color: #494c4b;
            border: 1px solid #313533;
            color: #fff;
        }

        .select2-container--dark .select2-dropdown {
            background-color: #313533;
            border: 1px solid #313533;
            color: #fff;
        }

        .select2-container--dark .select2-results__option {
            background-color: #313533;
            color: #fff;
        }

        .select2-container--dark .select2-results__option--highlighted {
            background-color: #313533;
        }

        .select2-selection__arrow {
            background-color: #f1f6f3;
        }
    </style>
@endsection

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
                        <h4 class="mb-sm-0 font-size-18">Présences</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Présences</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row my-4">
                <div class="col-md-5">
                    <label for="formation_module_cours">Formation | Module | Cours</label>
                    <select name="fmc" class="form-select" id="formation_module_cours">
                        <option value="" selected>Choisir le module</option>
                        @forelse ($formation_module_cours as $fmc)
                            <option value="{{ $fmc['id'] }}">
                                {{ $fmc['nom'] }}</option>
                        @empty
                            <option value="" disabled>Aucun module ne vous a été assigné</option>
                        @endforelse
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" class="form-control">
                </div>

                <div class="col-md-3">
                    <label for="statut">Statut</label>
                    <select name="statut" class="form-select" id="statut">
                        <option value="" selected>Choisir le statut</option>
                        <option value="1">Présent(e)</option>
                        <option value="0">Absent(e)</option>
                    </select>
                </div>
                <div class="col-md">
                    <br>
                    <button id="filter" class="btn btn-primary"><strong><i
                                class="bx bx-filter-alt me-2"></i>Filtrer</strong></button>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-md">
                                <h4 class="card-title">Liste de présences</h4>
                            </div>
                            <div class="col-md-5 d-none justify-content-end" id="search-box">
                                <form id="search-form">
                                    <div class="input-group">
                                        <input type="text" name="search" id="search" class="form-control"
                                            placeholder="Rechercher un étudiant">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="bx bx-search-alt align-middle"></i>
                                        </button>
                                    </div>
                                </form>
                                <button id="download" class="btn btn-light mx-2">
                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0" id="presence-table">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Nom complet</th>
                                        <th>Sexe</th>
                                        <th>Date</th>
                                        <th>Présent</th>
                                    </tr>
                                </thead>
                                <tbody id="listepresence">
                                    <tr>
                                        <td colspan="5" class="text-center">Aucune donnée dans le tableau </td>
                                    </tr>
                                    <!-- Les étudiants seront injectés ici via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            var search;
            $('#search-form').on('submit', function(e) {
                e.preventDefault();
                fetchPresences();
            });

            function fetchPresences(url = "{{ route('filter-presences-personnel') }}") {
                var formation_module_cours = $('#formation_module_cours').val();
                var statut = $('#statut').val();
                var date = $('#date').val();
                var etudiant = $('#search').val();
                search = etudiant;
                if (!formation_module_cours) {
                    $('#search-box').addClass('d-none');
                    Toastify({
                        text: 'Veuillez choisir Formation | Module | Cours',
                        duration: 3000,
                        close: true,
                        backgroundColor: "#c6a70c",
                    }).showToast();
                } else {
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            formation_module_cours: formation_module_cours,
                            statut: statut,
                            date: date,
                            etudiant: etudiant
                        },
                        success: function(response) {
                            $('#listepresence').html(response.html);
                            $('#search').val('');
                            bindPaginationLinks();
                            if (response.success) {
                                $('#search-box').removeClass('d-none');
                                $('#search-box').addClass('d-flex');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur lors du filtrage des présences:', error);
                        }
                    });
                }
            }

            function bindPaginationLinks() {
                $('#listepresence').on('click', '.pagination a', function(e) {
                    e.preventDefault();
                    var url = $(this).attr('href');
                    fetchPresences(url);
                });
            }

            $('#filter').click(function() {
                $('#listepresence').empty();
                fetchPresences();
            });

            bindPaginationLinks();

            $('#download').on('click', function(e) {
                e.preventDefault();

                // Récupération des valeurs des champs du formulaire
                var formation_module_cours = $('#formation_module_cours').val();
                var statut = $('#statut').val();
                var date = $('#date').val();
                var etudiant = $('#search').val();

                // Création d'un formulaire dynamique
                var form = $('<form>', {
                    'action': "{{ route('download.presence_personnel.pdf') }}", // URL de votre fonction
                    'method': 'GET'
                });

                // Ajout du token CSRF
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_token',
                    'value': "{{ csrf_token() }}"
                }));

                // Ajout des champs de données
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'formation_module_cours',
                    'value': formation_module_cours
                }));
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'statut',
                    'value': statut
                }));
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'date',
                    'value': date
                }));
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': 'etudiant',
                    'value': search
                }));

                // Ajout du formulaire au corps du document et soumission
                form.appendTo('body').submit();
            });

        });
    </script>
@endsection
