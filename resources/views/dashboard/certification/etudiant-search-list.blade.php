@if(isset($etudiants) && $etudiants != [])
    @foreach($etudiants as  $etudiant)
        <tr>
            <td>{{$etudiant->nom}}</td>
            <td>{{$etudiant->prenom}}</td>
            <td>
                <form action="{{route('certification.generate')}}" method="post">
                    @csrf
                    <input type="hidden" name="formation" value="{{$curr_formation->id}}">
                    <input type="hidden" name="module" value="{{$curr_module->id}}">
                    <input type="hidden" name="etudiant" value="{{$etudiant->id}}">
                    <button title="Générer le certificat" class="btn-primary btn">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
@elseif($etudiants == [])
    <tr>
        <td>Aucun Élément à Aficher ici</td>
    </tr>

@endif
