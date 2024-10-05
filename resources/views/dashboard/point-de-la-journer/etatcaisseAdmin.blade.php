@extends('dashboard.layouts.master')

@section('title', 'recapitulatif de la journée')

@section('content')

<div class="page-content">
    <div class="container-fluid">
        <div class="alert alert-dismissible fade show d-none" id="alert" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Etat de la caisse</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Point Journalier
                                </a></li>
                            <li class="breadcrumb-item active">Etat caisse </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Recapitulatif de la journée<span id="card-title"></span>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('recap-etat-caisse-admin') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-4">
                                <select name="userID" class="form-select">
                                    <option value="">Sélectionnez comptable</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('userID') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary" name="btn-filter"><i class="fa fa-filter me-2"></i>Filtrer</button>
                            </div>

                            @if($fond?->fermer_caisses)
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary" name="activer-caisse">Reouvrir caisse</button>
                            </div>
                            @endif

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-light waves-effect waves-light me-2" name="print">
                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                    <span>Exporter</span>
                                </button>
                            </div>
                        </form>

                        <div class="table-responsive mt-2">
                            <table class="table table-bordered align-middle mb-0" id="plannification-table">
                                <tbody id="plannification-list">
                                    <tr>
                                        <td>Total dépense</td>
                                        <td>{{number_format($depense, 0, ',', ' ')}}</td>
                                    </tr>
                                    <tr>
                                        <td>Total scolarité percu</td>
                                        <td>{{number_format($ComptabilitersommeTotale, 0, ',', ' ')}} </td>
                                    </tr>
                                    <tr>
                                        <td>Fond de caisse</td>
                                        <td>{{number_format($fond?->fond_de_caisses, 0, ',', ' ')}} </td>
                                    </tr>
                                    <tr>
                                        <td>Montant Total</td>
                                        <td>{{number_format($montantRestant, 0, ',', ' ')}} </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div>
                </div>
                <!-- end card -->
            </div> <!-- end col -->
        </div>
    </div> <!-- container-fluid -->
</div>

@endsection

@section('scripts')

@endsection
