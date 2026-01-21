<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gestion de personnels</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css')}}">
</head>
<body>
    <nav  class="navbar navbar-expand-lg bg-dark text-white">
        <div class="container-fluid">
          <a style="color: white;" class="navbar-brand" href="/">Accueil</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a style="color: white;" class="nav-link active" aria-current="page" href="{{ route('agents.list')}}">Agents</a>
              </li>
              <li class="nav-item">
                <a style="color: white;" class="nav-link active" aria-current="page" href="{{ route('services.list')}}">Services</a>
              </li>
            </ul>
          </div>
        </div>
    </nav>
  <div class="container">
    @yield('content')
</div>
    <footer class="bg-light text-center text-dark mt-5">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            Tout droits réservés &copy; 2024
        </div>
    </footer>
</body>
</html>