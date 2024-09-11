@extends('dashboard.layouts.master')

@section('content')

    @section('title', 'Gestion  scolarité')

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Gestion scolarité</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item">Gestion scolarité</li>
                                <li class="breadcrumb-item active">Point Journalier</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Point Journalier</h4>

                        </div>
                        <div class="card-body">
                            <div class="row">
                                @can('filtre-par-personne-scolarite')
                                <form method="get" class="formfilter col-md-8">
                                    <div class="row">

                                        <div class="col-md-4">
                                            <label for="tab-personnel_id" class="form-label">Personnel</label>
                                            <select class="form-select" name="tab-personnel_id" id="tab-personnel_id">
                                                <option value="">Tout</option>
                                                @foreach($users as $user)
                                                    <option
                                                        value="{{ $user->personnel_id }}" {{ request()->get('tab-personnel_id') == $user->personnel_id ? 'selected' : '' }}>
                                                        {{ $user->name }} <!-- Afficher le nom de l'utilisateur -->
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-4 btn-perso  " style="margin-top: 27px" >
                                            <button class="btn btn-primary" type="submit" name="filterd">
                                                <i class="fa fa-filter"></i>
                                                <span>Filtrer</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                @endcan

                                <div class=" col-md-3  ">
                                    <form id="exportForm" action="{{ route('pdf-point-etudiant-journalier') }}"
                                          method="get" style="margin-top: 29px" class="btn-perso" >
                                        @csrf
                                        <input type="hidden" name="tab-personnel_id_input" id="tab-personnel_id_input">
                                        <button class="btn btn-light waves-effect waves-light me-2"
                                                title="Exporter" type="submit" name="print" id="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>Exporter
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="compte-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                    <tr>
                                        <th>Etudiants</th>
                                        <th>Formation</th>
                                        <th>Module</th>
                                        <th>Scolarité</th>
                                        <th>Somme Payé</th>
                                        <th>Restante</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @forelse ($details as $detail)
                                        <tr>
                                            <td>{{ $detail['etudiant'] }}</td>
                                            <td>{{ $detail['formation'] }}</td>
                                            <td>{{ $detail['module'] }}</td>

                                            <td>{{ number_format($detail['scolarite'], 0, ',', ' ') }}</td>
                                            <td>{{number_format( $detail['somme_paye'], 0, ',', ' ') }}</td>
                                            <td>{{number_format( $detail['somme_restante'], 0, ',', ' ') }}</td>
{{--                                            <td class="d-flex flex-row">--}}
{{--                                                --}}{{--                                                <span class=" ">--}}
{{--                                                --}}{{--                                                    <a href="{{ route('get-comptabilite-etudiant', $detail['id_comptabilite']) }}"--}}
{{--                                                --}}{{--                                                        class="btn btn-info btn-sm me-1" title="Voir plus">--}}
{{--                                                --}}{{--                                                        <i class="fa fa-eye"></i>--}}
{{--                                                --}}{{--                                                    </a>--}}
{{--                                                --}}{{--                                                </span>--}}
{{--                                                <form action="{{ route('detailpaiement.destroy') }}"--}}
{{--                                                      onsubmit="return confirm('Voulez-vous vraiment annuler ce paiement ?');"--}}
{{--                                                      method="post">--}}
{{--                                                    @csrf--}}
{{--                                                    <input type="hidden" name="id_comptabilite"--}}
{{--                                                           value="{{ $detail['id_comptabilite'] }}">--}}
{{--                                                    <input type="hidden" name="id_detailcomptabilite"--}}
{{--                                                           value="{{ $detail['id_detail'] }}">--}}
{{--                                                    <button type="submit"--}}
{{--                                                            class="btn btn-danger waves-effect waves-light btn-sm me-1"--}}
{{--                                                            title="Annuler le paiement">--}}
{{--                                                        <i class="fa fa-trash"></i>--}}
{{--                                                    </button>--}}
{{--                                                </form>--}}
{{--                                            </td>--}}
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Aucune donnée disponible</td>
                                        </tr>
                                    @endforelse

                                    <tr>
                                        <td colspan="5" class="text-left">Montant total perçu</td>
                                        <td  class="text-left">{{ number_format($sommeTotale, 0, ',', ' ')}}</td>
                                    </tr>

                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>

                    </div>
                </div>
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>



@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('#compte-table').DataTable({
                language: {}
            });
        });

        $('#exportForm').on('submit', function(event) {
            // Charger les valeurs des filtres dans les champs cachés
            $('#tab-personnel_id_input').val($('#tab-personnel_id').val());
        });

    </script>
@endsection
