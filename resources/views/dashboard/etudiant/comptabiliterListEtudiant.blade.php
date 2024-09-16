@forelse ($comptabiliters as $comptabiliter)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $comptabiliter->souscription->formation_module->formation->nom }}
        </td>
        <td>{{ $comptabiliter->souscription->formation_module->module->nom }}</td>

        <td>{{ number_format($comptabiliter->souscription->formation_module->module->prix, 0, ',', ' ') }}</td>
        <td>{{ $comptabiliter->reduction?->pourcentage}}</td>
        <td>{{number_format( $comptabiliter->montant, 0, ',', ' ')}}</td>
        <td>{{number_format( $comptabiliter->payer, 0, ',', ' ') }}</td>
        <td>{{number_format( $comptabiliter->montant - $comptabiliter->payer, 0, ',', ' ') }}</td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center">Aucune facture en cours</td>
    </tr>
@endforelse
