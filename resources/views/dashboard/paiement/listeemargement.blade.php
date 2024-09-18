<div class="table-responsive">
    <table id="emargement-table" class="table table-bordered align-middle mb-0 ">

        <thead>
        <tr>
            <th>N°</th>
            <th>Cours</th>
            <th>Durée</th>
            <th>Jour</th>
        </tr>
        </thead>
        <tbody>
        @if ($emargements->isEmpty())
            <tr>
                <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
            </tr>
        @else
            @foreach ($emargements as $emargement)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $emargement->cours }} </td>
                    <td>{{ $emargement->duration }}</td>
                    <td>{{ $emargement->created_at }}</td>
                </tr>
            @endforeach
        @endif
        </tbody>
    </table>

</div>

<script>
    $('#emargement-table').DataTable({
        searching: true, // Désactiver la barre de recherche
        lengthChange: false,
        info: false,
        paging: true,
    });
</script>
