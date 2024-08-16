<form action="{{ route('save-comptabilite-etudiant') }}" method="post">
    @csrf
    @method('POST')
    <div class="row">
        <div class="col-6 mt-2 ">
            <label for=""> Scolarité totale </label>
            <input type="text" class="form-control" value="{{ $comptabilite->montant }}" disabled>
        </div>
        <div class="col-6 mt-2 ">
            <label for=""> Scolarité restante </label>
            <input type="text" class="form-control" id="montant-restant"
                value="{{ $comptabilite->montant - $comptabilite->payer }}" disabled>
        </div>

        {{--        @if ($payerParTrancheExiste) --}}
        {{--            <div class="col-12 mt-2" > --}}
        {{--                <label for=""> Pour quel tranche voulez vous faire le versemment </label> --}}
        {{--                <select multiple id="exampleselect" --}}
        {{--                        name="native-select" placeholder="Native Select" --}}
        {{--                        data-search="false" data-silent-initial-value-set="true" --}}
        {{--                > --}}
        {{--                    @foreach ($payerParTranche as $key => $tranche) --}}
        {{--                        <option data-montant="{{ $tranche->montant }}" value="{{ $tranche->id }}">{{ $tranche->nom }}</option> --}}
        {{--                    @endforeach --}}
        {{--                </select> --}}
        {{--            </div> --}}
        {{--        @endif --}}
        <div class="col-12 mt-2">
            <label for="">Effectuer un paiement</label>
            <input type="number" class="form-control" value="" id="montant-insere" name="montant">
        </div>
        <input type="hidden" name="idcomptabiliter" value="{{ $comptabilite->id }}">
        <div class="mt-4">
            <button type="submit" class="btn btn-primary" id="valider">Valider</button>
        </div>
    </div>
</form>

<style>
    #exampleselect {
        max-width: 100%;
        background-color: black;
    }
</style>

<script>
    VirtualSelect.init({
        ele: '#exampleselect',

    });
</script>
