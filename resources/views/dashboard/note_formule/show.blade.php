@extends('dashboard.layouts.master')

@section('content')

@section('title', 'Détails de la Note')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Détails de la Note</h4>
                    </div>
                    <div class="card-body">
                        <p><strong>Nom:</strong> {{ $note->name }}</p>
                        <p><strong>Formule:</strong> {{ $note->formule ?? 'Aucune formule pour cette note' }}</p>
                    </div>
                    <div class="d-flex justify-content-start mx-3 my-2">
                        <a href="{{ Route('notes.index') }}" class="btn btn-primary" type="reset">Retour</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
