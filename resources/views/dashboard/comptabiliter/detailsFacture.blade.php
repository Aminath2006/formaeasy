<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead>
        <tr>
            <th>N°</th>
            <th>Date paiement</th>
            <th>Montant payer</th>
        </tr>
        </thead>
        <tbody id="module-add">
            @foreach( $detailsComptabiliter as $detail )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{$detail->created_at}}</td>
                    <td>{{$detail->payer}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
