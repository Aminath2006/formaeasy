@extends('dashboard.layouts.master')
@section('title', 'etudiants')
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

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Etudiants</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Etudiants</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <div class="row d-flex align-items-center justify-content-between">
                                <div class="col-7">
                                    <h4 class="card-title">Liste des etudiants utilisateurs </h4>
                                </div>
                                <div class="col-3">
                                    <form action="{{ route('user.searchlist') }}" class="app-search d-none d-lg-block">
                                        <div class="col">
                                            <div class="position-relative">
                                                <input type="hidden" name="type" value="etudiant">
                                                <input type="text" id="search" name="search" class="form-control"
                                                    value="{{ old('search', $search) }}"
                                                    placeholder="Rechercher un utilisateur">
                                                <button class="btn btn-primary" type="submit"><i
                                                        class="bx bx-search-alt align-middle"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-2 text-right">
                                    <form action="{{ route('user.list-etudiant-pdf') }}" id="pdfForm" method="post">
                                        @csrf
                                        <input type="hidden" name="q" id="q">
                                        <button class="btn btn-light waves-effect waves-light" title="Exporter"
                                            type="submit" name="print">
                                            <i class="fa fa-file-pdf me-2"></i> Exporter
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="etudiant-table" class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom complet</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="list-etudiant">
                                        @if ($etudiants->count() == 0)
                                            <tr>
                                                <td colspan="5" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @else
                                            @foreach ($etudiants as $etudiant)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                                                    <td>{{ $etudiant->user->email }}</td>
                                                    <td>{{ $etudiant->telephone }}</td>
                                                    <td class="status{{ $etudiant->id }}">
                                                        @if ($etudiant->user->is_active == 1)
                                                            <span class="badge h4 bg-success">Actif</span>
                                                        @else
                                                            <span class="badge h4 bg-danger">Inactif</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('user.detail-etudiant', $etudiant->id) }}"
                                                            class="btn btn-primary btn-sm waves-effect waves-light addaccount"
                                                            data-id="{{ $etudiant->id }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <button type="button" title="Desactiver le compte"
                                                            id="active{{ $etudiant->id }}"
                                                            data-etudiant="{{ $etudiant->id }}"
                                                            class="btn btn-success btn-sm statuscompte @if ($etudiant->user->is_active == 1) hiddenElement @endif">
                                                            <i class="fa fa-unlock"></i>
                                                        </button>

                                                        <button type="button" title="Activer le compte"
                                                            id="desactive{{ $etudiant->id }}"
                                                            data-etudiant="{{ $etudiant->id }}"
                                                            class="btn btn-danger btn-sm statuscompte @if ($etudiant->user->is_active == 0) hiddenElement @endif">
                                                            <i class="fa fa-lock"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end card -->
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>
        <!-- end row -->
    </div>
@endsection

@section('scripts')
    <script>
        var type = 'etudiant';
        $('#etudiant-table').DataTable({
            searching: false, // Désactiver la barre de recherche
            lengthChange: false,
            info: false,
            paging: false,
        });

        $('#pdfForm').on('submit', function(e) {
            e.preventDefault(); // Empêche la soumission par défaut du formulaire

            var q = $('#search').val();

            if (q != '') {
                $('#q').val(q);
            }

            this.submit(); // Soumet le formulaire une seule fois
        });

        $('body').on('click', '.statuscompte', function() {
            var etudiant_id = $(this).data('etudiant');
            var $this = $(this);
            var action = $this.hasClass('btn-success') ? 'remove' : 'add';

            $.ajax({
                type: 'POST',
                url: "{{ route('user.status-compte') }}",
                data: {
                    etudiant_id: etudiant_id,
                    type: type,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        if (response.is_active) {
                            $(`#active${etudiant_id}`).addClass('hiddenElement');
                            $(`#desactive${etudiant_id}`).removeClass('hiddenElement');
                            $(`.status${etudiant_id}`).empty();
                            $(`.status${etudiant_id}`).append(
                                '<span class="badge h4 bg-success">Actif</span>');
                        } else {
                            $(`#active${etudiant_id}`).removeClass('hiddenElement');
                            $(`#desactive${etudiant_id}`).addClass('hiddenElement');
                            $(`.status${etudiant_id}`).empty();
                            $(`.status${etudiant_id}`).append(
                                '<span class="badge h4 bg-danger">Inactif</span>');
                        }

                        showNotification('success', 'Succès', response.message);

                    } else {
                        showNotification('error', 'Erreur', response.message);

                    }
                },
                error: function(xhr, status, error) {
                    showNotification('error', 'Erreur',
                        "Une erreur s'est produite. Veuillez réessayer.");

                }
            });
        });
    </script>
@endsection
