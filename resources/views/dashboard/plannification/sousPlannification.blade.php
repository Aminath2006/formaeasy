<div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel">Plannification : {{ $plannification->nom }}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <div class="row">
        <!-- Card for sous-plannifications table -->
        <div class="col-md">
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Sous-plannifications</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom</th>
                                    <th>Date de debut</th>
                                    <th>Date de fin</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sous_plannifications as $sous_plannification)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $sous_plannification['nom'] }}</td>
                                    <td>{{ $sous_plannification['date_debut'] }}</td>
                                    <td>{{ $sous_plannification['date_fin'] }}</td>
                                    <td class="d-flex flex-row">
                                        <form id="deleteFormSousPlannification"
                                            action="{{ route('plannifications.destroy', $sous_plannification['id']) }}"
                                            method="POST" data-id="{{ $sous_plannification['id'] }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- @section('scripts')
<script>
     $('body').on('submit', '#deleteFormSousPlannification', function(e) {
            e.preventDefault(); // Empêche le rechargement de la page

            let form = $(this);
            let plannifId = form.data('id'); // Récupérer l'ID de la sous-plannification

            if (confirm('Êtes-vous sûr de vouloir supprimer cette sous-plannification ?')) {
                $.ajax({
                    url: form.attr('action'), // URL de la route de suppression
                    type: 'DELETE', // Correction: Ajout de la virgule ici
                    data: {
                        _token: '{{ csrf_token() }}', // Ajoutez le jeton CSRF ici
                        id: plannifId
                    }
                    , success: function(response) {
                        if (response.success) {
                            showNotification('success', 'Succès', 'La sous-plannification a été supprimée avec succès.');
                            // Retirer la ligne du tableau
                            form.closest('tr').remove();
                        } else {
                            showNotification('error', 'Erreur', response.message || 'Une erreur est survenue lors de la suppression.');
                        }
                    }
                    , error: function(xhr) {
                        showNotification('error', 'Erreur', 'Impossible de supprimer la sous-plannification. Veuillez réessayer.');
                        console.log(xhr.responseText);
                    }
                });
            }
        });
</script>
@endsection --}}
