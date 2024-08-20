<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Date paiement</th>
                <th>Montant payer</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="module-add">
            @forelse($detailsComptabiliter as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->created_at }}</td>
                    <td>{{ $detail->payer }}</td>
                    <td>
                        {{-- @if ($detail->created_at == date('Y-m-d')) --}}
                            <form action="{{ route('detailpaiement.destroy') }}" onsubmit="return confirm('Voulez-vous vraiment annuler ce paiement ?');"
                                method="post">
                                @csrf
                                @method('POST')
                                <input type="hidden" name="id" value="{{ $detail->id }}">
                                <button type="submit" class="btn btn-danger waves-effect waves-light btn-sm"
                                    title="Annuler le paiement"><i class="fa fa-times"></i></button>
                            </form>
                        {{-- @else --}}
                            {{-- <button disabled class="btn btn-danger waves-effect waves-light "
                                title="Annuler le paiement"><i class="fa fa-times"></i></button> --}}
                        {{-- @endif --}}

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Aucun paiement effectué</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
