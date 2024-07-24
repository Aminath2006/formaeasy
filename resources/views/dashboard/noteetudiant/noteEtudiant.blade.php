@extends('dashboard.layouts.master')

@section('title', 'Note etudiants')

@section('content')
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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Note > {{$etudiantselect->nom}}  {{$etudiantselect->prenom}} </h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Note </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="row">
                    <div class="">
                        <div class="mt-2" >
                            <p> <strong>Formation: </strong> {{$formation->nom}} <strong>Module: </strong>{{$module->nom}}  </p>
                        </div>

                    </div>

                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tableau de note</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table-list" class="table table-editable table-bordered table-nowrap align-middle table-edits">
                                <thead>
                                <tr style="cursor: pointer;">
                                    <th>Nom</th>
                                    @foreach($typeNotes as $typeNote)
                                        <th>{{ $typeNote->name  }}</th>
                                    @endforeach

                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($currentMoyen as $etudiant)
                                    <tr>
                                        <td>{{ $etudiant['nom'] }}</td>
                                        @foreach($etudiant['note'] as $note)
                                            <td><span>{{ $note['note'] }}</span></td>
                                        @endforeach

                                    </tr>
                                @endforeach
                                  <tfoot>
                                     <tr>
                                         <th colspan="{{ count($etudiant['note'])  }}" >
                                             Moyenne générale
                                         </th>
                                         <th>
                                             {{ $currentMoyenneGenerale == null ? '-' : $currentMoyenneGenerale['moyenne'] }}
                                         </th>
                                     </tr>
                                     <tr>
                                         <th colspan="{{ count($etudiant['note'])  }}" >
                                             Rang
                                         </th>
                                         <th>
                                             {{ $currentMoyenneGenerale == null ? '-' : $currentMoyenneGenerale['rang'] }}
                                         </th>
                                     </tr>
                                  </tfoot>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

