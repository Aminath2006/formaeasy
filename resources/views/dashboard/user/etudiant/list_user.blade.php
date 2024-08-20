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
                                <div class="col-8">
                                    <h4 class="card-title">Liste des etudiants utilisateurs </h4>
                                </div>
                                <div class="col-2">
                                    <input type="text" id="search" class="form-control" placeholder="Search Users..."
                                        onfocus="this.value='' ">
                                </div>
                                <div class="col-1">
                                    <form action="{{route('user.list-etudiant-pdf')}}" method="post">
                                        @csrf
                                        <input type="hidden" name="q" id="q">
                                        <button class="btn btn-sm btn-light waves-effect waves-light me-2"
                                                title="Exporter" type="submit" name="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                            <span>Exporter</span>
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
        $(document).ready(function() {
            $("#search").on("keyup", function() {
                // On recupère la valeur saisie par l'utilisateur dans le champ de recherche
                $query = $(this).val();
                // On envoie une requête Ajax GET vers l'URL de recherche avec la valeur saisie comme paramêtre
                $.ajax({
                    url: "{{ route('user.searchlist') }}",
                    type: 'GET',
                    data: {
                        'search': $query,
                        'type': type
                    },
                    success: function(response) {
                        $('#list-etudiant').empty();
                        $('#list-etudiant').append(response.html);
                        $('#q').val(query);
                    }
                });
            });

            $('#etudiant-table').DataTable({
                searching: false, // Désactiver la barre de recherche
                lengthChange: false,
                info: false,
                paging: false,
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
                        showNotification('error', 'Erreur', "Une erreur s'est produite. Veuillez réessayer.");

                    }
                });
            });
        });
    </script>
@endsection
