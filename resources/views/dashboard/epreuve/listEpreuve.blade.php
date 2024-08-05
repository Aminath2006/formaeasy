@if ($epreuves->isEmpty())
    <tr>
        <td colspan="7" class="text-center">Aucune donnée dans le tableau
        </td>
    </tr>
@else
    @foreach ($epreuves as $epreuve)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $epreuve->nom }}</td>
            <td>{{ $epreuve->cours->nom }}</td>
            <td>{{ $epreuve->date_limite }}</td>
            <td class="d-flex flex-row">
                @if ($epreuve->file)
                    <span class="d-flex justify-content-between">
                        <a target="blank" href="{{ '/storage/' . $epreuve->file }}" class="btn btn-info btn-sm"
                            title="Voir plus">
                            <i class="fa fa-eye"></i>
                        </a>
                    </span>
                    <span class="d-flex justify-content-between mx-2">
                        <a download="" href="{{ '/storage/' . $epreuve->file }}" class="btn btn-light btn-sm"
                            title="Télécharger le epreuve">
                            <i class="fa fa-download"></i>
                        </a>
                    </span>
                @else
                    Aucune Epreuve Uploader
                @endif
            </td>
        </tr>
    @endforeach
@endif
