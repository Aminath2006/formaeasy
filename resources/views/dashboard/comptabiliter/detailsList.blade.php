@if (isset($details) && $details != [])
    @foreach ($details as $detail)
        <tr>
            <td>{{ $detail['etudiant'] }}</td>

            <td>{{ number_format($detail['total_scolarite'] , 0, ',', ' ')}}</td>
            <td>{{number_format( $detail['total_payer'] , 0, ',', ' ')}}</td>
            <td>{{ number_format($detail['total_restant'], 0, ',', ' ') }}</td>
            <td>
                <span class=" ">
                    <a href="{{ route('get-comptabilite-etudiant', $detail['id']) }}" class="btn btn-info btn-sm"
                        title="Voir plus">
                        <i class="fa fa-eye"></i>
                    </a>
                </span>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="5" class="text-center">Aucune Donnée</td>
    </tr>
@endif
