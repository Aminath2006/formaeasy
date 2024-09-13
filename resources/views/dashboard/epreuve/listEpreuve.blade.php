<table id="epreuve-table" class="table table-bordered align-middle mb-0">

    <thead>
    <tr>
        <th>N°</th>
        <th>Nom de l'epreuve</th>
        <th>Cours</th>
        <th>Date Limite</th>
        <th>Fichier</th>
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
                <td>{{ $epreuve->date_limite }}</td>
                <td>
                    <form action="" method="POST"
                          enctype="multipart/form-data"
                          class="d-flex justify-content-between">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="">
                                <input class=" " type="file" required
                                       name="file" accept="application/pdf">
                            </div>
                            <input type="hidden" name="id"
                                   value="{{ $epreuve->id }}">
                            <div class="mt-2">
                                <button class="btn btn-primary btn-sm"
                                        type="submit">Soumettre
                                </button>
                            </div>
                        </div>
                    </form>
                    @error('file')
                    <span class="alert alert-danger ">
                                                                    {{$message}}
                                                                </span>
                    @enderror

                </td>
                <td class="d-flex flex-row">
                    @if ($epreuve->file)
                        <span class="ml-4 d-flex justify-content-between">
                                                                <a target="blank"
                                                                   href="{{ '/storage/' . $epreuve->file }}"
                                                                   class="btn btn-info btn-sm" title="Voir plus">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </span>
                        <span class="d-flex justify-content-between mx-2">
                                                                <a download="" href="{{ '/storage/' . $epreuve->file }}"
                                                                   class="btn btn-light btn-sm"
                                                                   title="Télécharger le epreuve">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                            </span>
                    @endif
                </td>
            </tr>
        @endforeach
    @endif
    </tbody>
</table>
