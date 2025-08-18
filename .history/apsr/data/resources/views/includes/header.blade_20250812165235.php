<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <title>Mi Página</title>
  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
    }
    .hero {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      color: white;
      padding: 60px 0;
      text-align: center;
      border-radius: 0 0 30px 30px;
    }
    .hero h1 {
      font-size: 2.5rem;
      font-weight: bold;
    }
    footer {
      background-color: #343a40;
      color: white;
      padding: 20px 0;
      margin-top: 40px;
      text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Mi Página</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item active"><a class="nav-link" href="#"><i class="fas fa-home"></i> Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-info-circle"></i> Acerca</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-envelope"></i> Contacto</a></li>
      </ul>
    </div>
  </nav>

  @include('includes.header')

  <!-- Hero -->
  <section class="hero">
    <div class="container">
      <h1>Bienvenido</h1>
      <p>Este es un ejemplo de página con Laravel y Bootstrap</p>
    </div>
  </section>

  <!-- Mensaje de error -->
  <div class="container mt-4">
    @if(isset($mensaje))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> {{ $mensaje }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif
  </div>

  <!-- Contenido principal -->
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>
            <h5 class="card-title">Desarrollo Web</h5>
            <p class="card-text">Creamos páginas modernas y funcionales adaptadas a tus necesidades.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mt-4 mt-md-0">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-mobile-alt fa-3x text-success mb-3"></i>
            <h5 class="card-title">Aplicaciones Móviles</h5>
            <p class="card-text">Aplicaciones rápidas, seguras y fáciles de usar en iOS y Android.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mt-4 mt-md-0">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-cloud fa-3x text-info mb-3"></i>
            <h5 class="card-title">Soluciones en la Nube</h5>
            <p class="card-text">Optimiza tu negocio con servicios en la nube confiables y escalables.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; <?php echo date('Y'); ?> Mi Página - Todos los derechos reservados</p>
  </footer>

  <!-- Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
