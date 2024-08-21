@php use Carbon\Carbon;
   Carbon::setLocale('fr');
@endphp
<div class="table-responsive">
    <table id="emargement-table" class=" table table-bordered align-middle mb-0">

        <thead>
        <tr class="text-center">
            <th>N°</th>
            <th>Cours</th>
            <th>Durée</th>
            <th>Jour</th>
            <th>Paiement Comfirmer</th>
        </tr>
        </thead>
        <tbody>
        @if ($emargements->isEmpty())
            <tr>
                <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
            </tr>
        @else
            @foreach ($emargements as $emargement)
                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $emargement->formation_module_cours->cours->nom }} </td>
                    <td>{{ $emargement->duration }}</td>
                    <td>
                        {{ Carbon::parse($emargement->created_at)->isoFormat('LLLL') }}
                    </td>
                    <td>@if($emargement->paid == 1)
                            <i class="bi bi-check text-success fs-3"></i>
                        @else
                            <i class="bi bi-x text-danger fs-3"></i>
                        @endif</td>

                </tr>
            @endforeach
        @endif
        </tbody>
    </table>
    {{$emargements->links()}}

</div> <!-- end table-responsive-->
