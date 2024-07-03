@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Notes')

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
                    <h4 class="mb-sm-0 font-size-18">Notes</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                            <li class="breadcrumb-item active">Notes</li>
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
                        <h4 class="card-title">Ajouter une Note</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('notes.store') }}" method="POST" class="needs-validation" novalidate>
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        name="name" id="name"
                                        placeholder="Ex: note1, note2, moyenne de note, ...">

                                    @error('name')
                                        <div class="alert alert-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                                <div class="col-md">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="showModalCheckbox"
                                            name="important">
                                        <label class="form-check-label" for="showModalCheckbox">
                                            Voulez-vous ajouter une formule ?
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal modal-lg fade" id="exampleModal" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Ajouter une formule</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="note-saved">

                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Fermer</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-primary waves-effect waves-light" type="submit">
                                    <i class="fa fa-plus-circle"></i> Ajouter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- end card -->
            </div>

            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Liste des Notes</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered nowrap w-100" id="notesTable">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom</th>
                                    <th>Formule</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="listNote">
                                @forelse ($notes as $note)
                                    <tr>
                                        <td>{{ $note->id }}</td>
                                        <td>{{ $note->name }}</td>
                                        <td>
                                            @if ($note->formule)
                                                {{ $note->formule }}
                                            @else
                                                Aucune formule pour cette note
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('notes.edit', $note->id) }}"
                                                class="btn btn-info btn-sm"><i class="fa fa-edit"></i></a>
                                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-danger btn-sm waves-effect waves-light"><i
                                                        class="fa fa-trash"></i></button>
                                            </form>
                                            <a href="javascript:void(0)" data-bs-target="#exampleModal"
                                                class="btn btn-warning btn-sm waves-effect waves-light"
                                                data-bs-toggle="modal"><i class="fa fa-check"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Aucune note disponible.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- end card -->

            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->
</div> <!-- container-fluid -->

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Fetch notes and display in the table
        function fetchNotes() {
            $.ajax({
                url: '{{ route('get-note') }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('.note-saved').empty();
                        $('.note-saved').append(response.html);
                    } else {
                        $('.note-saved').empty();
                        $('.note-saved').append(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        $('#showModalCheckbox').on('change', function() {
            if ($(this).is(':checked')) {
                $('#exampleModal').modal('show');
                $('#formule').empty();
                fetchNotes();
            } else {
                $('#exampleModal').modal('hide');
            }
        });

        $('body').on('click', '.btnNote', function() {
            let noteSlug = $(this).data('slug');
            console.log(noteSlug);
            let formule = $('#formule').val().trim();
            console.log(formule);
            $('#formule').val(formule + noteSlug);
        });

    });
</script>
@endsection
