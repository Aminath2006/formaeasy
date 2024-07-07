 <div class="row my-3 ">
     @foreach ($notes as $note)
         <div class="col my-1">
             <button class="btn btn-info btn-sm waves-light btnNote" type="button" data-id="{{ $note->id }}"
                 data-slug="{{ $note->slug }}">{{ $note->name }}</button>
         </div>
     @endforeach
 </div>
 <div class="formule">
     <textarea name="formule" id="formule" cols="30" rows="4" class="form-control" value="{{ old('formule',$note->formule) }}">

    </textarea>
 </div>

