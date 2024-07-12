<option value=""> Choisissez votre cour</option>
@foreach($cours as $cour)
    <option value="{{$cour->id}}">{{$cour->nom}}</option>
@endforeach


