@extends('layout')
@section("content-name", "inscriptions")
@section("content-page", "Show")

@section("content")
<div class="container mt-4">
    <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary mb-3">Back to list</a>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">inscription N° {{ $inscription['id'] }}</h5>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Nom apprenant:</strong> {{ $inscription['nom_apprenant'] }}</li>
                <li class="list-group-item"><strong>Email:</strong> {{ $inscription['email'] }}</li>
                <li class="list-group-item"><strong>Date incription:</strong> {{ $inscription['date_inscription'] }}</li>
                <li class="list-group-item"><strong>Formation Id:</strong> {{ $inscription['formation_id'] }}</li>
            </ul>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('inscriptions.index') }}" class="btn btn-outline-primary">Retour</a>
        </div>
    </div>
</div>
@endsection