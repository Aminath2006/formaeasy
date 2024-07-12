@foreach ($presences as $presence)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $presence->etudiant->nom }} {{ $presence->etudiant->prenom }}</td>
        <td>{{ $presence->etudiant->sexe }}</td>
        <td>{{ ucfirst($presence->created_at->translatedFormat('l j F Y à H:i')) }}</td>
        <td>
            <div class="form-check form-switch" style="--bs-form-switch-width:60px;--bs-form-switch-height:24px">
                <input class="form-check-input statut-check" type="checkbox" disabled role="switch"
                    {{ $presence->statut ? 'checked' : '' }}>
            </div>
        </td>
        <!-- Formater la date en français -->
    </tr>
@endforeach
