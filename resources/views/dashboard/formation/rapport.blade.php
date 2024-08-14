    @extends('dashboard.layouts.master')

    @section('content')

    @section('title', 'Formations')

    <div class="page-content">
        <div class="container-fluid">

            @if (session('success') || session('error'))
                <div class="alert @if (session('success')) alert-success @elseif (session('error')) alert-danger @endif alert-dismissible fade show"
                    role="alert">
                    <i class="mdi mdi-check-all me-2"></i>
                    {{ session('success') ?? session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Formations</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Formations</li>
                                <li class="breadcrumb-item active">Rapport</li>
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
                            <h4 class="card-title">
                                Rapport de la Formation : "{{ $formation->nom }}"
                                <span class="float-end">Généré le {{ date('Y-m-d H:i:s') }}</span>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Modules | Prix</th>
                                            <th>Nombre Total Étudiants Inscrits</th>
                                            <th>Somme Total a Comptabilisée</th>
                                            <th>Somme Totale Comptabilisée</th>
                                        </tr>
                                    </thead>
                                    <tbody id="moduleTable">
                                        @foreach ($data['modules'] as $module)
                                            <tr>
                                                <td>{{ $module['module'] }} | {{ $module['prix'] }}</td>
                                                <td class="inscriptions-count">{{ $module['inscriptions_count'] }}</td>
                                                <td class="montant-total-a-encaissser">
                                                    {{ $module['montant_total_a_encaissser'] }}</td>
                                                <td class="paid-price">{{ $data['paidPrice'] }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td>Total</td>
                                            <td id="totalInscriptionsCount"></td>
                                            <td id="totalMontantTotalAEncaissser"></td>
                                            <td id="totalPaidPrice"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let totalInscriptionsCount = 0;
            let totalMontantTotalAEncaissser = 0;
            let totalPaidPrice = 0;

            document.querySelectorAll('#moduleTable tr').forEach(function(row) {
                const inscriptionsCount = parseInt(row.querySelector('.inscriptions-count')?.textContent ||
                    0);
                const montantTotalAEncaissser = parseInt(row.querySelector('.montant-total-a-encaissser')
                    ?.textContent || 0);
                const paidPrice = parseInt(row.querySelector('.paid-price')?.textContent || 0);

                totalInscriptionsCount += inscriptionsCount;
                totalMontantTotalAEncaissser += montantTotalAEncaissser;
                totalPaidPrice += paidPrice;
            });

            document.getElementById('totalInscriptionsCount').textContent = totalInscriptionsCount;
            document.getElementById('totalMontantTotalAEncaissser').textContent = totalMontantTotalAEncaissser;
            document.getElementById('totalPaidPrice').textContent = totalPaidPrice;
        });
    </script>

    @endsection
