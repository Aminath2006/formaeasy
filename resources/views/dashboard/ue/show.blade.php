@extends('dashboard.layouts.master')

@section('content')
    @section('title', 'Détails du module')

    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Détails de L'UE</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('ue.index') }}">UEs</a></li>
                                <li class="breadcrumb-item active">Détails</li>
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
                            <h4 class="card-title">UE: {{ $ue->nom }}</h4>
                        </div>
                        <input type="hidden" name="ue_id" id="ue_id" value="{{$ue->id}}">
                    </div>
                </div>
            </div> <!-- end row -->
            <label for="cours" class="form-label">Sélectionner Un Cours à Ajouter A cet UE</label>

            <div class="row d-flex">

                <div class="col-4">
                    <select required class="form-select @error('cours') is-invalid @enderror"
                            name="cours" id="cours">
                        <option value="{{null}}">Selectionner un cours</option>
                        @foreach ($cours as $cour)
                            <option value="{{ $cour['id'] }}">{{ $cour['nom'] }}</option>
                        @endforeach
                    </select>
                    @error('cours')
                    <div class="my-4">
                        <span class="alert alert-danger">{{ $message }}</span>
                    </div>
                    @enderror
                </div>
                <div class="col-4">
                    <button id="addFormBtn" type="submit" class="btn-primary btn btn-sm">Submit</button>
                </div>
            </div>
            <div class="row d-flex justify-content-between">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Cours ajoutés à l'ue <span id="formation-name"></span></h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class=" cours-add-table table table-bordered align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>Formations</th>
                                        <th>Modules</th>
                                        <th>Cours</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="cours-list">
                                    @foreach ($tables as $table)
                                        <tr>
                                            <td>{{$table['formation']}}</td>
                                            <td>{{$table['module']}}</td>
                                            <td>{{$table['cours']}}</td>
                                            <td class="text-center">
                                                <button data-id="{{$table['id']}}"
                                                        title="Retirer Ce Cours De L'UE"
                                                        class=" deleteFormBtn btn-sm btn btn-primary">
                                                    <i
                                                       class=" fa fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- end table-responsive -->
                        </div>
                    </div>
                </div>
            </div>


        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {


            function addOrDeleteCoursFromUE(fmc_id) {
                let ue_id = $('#ue_id').val();
                $.ajax({
                    type: 'POST',
                    url: '{{route('ue.addCoursUE')}}',
                    data: {
                        'ue_id': ue_id,
                        'fmc_id': fmc_id,
                        '_token': '{{csrf_token()}}',
                    },
                    success: function (response) {
                        if (response.success) {
                            console.log(response.message);
                        }
                    }
                })
            }

            $('#addFormBtn').on('click', function () {
                let fmc_id = $('#cours').val();
                if (fmc_id !== null && fmc_id !== '') {
                    addOrDeleteCoursFromUE(fmc_id)
                }
            });

            $('.deleteFormBtn').on('click', function () {
                let fmc_id = $(this).data('id');
                addOrDeleteCoursFromUE(fmc_id);
            });


        });


    </script>
@endsection
<div>
    <!-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison -->
</div>
