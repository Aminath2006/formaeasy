@if ($emargements->isEmpty())
    <tr>
        <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
    </tr>
@else
    @foreach ($emargements as $emargement)
        <tr class="text-center">
            <td>{{ $loop->iteration }}</td>
            <td class="text-center">
                <input type="checkbox" class="form-check-input checked" data-montant="{{$emargement->montant}}"
                       name="{{$emargement->id}}" id="checked-{{$emargement->id}}">
            </td>
            <td>{{ $emargement->formation_module_cours->cours->nom }} </td>
            <td>{{ $emargement->duration }}</td>
            <td>{{ $emargement->created_at }}</td>
            <td>{{$emargement->montant}}</td>



        </tr>
        @error('emargements_id')
        <div class=" my-4 ">
            <span class="alert alert-danger">{{ $message }}</span>
        </div>
        @enderror
    @endforeach
@endif
