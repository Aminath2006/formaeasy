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
            @forelse($detailsComptabiliter as $detail)
                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->created_at }}</td>
                    <td>{{ number_format($detail->payer, 0, ',', ' ') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Aucun paiement effectué</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
