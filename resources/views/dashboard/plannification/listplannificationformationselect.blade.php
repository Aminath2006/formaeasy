<option value="{{null}}">Sélectionner Une Plannification</option>

@forelse ($plannifications as $plannification)

    <option value="{{ $plannification->id }}">{{ $plannification->nom }}</option>
@empty
    <option value="{{null}}">Sélectionner Une Plannification</option>
@endforelse
