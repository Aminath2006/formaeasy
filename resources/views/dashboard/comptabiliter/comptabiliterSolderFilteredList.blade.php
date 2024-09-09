
<table id="table-solder" class="table table-bordered align-middle mb-0">

    <thead>
    <tr>
        <th>N°</th>
        <th>Formation</th>
        <th>Module</th>
        <th>Scolarité</th>
        <th>Réduction(%)</th>
        <th>Montant a payé</th>
        <th>Status</th>
    </tr>
    </thead>
    <tbody class="solder-table">

    @forelse ($comptabiliters as $comptabiliter)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $comptabiliter->souscription->formation_module->formation->nom }}</td>
            <td>{{ $comptabiliter->souscription->formation_module->module->nom }}</td>
            <td>{{number_format( $comptabiliter->souscription->formation_module->module->prix, 0, ',', ' ') }}</td>
            <td>{{ $comptabiliter->reduction?->pourcentage}}</td>
            <td>{{number_format( $comptabiliter->montant, 0, ',', ' ')}}</td>
            <td>
                                                <span class="text-success h5"> <i class="fa fa-check-circle"></i>
                                                    Payé</span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">Aucune facture soldée</td>
        </tr>
    @endforelse
    </tbody>
</table>

<script>
    $('#table-solder').DataTable({});
</script>
