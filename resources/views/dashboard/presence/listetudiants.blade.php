@forelse ($etudiants as $etudiant)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
        <td>{{ $etudiant->sexe }}</td>
        <td>
            <div class="form-check form-switch" style="--bs-form-switch-width:60px;--bs-form-switch-height:24px">
                <input class="form-check-input statut-check" type="checkbox" role="switch"
                    id="switchCheck{{ $etudiant->id }}" data-etudiant-id="{{ $etudiant->id }}" />
                <input type="hidden" id="statut{{ $etudiant->id }}" name="etudiants[{{ $etudiant->id }}][statut]"
                    value="0">
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">Aucun étudiant n'est affecté à ce module</td>
    </tr>
@endforelse
<div class="d-flex justify-content-end my-3">
    <button class="btn btn-primary" id="enregistrerPresence" type="button">Enregistrer</button>
</div>
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.statut-check').change(function() {
                var etudiantId = $(this).data('etudiant-id');
                var statutInput = $('#statut' + etudiantId);
                if ($(this).is(':checked')) {
                    statutInput.val(1);
                } else {
                    statutInput.val(0);
                }
            });
        });
    </script>
@endsection
