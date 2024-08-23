<table id="emargement-table" class="table table-bordered align-middle mb-0">

    <thead>
    <tr>
        <th>N°</th>
        <th>Cours</th>
        <th>Durée</th>
        <th>Jour</th>
        <th>Payé</th>
    </tr>
    </thead>
    <tbody>
    @if ($emargements->isEmpty())
        <tr>
            <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
        </tr>
    @else
        @foreach ($emargements as $emargement)
            <tr >
                <td>{{ $loop->iteration }}</td>
                <td>{{ $emargement->cours }} </td>
                <td>{{ $emargement->duration }}</td>
                <td>{{ $emargement->created_at }}</td>
                <td class="text-center">@if($emargement->paid == 1)
                        @if($emargement->paiement->status == 1)
                            <i class="bi bi-check text-success fs-3"></i>
                        @else
                            <form action="{{route('paiements.comfirmePaiements')}}" method="post">
                                @csrf
                                <input type="hidden" name="paiement_id"
                                       value="{{$emargement->paiement->id}}">
                                <button type="submit"
                                        class="btn btn-primary btn-sm btn-info">
                                    Comfirmer
                                </button>
                            </form>
                        @endif

                    @else
                        <i class="bi bi-x text-danger fs-3"></i>
                    @endif</td>

            </tr>
        @endforeach
    @endif
    </tbody>
</table>
