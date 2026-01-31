@extends('layout')
@section("content-name", "Home")
@section("content-page", "index")

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="mb-4">Welcome</h1>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Formations</h5>
                            <p class="card-text">Browse our available training programs and courses.</p>
                            <a href="{{ route('formations.index') }}" class="btn btn-primary">View Formations</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Inscriptions</h5>
                            <p class="card-text">Manage your course registrations and enrollments.</p>
                            <a href="{{ route('inscriptions.index') }}" class="btn btn-success">View Inscriptions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection