<form id="enseignantForm" class="needs-validation" novalidate action="{{ route('user.update') }}" method="post"
      enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="container">
        <input type="hidden" class="form-control" name="personnel" value="{{ $account->id }}">
        <input type="hidden" class="form-control" name="type" value="{{$account->type}}">
        <label for="oldemail" class="form-label">Old email</label>
        <input type="text" name="oldemail" value="{{ $account->user->email }}" class="form-control mb-2" disabled
               readonly>
        <div class="row mb-1">
            <div class="col-md-12">
                <label for="email" class="form-label">New email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" name="email" id="email" placeholder="Ex : qy6Vj@example.com">
                @error('email')
                <div class="my-4">
                    <span class="alert alert-danger">{{ $message }}</span>
                </div>
                @enderror
            </div>
        </div>
    </div> <!-- end container -->
    <div class="d-flex justify-content-between">
        <button type="button" class="btn btn-light my-2" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary waves-effect waves-light my-2" type="submit">
            <i class="fa fa-save"></i> Modifier
        </button>
    </div>
</form> <!-- end col -->
