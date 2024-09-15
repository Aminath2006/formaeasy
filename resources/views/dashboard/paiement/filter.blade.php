@if ($emargements->isEmpty())
    <tr>
        <td colspan="6" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($emargements as $emargement)
    <tr class="text-center">
        <td>{{ $loop->iteration }}</td>
        <td class="d-flex flex-row  border-0 text-justify">
            <input type="checkbox" class="form-check-input mx-3 checked"
                data-montant="{{ $emargement->montant }}"
                name="{{ $emargement->id }}" id="select-all{{ $emargement->id }}">
            <label for="select-all{{ $emargement->id }}">{{ $emargement->formation_module_cours->cours->nom }}</label>
        </td>
        <td>{{ $emargement->duration }}</td>
        <td>{{ $emargement->created_at->format('d-m-Y') }}</td>
        <td>{{ $emargement->montant }}</td>
    </tr>
        @error('emargements_id')
        <div class=" my-4 ">
            <span class="alert alert-danger">{{ $message }}</span>
        </div>
        @enderror
    @endforeach
@endif

