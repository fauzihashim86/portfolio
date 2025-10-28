@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>Edit Portfolio Content</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.settings') }}">
    @csrf
    <div class="mb-3">
      <label>About Section</label>
      <textarea name="about" class="form-control" rows="4" required>{{ old('about', $settings->about ?? '') }}</textarea>
    </div>
    <div class="mb-3">
      <label>Contact Email</label>
      <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings->contact_email ?? '') }}" required>
    </div>
    <div class="mb-3">
      <label>Contact Phone</label>
      <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $settings->contact_phone ?? '') }}" required>
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('logout') }}" class="btn btn-danger float-end">Logout</a>
  </form>
</div>
@endsection
