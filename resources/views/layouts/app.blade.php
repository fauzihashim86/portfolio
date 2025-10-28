<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <title>Fauzi Portfolio</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body>
<nav class='navbar navbar-expand-lg navbar-dark bg-dark sticky-top'>
  <div class='container'>
    <a class='navbar-brand' href='/'>Fauzi</a>
    <div class='collapse navbar-collapse'>
      <ul class='navbar-nav ms-auto'>
        <li class='nav-item'><a class='nav-link' href='/'>Home</a></li>
        <li class='nav-item'><a class='nav-link' href='/about'>About</a></li>
        <li class='nav-item'><a class='nav-link' href='/portfolio'>Portfolio</a></li>
        <li class='nav-item'><a class='nav-link' href='/contact'>Contact</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class='container py-4'>
  @yield('content')
</div>
<footer class='bg-dark text-white text-center py-3 mt-4'>© 2025 Fauzi Hashim</footer>
</body>
</html>
