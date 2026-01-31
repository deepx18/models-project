@extends('layout')
@section("content-name", "Formations")
@section("content-page", "Create")
@section("content-title", "Create Formation")

@section("content")

<form action='{{ route("formations.store") }}' method="POST" class="card p-4">
    @csrf
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" name="titre" id="titre" placeholder="Titre" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" class="form-control" name="description" id="description" placeholder="Description" required>
    </div>
    <div class="mb-3">
        <label for="duree" class="form-label">Durée</label>
        <input type="date" class="form-control" name="duree" id="duree" required>
    </div>
    <button type="submit" class="btn btn-primary">Create</button>
</form>

@endsection