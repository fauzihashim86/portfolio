@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2>Welcome, {{ Auth::user()->name }}</h2>
            <p class="text-muted">You are now logged in as Admin.</p>

            <hr>

            <div class="mt-3">
                <a href="{{ url('/portfolio') }}" class="btn btn-outline-primary btn-sm">View Portfolio</a>
                <a href="{{ url('/logout') }}" class="btn btn-outline-danger btn-sm float-end">Logout</a>
            </div>
        </div>
    </div>
</div>
@endsection
