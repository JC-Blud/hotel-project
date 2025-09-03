<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="images/icon.png" type="image/x-icon">
    <title>Royale Maisone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
</head>
<body>
    <!-- Navbar -->
<div class="fixed-top">
    <nav class="navbar navbar-expand-lg p-0 m-0">
    <!-- Container wrapper -->
    <div class="bg-nav container-fluid mb-lg-0" style="background-color: #0C0C0C;">
            <!-- Navbar brand -->
      <a class="navbar-brand mt-0 mt-lg-0" href="#">
        <img
          src="/images/logo.png"
          width="200"
          height="auto"
          alt="Logo"
          loading="lazy"
          class="img-fluid ms-5 my-2"
        />
      </a>
    <!-- Toggle button -->
    <!-- Collapsible wrapper -->

    <!-- Right elements -->
    <div class="right d-flex align-items-center gap-3">
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-circle-user text-white p-20 m-1" style="font-size: 2rem;"></i>
            <a href="{{ route('login') }}" class="text-white">sign in</a>
        </div>
    <button class="btn btn-link bg-transparent text-decoration-none d-flex align-items-center"
        type="button" data-bs-toggle="collapse" data-bs-target="#bottomNavbar"
        aria-expanded="false" aria-controls="bottomNavbar">
      <i class="fa-solid fa-angle-down text-white" style="font-size: 1.6rem;"></i>
    </button>
        <!-- Right elements -->
    </div>
    <!-- Container wrapper -->
    </div>
    </nav>
    <div class="collapse m-0 p-0" id="bottomNavbar">
        <nav class="navbar navbar-light navbar-bottom" style="z-index: 9998; background-color: #ffffff;">
            <div class="container justify-content-center">
                <ul class="navbar-nav d-flex flex-row" style="font-size: 1.2rem;">
                    <li class="nav-item mx-5"><a class="nav-link text-dark" style="font-weight: 500;" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item mx-5"><a class="nav-link text-dark" style="font-weight: 500;" href="#">Room</a></li>
                    <li class="nav-item mx-5"><a class="nav-link text-dark" style="font-weight: 500;" href="#">Reservation</a></li>
                    <li class="nav-item mx-5"><a class="nav-link text-dark" style="font-weight: 500;" href="#">Contact</a></li>
                </ul>
            </div>
        </nav>
    </div>
</div>
{{-- Tumbal --}}
<section>
    <div class="container py-5">
    </div>
</section>

<!-- Navbar -->
    @yield('content')
<!-- MDB -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
</body>
</html>
