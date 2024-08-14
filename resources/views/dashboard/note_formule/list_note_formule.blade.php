<div class="d-flex my-2 ">
    @foreach ($notes as $note)
        <div class="col my-1">
            <button class="btn btn-info btn-sm btnNote" type="button" data-id="{{ $note->id }}"
                data-slug="{{ $note->slug }}">{{ $note->name }}</button>
        </div>
    @endforeach
</div>
<form action="{{ route('notes_formule.update') }}" method="post">
    @csrf
    @method('PUT')
    <input type="hidden" name="id" id="note_id">
    
    <div class="formule">
        <textarea name="formule" id="formule" cols="30" rows="4" class="form-control" value=""
            placeholder="Ex : (Note1+Note2)/2 ,..."></textarea>
    </div>
    <div class="d-flex justify-content-end my-2">
        <button type="submit" class="btn btn-primary"><i class="fa fa-save mx-1"></i>Enregistrer</button>
    </div>
</form>
