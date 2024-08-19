@extends('dashboard.layouts.master')

@section('title', 'epreuve')

@section('style')

    <style>
        .select2-container--dark .select2-selection--single {
            background-color: #494c4b;
            border: 1px solid #313533;
            color: #fff;
        }

        .select2-container--dark .select2-dropdown {
            background-color: #313533;
            border: 1px solid #313533;
            color: #fff;
        }

        .select2-container--dark .select2-results__option {
            background-color: #313533;
            color: #fff;
        }

        .select2-container--dark .select2-results__option--highlighted {
            background-color: #313533;
        }
        .select2-selection__arrow {
            background-color: #f1f6f3;

        }
    </style>
@endsection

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
                        <h4 class="mb-sm-0 font-size-18">Epreuves</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Epreuves</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row d-flex align-items-center justify-content-between">
                                <div class="col">
                                    <h4 class="card-title">Liste des épreuve</h4>
                                </div>
                                <div class="col-6 my-3">
                                    <select required class="form-select @error('cours') is-invalid @enderror" name="cours"
                                        id="coursfilter">
                                        <option value="all">Tous Les cours</option>
                                        @foreach ($cours as $cour)
                                            <option value="{{ $cour['id'] }}">{{ $cour['nom'] }}</option>
                                        @endforeach
                                    </select>
                                    <div class="alert alert-danger d-none" id="error-formation_id"></div>
                                </div>
                                <div class="col-2">
                                    <form action="{{route('epreuves.pdf')}}" method="post">
                                        <input type="hidden" name="fmcp" value="all" id="fmcp">
                                        <input type="hidden" name="is_personnel" value="1" >
                                        @csrf
                                        <button id="pdf" class="btn btn-sm btn-light waves-effect waves-light me-2"
                                                title="Exporter" type="submit" name="print">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                            <span>Exporter</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">


                            <div class="table-responsive">
                                <table id="epreuve-table" class="table table-bordered align-middle mb-0">

                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nom de l'epreuve</th>
                                            <th>Cours</th>
                                            <th>Date Limite</th>
                                            <th>Fichier</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="epreuve-tbody">
                                    <input type="hidden" id="epreuves" value="{{json_encode($epreuves)}}">

                                    @if ($epreuves->isEmpty())
                                            <tr>
                                                <td colspan="7" class="text-center">Aucune donnée dans le tableau</td>
                                            </tr>
                                        @else
                                            @foreach ($epreuves as $epreuve)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $epreuve->nom }}</td>
                                                    <td>{{ $epreuve->cours }}</td>
                                                    <td>{{ $epreuve->date_limite }}</td>
                                                    <td>
                                                        <span class="">
                                                                <form action="" method="POST"
                                                                    enctype="multipart/form-data"
                                                                    class="d-flex justify-content-between">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input class="form-control" type="file" required
                                                                        name="file" accept="application/pdf">
                                                                    <input type="hidden" name="id"
                                                                        value="{{ $epreuve->id }}">
                                                                    <button class="btn btn-primary btn-sm"
                                                                        type="submit">Soumettre</button>
                                                                </form>
                                                                @error('file')
                                                                <span class="alert">
                                                                    {{$message}}
                                                                </span>
                                                                @enderror
                                                            </span>
                                                    </td>
                                                    <td class="d-flex flex-row">
                                                        @if ($epreuve->file)
                                                            <span class="ml-4 d-flex justify-content-between">
                                                                <a target="blank"
                                                                   href="{{ '/storage/' . $epreuve->file }}"
                                                                   class="btn btn-info btn-sm" title="Voir plus">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </span>
                                                            <span class="d-flex justify-content-between mx-2">
                                                                <a download="" href="{{ '/storage/' . $epreuve->file }}"
                                                                   class="btn btn-light btn-sm"
                                                                   title="Télécharger le epreuve">
                                                                    <i class="fa fa-download"></i>
                                                                </a>
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div> <!-- end table-responsive-->
                        </div>
                    </div>
                    <!-- end cardaa -->
                </div> <!-- end col -->

            </div> <!-- end row -->
        </div>
    </div>

@endsection


@section('scripts')
    <script>
        var table = $('#epreuve-table').DataTable({

        });

        $(document).ready(function() {
            $('#coursfilter').select2({
                theme: "dark"

            });
        });

        $('#coursfilter').on('change', function() {
            let cours_id = $('#coursfilter').val();
            $('#fmcp').val(cours_id);
            if (cours_id) {
                $.ajax({
                    url: "{{ route('epreuve.getcourspersonnel') }}",
                    type: "GET",
                    data: {
                        fmc_id: cours_id
                    },
                    success: function(response) {
                        if (response.success) {
                            table.destroy();
                            $('#epreuve-table').html(response.html);
                            table = $('#epreuve-table').DataTable({

                            });
                        } else {
                            $('#epreuve-tbody').html(
                                `<tr> <td colspan="7" class="text-center">Aucune donnée dans le tableau </td> </tr>`
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#epreuve-tbody').html('');
                        console.error('Erreur lors de la recupération des epreuves :', error);
                    }
                });
            } else {
                $('#epreuve-tbody').html('');
            }

        });
    </script>
@endsection
