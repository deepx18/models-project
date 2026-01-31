@extends('layout')
@section("content-name", "Inscriptions")
@section("content-page", "Edit")

@section("content")

<h1 class="mb-0">Edit Inscription N° {{ $inscription['id'] }}</h1>
<form action='{{ route("inscriptions.update", ['inscription' => $inscription["id"]]) }}' method="POST" class="card p-4">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="nom_apprenant" class="form-label">Nom Apprenant</label>
        <input type="text" class="form-control" name="nom_apprenant" value='{{ $inscription["nom_apprenant"] }}' id="nom_apprenant" placeholder="nom_apprenant" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" class="form-control" name="email" id="email" value='{{ $inscription["email"] }}' placeholder="email" required>
    </div>
    <div class="mb-3">
        <label for="date_inscription" class="form-label">Date Inscription</label>
        <input type="date" class="form-control" name="date_inscription" value='{{ $inscription["date_inscription"] }}' id="date_inscription" required>
    </div>
    <div class="mb-3">
        <label for="formation_id" class="form-label">Formation Id</label>
        <select name="formation_id" id="formation_id" class="form-select" required>
            @foreach ($formations as $f)
                <option value="{{ $f['id'] }}" {{ $inscription["formation_id"] === $f["id"] ? "selected" : "" }}>
                    {{ $f['id'] }} - {{ $f['titre'] }}
                </option>
            @endforeach
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Update</button>
</form>

@endsection
