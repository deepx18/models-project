@extends('layout')
@section("content-name", "Formations")
@section("content-page", "Show")

@section("content")
<div class="container mt-4">
    <a href="{{ route('formations.index') }}" class="btn btn-secondary mb-3">Back to list</a>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Formation N° {{ $formation['id'] }}</h5>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Title:</strong> {{ $formation['titre'] }}</li>
                <li class="list-group-item"><strong>Description:</strong> {{ $formation['description'] }}</li>
                <li class="list-group-item"><strong>Durée:</strong> {{ $formation['duree'] }}</li>
            </ul>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('formations.index') }}" class="btn btn-outline-primary">Retour</a>
        </div>
    </div>
</div>
@endsection