@extends('layouts.app')
@section('content')
<h1>Welcome to My Portfolio</h1>
<p class='text-muted'>Here are some of my latest projects.</p>
<div class='row'>
@foreach($projects as $project)
  <div class='col-md-4 mb-3'>
    <div class='card h-100'>
      @if($project->image)
      <img src='{{ asset('storage/' . $project->image) }}' class='card-img-top' alt='{{ $project->title }}'>
      @endif
      <div class='card-body'>
        <h5 class='card-title'>{{ $project->title }}</h5>
        <p>{{ $project->description }}</p>
      </div>
    </div>
  </div>
@endforeach
</div>
@endsection
