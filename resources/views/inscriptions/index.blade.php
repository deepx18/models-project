@extends('layout')
@section("content-name", "Inscriptions")
@section("content-page", "Index")
@section("content-title", "Inscriptions List")

@section('content')

<div class="container py-3">
    <a href="{{ route('inscriptions.create') }}" class="btn btn-primary mb-3">Create Inscription</a>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Nom apprenant</th>
                    <th>Email</th>
                    <th>Date inscription</th>
                    <th>Formation Id</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inscriptions as $i)
                    <tr>
                        <td>{{ $i['id'] }}</td>
                        <td>{{ $i['nom_apprenant'] }}</td>
                        <td>{{ $i['email'] }}</td>
                        <td>{{ $i['date_inscription'] }}</td>
                        <td>{{ $i['formation_id'] }}</td>
                        <td>
                            <a href='{{ route("inscriptions.show", ["inscription" => $i["id"]]) }}' class="btn btn-sm btn-info">View</a>
                            <a href='{{ route("inscriptions.edit", ["inscription" => $i["id"]]) }}' class="btn btn-sm btn-warning">Edit</a>

                            <form action='{{ route("inscriptions.destroy", ["inscription" => $i["id"]]) }}' method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this inscription?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection