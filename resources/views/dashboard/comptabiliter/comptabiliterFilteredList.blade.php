<table class=" compte-table table table-bordered align-middle mb-0">
    <thead>
    <tr>
        <th>N°</th>
        <th>Formation</th>
        <th>Module</th>
        <th>Scolarité</th>
        <th>Réduction(%)</th>
        <th>Montant a payé</th>
        <th>Montant payé</th>
        <th>Montant restant</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody id="compte-body">

        @forelse ($comptabiliters as $comptabiliter)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $comptabiliter->souscription->formation_module->formation->nom }}
                </td>
                <td>{{ $comptabiliter->souscription->formation_module->module->nom }}</td>

                <td>{{ number_format($comptabiliter->souscription->formation_module->module->prix, 0, ',', ' ') }}</td>
                <td>{{ $comptabiliter->reduction?->pourcentage}}</td>
                <td>{{ number_format($comptabiliter->montant, 0, ',', ' ')}}</td>
                <td>{{number_format( $comptabiliter->payer, 0, ',', ' ') }}</td>
                <td>{{ number_format($comptabiliter->montant - $comptabiliter->payer, 0, ',', ' ') }}</td>
                <td>
                    <span class="">
                        <button class="btn btn-success btn-sm ms-2 payer "
                            data-id="{{ $comptabiliter->id }}" data-bs-toggle="modal"
                            data-bs-target="#staticBackdrop">Payer</button>
                        <button data-id="{{ $comptabiliter->id }}" data-bs-toggle="modal"
                            data-bs-target="#staticBackdrop"
                            class="btn btn-info btn-sm me-2 details " title="Voir plus">
                            <i class="fa fa-eye"></i>
                        </button>
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Aucune facture en cours</td>
            </tr>
        @endforelse
    </tbody>
</table>

<script>
    $('.compte-table').DataTable();
</script>
