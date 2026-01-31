@extends('layout')
@section("content-name", "Formations")
@section("content-page", "Index")
@section("content-title", "Formations List")

@section('content')

<div class="container py-3">
    <a href="{{ route('formations.create') }}" class="btn btn-primary mb-3">Create Formation</a>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Duree</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($formations as $f)
                    <tr>
                        <td>{{ $f['id'] }}</td>
                        <td>{{ $f['titre'] }}</td>
                        <td>{{ $f['description'] }}</td>
                        <td>{{ $f['duree'] }}</td>
                        <td>
                            <a href='{{ route("formations.show", ["formation" => $f["id"]]) }}' class="btn btn-sm btn-info">View</a>
                            <a href='{{ route("formations.edit", ["formation" => $f["id"]]) }}' class="btn btn-sm btn-warning">Edit</a>

                            <form action='{{ route("formations.destroy", ["formation" => $f["id"]]) }}' method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this formation?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection