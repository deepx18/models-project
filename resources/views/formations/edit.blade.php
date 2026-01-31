@extends('layout')
@section("content-name", "Formations")
@section("content-page", "Edit")

@section("content")

<h1 class="mb-0">Edit Formation N° {{ $formation['id'] }}</h1>
<form action='{{ route("formations.update", ['formation' => $formation["id"]]) }}' method="POST" class="card p-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" name="titre" value='{{ $formation["titre"] }}' id="titre" placeholder="Titre" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" class="form-control" name="description" value='{{ $formation["description"] }}' id="description" placeholder="Description" required>
    </div>
    <div class="mb-3">
        <label for="duree" class="form-label">Durée</label>
        <input type="date" class="form-control" name="duree" value='{{ $formation["duree"] }}' id="duree" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>

@endsection
