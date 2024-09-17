<div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel">Plannification : {{ $plannification->nom }}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <div class="row">
        <!-- Card for sous-plannifications table -->
        <div class="col-md">
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Sous-plannifications</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Nom</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- <tr>
                                                <td>Nouveau <span><i data-id="0" class="fa fa-plus-circle s_plannification_li_new"></i></span></td>
                                            </tr> --}}
                                @foreach($sous_plannifications as $sous_plannification)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $sous_plannification['nom'] }}</td>
                                    <td class="d-flex flex-row">
                                        <form id="deleteForm" action="{{ route('plannifications.destroy', $sous_plannification['id']) }}" method="POST" data-id="{{ $sous_plannification['id'] }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

