<option value="{{null}}">Sélectionner une plannification</option>

@forelse ($plannifications as $plannification)
    <option  data-date-debut="{{$plannification->date_debut}}" data-date-fin="{{$plannification->date_fin}}" value="{{ $plannification->id }}">{{ $plannification->nom }}</option>
@empty
    <option value="{{null}}">Aucune plannification pour cette formation</option>
@endforelse
