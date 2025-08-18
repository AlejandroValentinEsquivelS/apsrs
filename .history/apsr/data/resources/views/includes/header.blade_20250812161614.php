<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style>
    :root {
      --primary-cream: #c7a193;
      --dark-charcoal: #242424;
      --warm-brown: #756059;
      --medium-gray: #8c8c8c;
      --light-gray: #848484;
      --deep-brown: #4a3832;
      --dark-gray: #3b3c3b;
      --neutral-gray: #545453;
      --cool-gray: #4c4b4c;
      --accent-red: #945c54;
      --white: #ffffff;
      --cream-light: #f5f2f0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(135deg, var(--cream-light) 0%, #f8f6f4 100%);
      color: var(--dark-charcoal);
      line-height: 1.6;
    }

    /* Top Navigation */
    .top-navbar {
      background: linear-gradient(135deg, var(--dark-charcoal) 0%, var(--deep-brown) 100%);
      box-shadow: 0 4px 20px rgba(36, 36, 36, 0.1);
      border: none;
      padding: 0.75rem 0;
      backdrop-filter: blur(10px);
    }

    .navbar-brand {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      color: var(--primary-cream) !important;
      font-size: 1.4rem;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
    }

    .navbar-brand:hover {
      color: var(--white) !important;
      transform: translateY(-1px);
    }

    .navbar-nav .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      padding: 0.5rem 1.2rem !important;
      margin: 0 0.25rem;
      border-radius: 25px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .navbar-nav .nav-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(199, 161, 147, 0.2), transparent);
      transition: left 0.5s;
    }

    .navbar-nav .nav-link:hover::before {
      left: 100%;
    }

    .navbar-nav .nav-link:hover {
      color: var(--primary-cream) !important;
      background: rgba(199, 161, 147, 0.1);
      transform: translateY(-2px);
    }

    .navbar-toggler {
      border: none;
      padding: 0.25rem 0.5rem;
    }

    .navbar-toggler:focus {
      box-shadow: none;
    }

    .logo-container img {
      width: 50px;
      height: 50px;
      border-radius: 10px;
      transition: transform 0.3s ease;
    }

    .logo-container img:hover {
      transform: scale(1.05) rotate(5deg);
    }

    /* Sidebar */
    .wrapper {
      display: flex;
      width: 100%;
      align-items: stretch;
      min-height: calc(100vh - 76px);
    }

    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: linear-gradient(180deg, var(--dark-charcoal) 0%, var(--deep-brown) 100%);
      color: var(--white);
      transition: all 0.3s ease;
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
      position: relative;
      overflow: hidden;
    }

    #sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="0.5" fill="rgba(255,255,255,0.02)"/><circle cx="80" cy="40" r="0.3" fill="rgba(255,255,255,0.01)"/><circle cx="40" cy="80" r="0.4" fill="rgba(255,255,255,0.015)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
      pointer-events: none;
    }

    #sidebar.active {
      margin-left: -280px;
    }

    .custom-menu {
      position: absolute;
      top: 20px;
      right: -25px;
      z-index: 1000;
    }

    #sidebarCollapse {
      width: 50px;
      height: 50px;
      background: var(--primary-cream);
      border: none;
      border-radius: 50%;
      box-shadow: 0 4px 15px rgba(199, 161, 147, 0.3);
      transition: all 0.3s ease;
      position: relative;
    }

    #sidebarCollapse:hover {
      background: var(--accent-red);
      transform: scale(1.1);
      box-shadow: 0 6px 20px rgba(148, 92, 84, 0.4);
    }

    #sidebarCollapse::before,
    #sidebarCollapse::after {
      content: '';
      position: absolute;
      width: 20px;
      height: 2px;
      background: var(--white);
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      transition: all 0.3s ease;
    }

    #sidebarCollapse::before {
      transform: translate(-50%, -8px);
    }

    #sidebarCollapse::after {
      transform: translate(-50%, 4px);
    }

    .user-section {
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.1) 0%, rgba(148, 92, 84, 0.1) 100%);
      padding: 2rem;
      text-align: center;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      position: relative;
    }

    .user-logo {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }

    .user-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 3px solid var(--primary-cream);
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .user-avatar:hover {
      transform: scale(1.05);
      border-color: var(--accent-red);
    }

    .camera-overlay {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 30px;
      height: 30px;
      background: var(--primary-cream);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .camera-overlay:hover {
      background: var(--accent-red);
      transform: scale(1.1);
    }

    .camera-overlay i {
      color: var(--white);
      font-size: 12px;
    }

    .fileInput {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    .user-name {
      color: var(--primary-cream);
      font-size: 1.2rem;
      font-weight: 600;
      margin: 0;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    /* Sidebar Navigation */
    .sidebar-nav {
      list-style: none;
      padding: 1rem 0;
    }

    .sidebar-nav li {
      margin: 0.25rem 0;
    }

    .sidebar-nav a {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: all 0.3s ease;
      position: relative;
      border-radius: 0 25px 25px 0;
      margin-right: 1rem;
      font-weight: 500;
    }

    .sidebar-nav a::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: var(--primary-cream);
      transform: scaleY(0);
      transition: transform 0.3s ease;
    }

    .sidebar-nav a:hover,
    .sidebar-nav .active a {
      color: var(--white);
      background: rgba(199, 161, 147, 0.1);
      transform: translateX(10px);
    }

    .sidebar-nav a:hover::before,
    .sidebar-nav .active a::before {
      transform: scaleY(1);
    }

    .sidebar-nav a span {
      margin-right: 1rem;
      width: 20px;
      text-align: center;
      font-size: 1.1rem;
    }

    /* Main Content */
    #content {
      width: 100%;
      padding: 2rem;
      background: transparent;
      position: relative;
    }

    /* Loading Animation */
    .loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 300px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
    }

    .loading img {
      width: 60px;
      height: 60px;
      filter: hue-rotate(20deg);
    }

    .loading-text {
      margin-top: 1rem;
      color: var(--warm-brown);
      font-weight: 500;
    }

    /* Form Controls */
    .form-control {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid rgba(199, 161, 147, 0.2);
      border-radius: 10px;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .form-control:focus {
      background: var(--white);
      border-color: var(--primary-cream);
      box-shadow: 0 0 0 0.2rem rgba(199, 161, 147, 0.25);
    }

    /* Buttons */
    .btn-primary {
      background: linear-gradient(135deg, var(--primary-cream) 0%, var(--accent-red) 100%);
      border: none;
      border-radius: 25px;
      padding: 0.75rem 2rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(199, 161, 147, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(199, 161, 147, 0.4);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      #sidebar {
        margin-left: -280px;
      }
      
      #sidebar.active {
        margin-left: 0;
      }
      
      .wrapper {
        flex-direction: column;
      }
      
      .navbar-nav {
        text-align: center;
      }
      
      .user-section {
        padding: 1.5rem;
      }
      
      #content {
        padding: 1rem;
      }
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-in-up {
      animation: fadeInUp 0.6s ease-out;
    }

    /* Scrollbar Styling */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(199, 161, 147, 0.1);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary-cream);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--accent-red);
    }
  </style>
</head>

<body>
  <!-- Top Navigation -->
  <nav class="navbar navbar-expand-lg top-navbar">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <i class="fas fa-project-diagram me-2"></i>
        Administración de Proyectos SR
      </a>
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/reporteClientes') }}" onclick="cargar();">
              <i class="fas fa-chart-bar me-1"></i> Reporte Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">
              <i class="fas fa-users me-1"></i> Reporte Empleados
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">
              <i class="fas fa-tasks me-1"></i> Proyecto y Tareas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">
              <i class="fas fa-star me-1"></i> Proyectos Principales
            </a>
          </li>
        </ul>
        
        <div class="logo-container">
          <img src="{{asset('/images/sr-negras.png')}}" alt="SR Logo" />
        </div>
      </div>
    </div>
  </nav>

  <div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
      <div class="custom-menu">
        <button type="button" id="sidebarCollapse" class="btn"></button>
      </div>
      
      <div class="user-section">
        <div class="user-logo">
          <?php
          $id_usuario = Auth::id();
          $usuario = json_decode(file_get_contents($baseAPSRAPI.'usuario/' . $id_usuario));
          $url = null;
          $imagen = null;

          if (!empty($usuario->url_imagen)) {
            $imagen = $usuario->url_imagen;
            $url = asset('/data/storage/app/public') . '/' . $imagen;
          } else {
            $imagen = "avatar.png";
            $url = asset('/images/avatar.png');
          }
          ?>
          <form action="{{URL::to('/subir')}}" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            <img class="user-avatar" src="{{$url}}" id="image" alt="Avatar">
            <input type="hidden" id="nombreImagen" name="nombreImagen" value="{{$imagen}}">
            <div class="camera-overlay">
              <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required>
              <i class="fas fa-camera"></i>
            </div>
            <button type="submit" id="subir" style="display: none;"></button>
          </form>
        </div>
        <h3 class="user-name">{{$usuario->usuario}}</h3>
      </div>

      <ul class="sidebar-nav">
        <li class="active">
          <a href="{{ url('/homeAdmin') }}" onclick="cargar();">
            <span><i class="fas fa-home"></i></span>
            Home
          </a>
        </li>
        <li>
          <a href="{{ url('/') }}" onclick="cargar();">
            <span><i class="fas fa-briefcase"></i></span>
            Clientes
          </a>
        </li>
        <li>
          <a href="{{ url('/empleados') }}" onclick="cargar();">
            <span><i class="fas fa-user-friends"></i></span>
            Empleados
          </a>
        </li>
        <li>
          <a href="{{ url('/proyectos') }}" onclick="cargar();">
            <span><i class="fas fa-cogs"></i></span>
            Proyectos
          </a>
        </li>
        <li>
          <a href="{{ route('loginOut') }}" onclick="cargar();">
            <span><i class="fas fa-sign-out-alt"></i></span>
            Cerrar Sesión
          </a>
        </li>
      </ul>
    </nav>

    <!-- Main Content -->
    <div id="content" class="fade-in-up">
      <!-- El contenido se cargará aquí -->
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('/js/popper.js')}}"></script>
  <script src="{{asset('/js/main.js')}}"></script>

  <script>
    // Sidebar toggle functionality
    $('#sidebarCollapse').on('click', function () {
      $('#sidebar').toggleClass('active');
    });

    // File upload functionality
    document.getElementById('archivo').addEventListener('change', handleFileSelect, false);

    function handleFileSelect(evt) {
      var f = evt.target.files[0];
      if (!f) return;

      var reader = new FileReader();
      reader.onload = function(e) {
        var binaryData = e.target.result;
        var base64String = window.btoa(binaryData);
        $("#image").attr("src", "data:image/jpeg;base64," + base64String);
        document.getElementById('subir').click();
      };
      reader.readAsBinaryString(f);
    }

    // Loading function with improved animation
    function cargar() {
      $('#content').html(`
        <div class="loading">
          <img src="{{asset('/images/cargar.gif')}}" alt="Loading" />
          <div class="loading-text">Cargando, por favor espere...</div>
        </div>
      `);
    }

    // Add smooth scrolling
    $('a[href^="#"]').on('click', function(event) {
      var target = $(this.getAttribute('href'));
      if( target.length ) {
        event.preventDefault();
        $('html, body').stop().animate({
          scrollTop: target.offset().top
        }, 1000);
      }
    });

    // Add active class to current navigation item
    $(document).ready(function() {
      var currentPath = window.location.pathname;
      $('.sidebar-nav a').each(function() {
        var href = $(this).attr('href');
        if (href && currentPath.includes(href.split('/').pop())) {
          $(this).parent().addClass('active');
        }
      });
    });
  </script>
</body>
</html>