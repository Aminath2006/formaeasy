<option value="{{null}}">Sélectionner Une Plannification</option>

@forelse ($plannifications as $plannification)

    <option  data-data-debut="{{$plannification->date_debut}}" data-data-fin="{{$plannification->date_fin}}" value="{{ $plannification->id }}">{{ $plannification->nom }}</option>
@empty
    <option value="{{null}}">Sélectionner Une Plannification</option>
@endforelse
