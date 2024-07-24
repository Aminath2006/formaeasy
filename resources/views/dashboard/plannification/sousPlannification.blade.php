<div class="container">
    <div class="col-md-6">
        {{$plannification->nom}}
    </div>
    <ul>
        @foreach($sous_plannifications as $sous_plannification)
            <li>{{$sous_plannification->nom}}</li>
        @endforeach
    </ul>
</div>
