<!DOCTYPE html>
<html>
<head>
    <title>Ahmad Fauzi Hashim | Portfolio</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">Fauzi Hashim</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
      <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
      <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
    </ul>
  </div>
</nav>

<div class="container py-5" id="about">
  <h2>About Me</h2>
  <p>{{ $settings->about ?? 'No information yet.' }}</p>
</div>

<div class="bg-light py-5" id="projects">
  <div class="container">
    <h2>Projects</h2>
    <div class="row">
      @foreach($projects as $p)
        <div class="col-md-4 mb-3">
          <div class="card h-100">
            <div class="card-body">
              <h5>{{ $p->title }}</h5>
              <p>{{ $p->description }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>

<div class="container py-5" id="contact">
  <h2>Contact</h2>
  <p>Email: {{ $settings->contact_email ?? 'example@example.com' }}</p>
  <p>Phone: {{ $settings->contact_phone ?? '013-6013745' }}</p>
</div>

<footer class="text-center py-3 bg-dark text-light">
  &copy; {{ date('Y') }} Ahmad Fauzi Hashim
</footer>

</body>
</html>