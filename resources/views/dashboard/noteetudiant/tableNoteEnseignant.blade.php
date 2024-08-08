@section('style')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
@endsection



<table id="table-list" class="table table-editable table-bordered table-nowrap align-middle table-edits">
    <thead>
    <tr style="cursor: pointer;">
        <th>N°</th>
        <th>Nom</th>
        @foreach($typeNotes as $typeNote)
            <th>{{ $typeNote->name  }}</th>
        @endforeach
        <th>Rang</th>
        <th>Mention</th>

    </tr>
    </thead>
    <tbody>
    @foreach ($etudiantNotes as $key=> $etudiant)
        <tr>
            <td>{{ $etudiant['id'] }}</td>
            <td>{{ $etudiant['nom'] }}</td>
            @foreach($etudiant['note'] as $note)
                <td><span>{{ $note['note'] }}</span></td>
            @endforeach
            <td><span>{{ $etudiant['rang'] ? $etudiant['rang']->rangs : '-' }}</span></td>
            <td><span>{{ $etudiant['rang'] ? $etudiant['rang']->mention  : '-'}}</span></td>
        </tr>
    @endforeach
    </tbody>
</table>






