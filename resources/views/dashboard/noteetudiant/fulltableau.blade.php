@section('style')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
@endsection
<table id="table-list" class="table table-editable table-bordered table-nowrap align-middle table-edits">
    <thead>
        <tr style="cursor: pointer;">
            <th>N°</th>
            <th>Nom</th>
            <th>{{ $noteTypeNom }}</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($etudiants as $etudiant)
            @php
                $note =
                    isset($notes[$etudiant->id]) &&
                    $notes[$etudiant->id]->where('note__formules_id', $noteType->id)->first()
                        ? $notes[$etudiant->id]->where('note__formules_id', $noteType->id)->first()->note
                        : 'Pas de note';
            @endphp
            <tr data-id="{{ $etudiant->id }}" style="cursor: pointer;">
                <td data-field="id" style="width: 80px">{{ $loop->iteration }}</td>
                <td data-field="nom" style="width: 531.172px;">{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                <td data-field="{{ $noteTypeNom }}" style="width: 218.066px;">{{ $note }}</td>
                <td style="width: 100px">
                    <a class="btn btn-outline-secondary btn-sm edit" title="Edit">
                        <i class="fas fa-pencil-alt" title="Edit"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-end my-3">
    <button class="btn btn-primary" id="saveChanges" type="button">Save Changes</button>
</div>

@section('scripts')
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function() {
            // Activer l'édition sur les colonnes de note avec un double-clic
            $('#table-list').on('dblclick', 'td[data-field="{{ $noteTypeNom }}"]', function() {
                var $td = $(this);
                var currentValue = $td.text();

                // Créer un input pour éditer la note
                var $input = $('<input>', {
                    type: 'numeric',
                    class: 'form-control input-sm',
                    value: currentValue,
                    keypress: function(event) {
                        if (event.which < 48 || event.which > 57) {
                            event.preventDefault(); // Permettre uniquement les chiffres
                        }
                    },
                    blur: function() {
                        var newValue = $input.val();
                        $td.text(newValue); // Mettre à jour la valeur de la cellule
                        // Vous pouvez également envoyer une requête AJAX ici pour sauvegarder la nouvelle valeur dans la base de données
                    },
                    keydown: function(event) {
                        if (event.keyCode == 13) { // Touche Enter
                            $input.blur();
                        }
                    }
                });

                // Remplacer le contenu de la cellule par l'input
                $td.html($input);
                $input.focus();
            });

            // Activer l'édition via le bouton "Edit"
            $('#table-list').on('click', 'a.edit', function() {
                var $td = $(this).closest('tr').find('td[data-field="{{ $noteTypeNom }}"]');
                $td.dblclick();
            });
        });
    </script>
@endsection
