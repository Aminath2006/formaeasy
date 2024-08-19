<table id="epreuve-table" class="table table-bordered align-middle mb-0">

    <thead>
    <tr>
        <th>N°</th>
        <th>Nom de l'epreuve</th>
        <th>Cours</th>
        <th>Date d'ajout</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody id="epreuve-tbody">
    <input type="hidden" id="epreuves" value="{{json_encode($epreuves)}}">

    @if ($epreuves->isEmpty())
        <tr>
            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
        </tr>
    @else
        @foreach ($epreuves as $epreuve)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $epreuve->nom }}</td>
                <td>{{ $epreuve->cours }}</td>
                <td>{{ $epreuve->created_at->format('D, M Y') }}</td>
                <td class="d-flex">
                    @if($epreuve->file)
                        <span class="d-flex  ms-2 justify-content-between">
                                                            <a target="blank" href="{{ '/storage/'.$epreuve->file }}"
                                                               class="btn btn-info btn-sm" title="Voir plus">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                        </span>
                        <span class="d-flex ms-2 justify-content-between">
                                                            <a download="" href="{{ '/storage/'.$epreuve->file }}"
                                                               class="btn btn-light btn-sm"
                                                               title="Télécharger le fichier">
                                                                <i class="fa fa-download"></i>
                                                            </a>
                                                        </span>
                    @endif
                    <span class="d-flex ml-2 ms-2 justify-content-between">
                                                            <a type="button"
                                                               href="{{route('epreuves.edit', $epreuve->id)}}"
                                                               class="btn btn-primary btn-sm"
                                                               title="Modifier">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                        </span>
                    @if(!$epreuve->file)
                        <span>
                                                            <form class="ms-2"
                                                                  onsubmit="return confirm('Voulez-vous Vraiment Supprimer Cette Formation');"
                                                                  action="{{route('epreuves.destroy', $epreuve->id)}}"
                                                                  method="post">
                                                                @csrf
                                                                <span class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                    title="Supprimer l'épreuve">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                            </span>
                                                        </form>
                                                        </span>
                    @endif


                </td>
            </tr>
        @endforeach
    @endif
    </tbody>

</table>
