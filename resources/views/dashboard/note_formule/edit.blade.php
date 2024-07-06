@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Modifier la Note')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Modifier la Note</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('notes.update', $note->id) }}" method="POST" class="needs-validation"
                            novalidate>
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        name="name" id="name" value="{{ old('name', $note->name) }}"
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
                                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body" id="modal-body">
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
                                    <i class="fa fa-save"></i> Mettre a jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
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
            $('#formule').empty();
            $('#exampleModalLabel').text('Formule');
            $('#exampleModal').modal('show');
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
</script>
@endsection
