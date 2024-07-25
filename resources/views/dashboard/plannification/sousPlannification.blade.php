<div class="modal-header">
    <h5 class="modal-title" id="exampleModalLabel"> {{$plannification->nom}}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">

    <div class="row">
        <div class="col-4">
            <div class="table-responsive-md">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        Nouveau <span><i data-id="0"
                                         class="fa fa-plus-circle s_plannification_li_new"></i></span>
                    </tr>
                    @foreach($sous_plannifications as $sous_plannification)
                        <tr>
                            <td>{{$sous_plannification['nom']}}</td>
                            <td><i data-id="{{$sous_plannification['id']}}"
                                   data-nom="{{$sous_plannification['nom']}}"
                                   data-date-debut="{{$sous_plannification['date_debut']}}"
                                   data-date-fin="{{$sous_plannification['date_fin']}}"
                                   class="fa fa-edit s_plannification_li"></i></td>

                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-8">
            <form action="{{route('plannification.editing')}}" method="post">
                @csrf
                <input type="hidden" id="plan_id" name="plannification_id" value="{{$plannification->id}}">
                <input type="hidden" id="sous_plan_id" name="sous_plannification_id">
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" required value="{{ old('nom') }}"
                           name="nom" id="sous_plan_nom" placeholder="Nom de la plannification">
                    <div class="alert alert-danger d-none my-2" id="error-nom"></div>
                </div>
                <div class="mb-3">
                    <label for="date_debut" class="form-label">Date de début</label>
                    <input type="date" class="form-control" required value="{{ old('date_debut') }}"
                           name="date_debut" id="sous_plan_date_debut" min="{{$plannification->date_debut}}"
                           max="{{$plannification->date_fin}}">
                    <div class="alert alert-danger d-none my-2" id="error-date_debut"></div>
                </div>
                <div class="mb-3">
                    <label for="date_fin" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" min="{{$plannification->date_debut}}"
                           max="{{$plannification->date_fin}}" required value="{{ old('date_fin') }}"
                           name="date_fin" id="sous_plan_date_fin">
                    <div class="alert alert-danger d-none my-2" id="error-date_fin"></div>
                </div>
                <div class="d-flex justify-content-center">
                    <button class="btn btn-primary waves-effect waves-light" id="btn-submit"
                            type="submit">
                        <i class="fa fa-plus-circle" id="icon"></i> <span id="button-spam">Ajouter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>


</div>


