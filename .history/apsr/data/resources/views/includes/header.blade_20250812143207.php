<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
   <link  rel="icon"   href="{{asset('/images/sr-negras.png')}}" type="image/png" /> 
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="{{asset('/css/style.css')}}">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      --primary: #c7a193;
      --dark: #242424;
      --accent: #756059;
      --light-gray: #8c8c8c;
      --medium-gray: #848484;
      --brown: #4a3832;
      --dark-brown: #3b3c3b;
      --charcoal: #545453;
      --darker-gray: #4c4b4c;
      --rust: #945c54;
      --white: #ffffff;
      --shadow: rgba(36, 36, 36, 0.15);
      --shadow-light: rgba(199, 161, 147, 0.2);
    }

    * {
      transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 50%, #dee2e6 100%);
      position: relative;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 80%, rgba(199, 161, 147, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(117, 96, 89, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(148, 92, 84, 0.05) 0%, transparent 50%);
      pointer-events: none;
      z-index: -1;
    }

    /* Navbar Elegante */
    .navbar {
      background: linear-gradient(135deg, var(--dark) 0%, var(--charcoal) 100%) !important;
      backdrop-filter: blur(15px);
      box-shadow: 0 8px 32px var(--shadow);
      border-bottom: 1px solid rgba(199, 161, 147, 0.3);
      padding: 1rem 2rem;
      position: relative;
      z-index: 1000;
    }

    .navbar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c7a193' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: var(--primary) !important;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
      position: relative;
      overflow: hidden;
    }

    .navbar-brand::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(199, 161, 147, 0.3), transparent);
      transition: left 0.8s;
    }

    .navbar-brand:hover::before {
      left: 100%;
    }

    .navbar-nav .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      margin: 0 0.5rem;
      padding: 0.75rem 1.5rem !important;
      border-radius: 25px;
      position: relative;
      overflow: hidden;
    }

    .navbar-nav .nav-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, var(--primary), var(--rust));
      opacity: 0;
      transform: scale(0);
      border-radius: 25px;
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .navbar-nav .nav-link:hover::before {
      opacity: 0.2;
      transform: scale(1);
    }

    .navbar-nav .nav-link:hover {
      color: var(--white) !important;
      transform: translateY(-2px); /* Reducido de -3px a -2px */
      text-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    .form-inline img {
      border-radius: 50%;
      border: 3px solid var(--primary);
      box-shadow: 0 4px 20px var(--shadow);
      transition: all 0.4s ease;
      animation: pulse 2s infinite;
    }

    .form-inline img:hover {
      /* REMOVIDO: transform: scale(1.1) rotate(5deg); */
      box-shadow: 0 8px 30px var(--shadow-light);
      filter: brightness(1.05);
    }

    @keyframes pulse {
      0% { box-shadow: 0 4px 20px var(--shadow); }
      50% { box-shadow: 0 4px 30px var(--shadow-light); }
      100% { box-shadow: 0 4px 20px var(--shadow); }
    }

    /* Wrapper */
    .wrapper {
      position: relative;
    }

    /* Sidebar Elegante */
    #sidebar {
      min-width: 250px;
      max-width: 250px;
      background: linear-gradient(180deg, var(--dark) 0%, var(--dark-brown) 70%, var(--charcoal) 100%);
      color: var(--white);
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
      position: relative;
      box-shadow: 4px 0 25px var(--shadow);
      overflow: hidden;
    }

    #sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23c7a193' fill-opacity='0.03'%3E%3Cpath d='M20 20c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10zm10 0c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10z'/%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }

    #sidebar.active {
      margin-left: -250px;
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
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary) 0%, var(--rust) 100%);
      border: none;
      box-shadow: 0 6px 20px var(--shadow);
      color: var(--white);
      font-size: 1.2rem;
      position: relative;
      overflow: hidden;
    }

    #sidebarCollapse::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255,255,255,0.3);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: all 0.4s ease;
    }

    #sidebarCollapse:hover::before {
      width: 100px;
      height: 100px;
    }

    #sidebarCollapse:hover {
      /* REMOVIDO: transform: scale(1.1); */
      box-shadow: 0 8px 25px var(--shadow-light);
      filter: brightness(1.1);
    }

    /* Usuario Profile */
    .img.bg-wrap {
      background: linear-gradient(135deg, var(--accent) 0%, var(--rust) 100%);
      position: relative;
      overflow: hidden;
    }

    .img.bg-wrap::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: repeating-conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(255,255,255,0.1) 2deg, transparent 4deg);
      animation: rotate 20s linear infinite;
      pointer-events: none;
    }

    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .user-logo {
      position: relative;
      z-index: 2;
    }

    .user-logo .img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      border: 4px solid var(--white);
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
      cursor: pointer;
      position: relative;
    }

    .user-logo .img:hover {
      /* REMOVIDO: transform: scale(1.1); */
      box-shadow: 0 15px 40px rgba(0,0,0,0.4);
      filter: brightness(1.1);
    }

    .user-logo h1 {
      font-size: 1.4rem;
      font-weight: 600;
      color: var(--white) !important;
      text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
      margin-top: 1rem;
      animation: fadeInUp 0.8s ease-out;
    }

    .inputWrapper {
      position: absolute;
      bottom: 5px;
      right: 5px;
      background: linear-gradient(135deg, var(--primary), var(--rust));
      color: var(--white);
      padding: 10px;
      border-radius: 50%;
      font-size: 0.9rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      cursor: pointer;
      transition: all 0.3s ease;
      z-index: 10;
    }

    .inputWrapper:hover {
      /* REMOVIDO: transform: scale(1.2) rotate(15deg); */
      background: linear-gradient(135deg, var(--rust), var(--primary));
      box-shadow: 0 6px 20px rgba(0,0,0,0.4);
      filter: brightness(1.1);
    }

    .fileInput {
      height: 0%;
      position: absolute;
      top: 0;
      right: 0;
      z-index: 99;
      font-size: 0px;
      opacity: 0;
      -moz-opacity: 0;
      filter: progid:DXImageTransform.Microsoft.Alpha(opacity=0)
    }

    #icono {
      cursor: pointer;
    }

    /* Menú de navegación */
    .list-unstyled {
      padding: 2rem 0;
    }

    .list-unstyled li {
      margin: 0.8rem 0;
      position: relative;
    }

    .list-unstyled a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      padding: 1rem 2rem;
      display: block;
      border-radius: 0 30px 30px 0;
      margin-right: 1rem;
      font-weight: 500;
      position: relative;
      overflow: hidden;
    }

    .list-unstyled a::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 5px;
      background: linear-gradient(180deg, var(--primary), var(--rust));
      transform: scaleY(0);
      transition: transform 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .list-unstyled a::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, rgba(199, 161, 147, 0.1), transparent);
      opacity: 0;
      transition: opacity 0.4s ease;
    }

    .list-unstyled a:hover::before,
    .list-unstyled .active a::before {
      transform: scaleY(1);
    }

    .list-unstyled a:hover::after,
    .list-unstyled .active a::after {
      opacity: 1;
    }

    .list-unstyled a:hover,
    .list-unstyled .active a {
      color: var(--white);
      transform: translateX(10px);
      text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }

    .list-unstyled a span {
      margin-right: 1rem;
      width: 20px;
      text-align: center;
      color: var(--primary);
      transition: all 0.3s ease;
    }

    .list-unstyled a:hover span {
      color: var(--white);
      /* REMOVIDO: transform: scale(1.2); */
      filter: brightness(1.2);
    }

    /* Contenido principal */
    #content {
      width: 100%;
      padding: 2rem;
      min-height: 100vh;
      position: relative;
    }

    #content::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c7a193' fill-opacity='0.03'%3E%3Ccircle cx='40' cy='40' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }

    /* Formularios mejorados */
    .form-control {
      background: rgba(255, 255, 255, 0.9) !important;
      border: 2px solid transparent;
      border-radius: 15px;
      padding: 1rem 1.5rem;
      font-size: 0.95rem;
      box-shadow: 0 4px 15px rgba(199, 161, 147, 0.1);
      backdrop-filter: blur(10px);
    }

    .form-control:focus {
      background: var(--white) !important;
      border-color: var(--primary);
      box-shadow: 0 6px 25px rgba(199, 161, 147, 0.3);
      transform: translateY(-1px); /* Reducido de -2px a -1px */
    }

    /* Efectos de carga elegantes */
    .loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 60vh;
      color: var(--accent);
      font-size: 1.2rem;
      font-weight: 500;
      position: relative;
      background: transparent !important;
    }

    .loading::before {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: conic-gradient(var(--primary), var(--rust), var(--accent), var(--primary));
      border-radius: 50%;
      animation: spinGradient 2s linear infinite;
      opacity: 0.1;
    }

    @keyframes spinGradient {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .loading img {
      max-width: 80px;
      margin-bottom: 2rem;
      border-radius: 15px;
      box-shadow: 0 8px 25px var(--shadow);
      animation: bounce 1.5s ease-in-out infinite;
      position: relative;
      z-index: 2;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }

    /* Botones elegantes */
    .btn-primary {
      background: linear-gradient(135deg, var(--primary) 0%, var(--rust) 100%) !important;
      border: none !important;
      border-radius: 30px;
      padding: 0.75rem 2rem;
      font-weight: 600;
      box-shadow: 0 6px 20px rgba(199, 161, 147, 0.3);
      position: relative;
      overflow: hidden;
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.6s;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-primary:hover {
      transform: translateY(-1px); /* Reducido de -3px a -1px */
      box-shadow: 0 10px 30px rgba(199, 161, 147, 0.4);
    }

    /* Botones de contenido */
    #buttonContainer .button {
      display: inline-block;
      border-radius: 15px 15px 0 0;
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.1), rgba(117, 96, 89, 0.1));
      padding: 0.8rem 1.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(199, 161, 147, 0.2);
    }

    #buttonContainer .button:hover {
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.2), rgba(117, 96, 89, 0.2));
      transform: translateY(-1px); /* Reducido de -2px a -1px */
      box-shadow: 0 8px 25px rgba(199, 161, 147, 0.2);
    }

    /* Animaciones de entrada */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px); /* Reducido de 40px a 20px */
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-30px); /* Reducido de -50px a -30px */
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .fade-in-up {
      animation: fadeInUp 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .slide-in-left {
      animation: slideInLeft 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    /* Cards elegantes para contenido - SIN ESCALA */
    .elegant-card {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(199, 161, 147, 0.2);
      border: 1px solid rgba(255,255,255,0.3);
      padding: 2rem;
      margin-bottom: 2rem;
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .elegant-card:hover {
      transform: translateY(-3px); /* SOLO movimiento vertical, SIN scale */
      box-shadow: 0 15px 50px rgba(199, 161, 147, 0.3);
    }

    .chart-card {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      padding: 1.5rem;
      margin-bottom: 2rem;
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .chart-card:hover {
      transform: translateY(-2px); /* SOLO movimiento vertical, SIN scale */
      box-shadow: 0 12px 40px rgba(199, 161, 147, 0.2);
    }

    /* Responsive */
    @media (max-width: 768px) {
      #sidebar {
        margin-left: -250px;
      }
      
      #sidebar.active {
        margin-left: 0;
      }
      
      .navbar {
        padding: 1rem;
      }
      
      #content {
        padding: 1rem;
      }

      .user-logo .img {
        width: 80px;
        height: 80px;
      }

      .user-logo h1 {
        font-size: 1.2rem;
      }
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(255,255,255,0.1);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, var(--primary), var(--rust));
      border-radius: 10px;
      border: 2px solid transparent;
      background-clip: padding-box;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(180deg, var(--rust), var(--primary));
    }
  </style>

</head>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Administración de proyectos SR</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteClientes') }}" onclick="cargar();">Reporte Clientes</a>
      </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">Reporte Empleados</a>
      </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">Proyecto y Tareas</a>
      </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">Proyectos Principales</a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:66px; height: 66px" src="{{asset('/images/sr-negras.png')}}" />
    </div>
  </div>
</nav>

<div class="wrapper d-flex align-items-stretch">

  <nav id="sidebar" class="slide-in-left">
    <div class="custom-menu">
      <button type="button" id="sidebarCollapse" class="btn btn-primary">
        <i class="fa fa-bars"></i>
      </button>
    </div>
    <div class="img bg-wrap text-center py-4" style="background-image: url({{asset('/images/bg_1.jpg')}});">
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
          <div style="position: relative; display: inline-block;">
            <img class="img" src="{{$url}}" id="image">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
            <button type="submit" id="subir" style="display: none;"></button>
          </div>
        </form>
        <h1>{{$usuario->usuario}}</h1>
      </div>
    </div>
    <ul class="list-unstyled components mb-5">
      <li class="active">
        <a href="{{ url('/homeAdmin') }}" onclick="cargar();"><span class="fa fa-home mr-3"></span> Home</a>
      </li>
      <li>
        <a href="{{ url('/') }}" onclick="cargar();"><span class="fa fa-suitcase mr-3"></span>Clientes</a>
      </li>
      <li>
        <a href="{{ url('/empleados') }}" onclick="cargar();"><span class="fa fa-user-circle mr-3"></span>Empleados</a>
      </li>
      <li>
        <a href="{{ url('/proyectos') }}" onclick="cargar();"><span class="fa fa-gears mr-3"></span>Proyectos</a>
      </li>
      <li>
        <a href="{{ route('loginOut') }}" onclick="cargar();"><span class="fa fa-sign-out mr-3"></span> Cerrar Sesión</a>
      </li>
    </ul>

  </nav>

  <!-- Page Content -->
  <div id="content" class="p-4 p-md-5 pt-5 fade-in-up">
    
    <!-- Dashboard Principal -->
    <div class="container-fluid">
      <div class="row">
        <div class="col-12 mb-4">
          <div class="elegant-card">
            <h2 style="color: var(--dark); font-weight: 700; margin-bottom: 1rem;">
              <i class="fa fa-dashboard" style="color: var(--primary); margin-right: 10px;"></i>
              Dashboard Principal
            </h2>
            <p style="color: var(--accent); font-size: 1.1rem; line-height: 1.7;">
              Bienvenido al sistema de administración de proyectos SR. Utiliza la navegación para acceder a las diferentes secciones.
            </p>
          </div>
        </div>
      </div>
      
      <!-- Gráficas -->
      <div class="row">
        <div class="col-md-6 mb-4">
          <div class="chart-card">
            <h5 style="color: var(--dark); margin-bottom: 1rem;">
              <i class="fa fa-bar-chart" style="color: var(--primary); margin-right: 10px;"></i>
              Proyectos por Mes
            </h5>
            <canvas id="myChart1" width="400" height="200"></canvas>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="chart-card">
            <h5 style="color: var(--dark); margin-bottom: 1rem;">
              <i class="fa fa-pie-chart" style="color: var(--rust); margin-right: 10px;"></i>
              Estado de Proyectos
            </h5>
            <canvas id="myChart2" width="400" height="200"></canvas>
          </div>
        </div>
      </div>
      
      <!-- Google Chart -->
      <div class="row">
        <div class="col-12 mb-4">
          <div class="chart-card">
            <h5 style="color: var(--dark); margin-bottom: 1rem;">
              <i class="fa fa-users" style="color: var(--accent); margin-right: 10px;"></i>
              Distribución de Empleados por Departamento
            </h5>
            <div id="piechart" style="width: 100%; height: 400px;"></div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script src="{{asset('/js/popper.js')}}"></script>
    <script src="{{asset('/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/js/main.js')}}"></script>

    <script type="text/javascript">
      // Sidebar Toggle
      $(document).ready(function () {
        $('#sidebarCollapse').on('click', function () {
          $('#sidebar').toggleClass('active');
        });
        
        // Inicializar gráficas
        initializeCharts();
        initializeGoogleCharts();
      });

      // Funcionalidad de imagen original
      document.getElementById('icono').addEventListener('click', function() {
        document.getElementById('archivo').click();
      });
      
      // Check for the File API support.
      if (window.File && window.FileReader && window.FileList && window.Blob) {
        document.getElementById('archivo').addEventListener('change', handleFileSelect, false);
      } else {
        alert('The File APIs are not fully supported in this browser.');
      }

      function handleFileSelect(evt) {
        var f = evt.target.files[0]; // FileList object
        var reader = new FileReader();
        // Closure to capture the file information.
        reader.onload = (function(theFile) {
          return function(e) {
            var binaryData = e.target.result;
            //Converting Binary Data to base 64
            var base64String = window.btoa(binaryData);
            //showing file converted to base64
            $("#image").attr("src", "data:image/jpeg;base64," + base64String);
            // Agregar efecto de animación al cambiar imagen
            $("#image").addClass('fade-in-up');
            setTimeout(() => {
              $("#image").removeClass('fade-in-up');
            }, 800);
          };
        })(f);
        // Read in the image file as a data URL.
        reader.readAsBinaryString(f);
        document.getElementById('subir').click();
      }

      // Función de carga original con diseño elegante
      function cargar() {
        $('#content').html('<div class="loading"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
      }

      // Inicializar Chart.js
      function initializeCharts() {
        // Chart 1 - Barras
        const ctx1 = document.getElementById('myChart1');
        if (ctx1) {
          new Chart(ctx1, {
            type: 'bar',
            data: {
              labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'],
              datasets: [{
                label: 'Proyectos Completados',
                data: [12, 19, 3, 5, 2, 3],
                backgroundColor: 'rgba(199, 161, 147, 0.8)',
                borderColor: 'rgba(199, 161, 147, 1)',
                borderWidth: 2,
                borderRadius: 8
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  labels: {
                    color: '#4a3832',
                    font: {
                      family: 'Poppins',
                      weight: '500'
                    }
                  }
                }
              },
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: {
                    color: '#756059'
                  },
                  grid: {
                    color: 'rgba(199, 161, 147, 0.2)'
                  }
                },
                x: {
                  ticks: {
                    color: '#756059'
                  },
                  grid: {
                    color: 'rgba(199, 161, 147, 0.2)'
                  }
                }
              }
            }
          });
        }

        // Chart 2 - Doughnut
        const ctx2 = document.getElementById('myChart2');
        if (ctx2) {
          new Chart(ctx2, {
            type: 'doughnut',
            data: {
              labels: ['Activos', 'Pendientes', 'Completados'],
              datasets: [{
                data: [55, 25, 20],
                backgroundColor: [
                  'rgba(199, 161, 147, 0.8)',
                  'rgba(148, 92, 84, 0.8)',
                  'rgba(117, 96, 89, 0.8)'
                ],
                borderColor: [
                  'rgba(199, 161, 147, 1)',
                  'rgba(148, 92, 84, 1)',
                  'rgba(117, 96, 89, 1)'
                ],
                borderWidth: 3
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  position: 'bottom',
                  labels: {
                    color: '#4a3832',
                    font: {
                      family: 'Poppins',
                      weight: '500'
                    },
                    padding: 20
                  }
                }
              }
            }
          });
        }
      }

      // Inicializar Google Charts
      function initializeGoogleCharts() {
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);
      }

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Departamento', 'Empleados'],
          ['Desarrollo',     11],
          ['Diseño',         2],
          ['Marketing',      2],
          ['Administración', 2],
          ['Ventas',         7]
        ]);

        var options = {
          title: 'Distribución de Empleados por Departamento',
          titleTextStyle: {
            color: '#4a3832',
            fontName: 'Poppins',
            fontSize: 16,
            bold: true
          },
          colors: ['#c7a193', '#945c54', '#756059', '#8c8c8c', '#4a3832'],
          backgroundColor: 'transparent',
          legend: {
            textStyle: {
              color: '#756059',
              fontName: 'Poppins'
            }
          },
          pieSliceTextStyle: {
            color: '#ffffff',
            fontName: 'Poppins',
            fontSize: 12
          },
          chartArea: {
            left: 50,
            top: 50,
            width: '90%',
            height: '80%'
          }
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));
        chart.draw(data, options);
      }

      /* REMOVIDO: Efectos de parallax que causaban movimiento de la vista
      window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelector('.img.bg-wrap');
        if (parallax) {
          const speed = scrolled * 0.5;
          parallax.style.transform = `translateY(${speed}px)`;
        }
      });
      */

      // Animación de entrada para elementos - SIMPLIFICADA
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            // REMOVIDO: entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);

      // Observar elementos para animaciones - SIN TRANSFORMS
      document.querySelectorAll('.elegant-card, .chart-card').forEach(el => {
        el.style.opacity = '0';
        // REMOVIDO: el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0.0, 0.2, 1)';
        observer.observe(el);
      });

      // Efectos de hover mejorados - SIN ESCALADO
      document.addEventListener('DOMContentLoaded', function() {
        // Efecto de ripple en botones - SIMPLIFICADO
        const buttons = document.querySelectorAll('.btn, .nav-link');
        buttons.forEach(button => {
          button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.position = 'absolute';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'rgba(255,255,255,0.6)';
            // REMOVIDO: ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'ripple 0.6s linear';
            ripple.style.pointerEvents = 'none';
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => {
              ripple.remove();
            }, 600);
          });
        });

        // Agregar el CSS del ripple - MODIFICADO SIN SCALE
        const style = document.createElement('style');
        style.textContent = `
          @keyframes ripple {
            0% {
              opacity: 1;
              width: 0;
              height: 0;
            }
            100% {
              opacity: 0;
              width: 100px;
              height: 100px;
            }
          }
        `;
        document.head.appendChild(style);
      });

      // Responsive charts redraw
      window.addEventListener('resize', function() {
        if (typeof google !== 'undefined' && google.visualization) {
          drawChart();
        }
      });
    </script>

  </div>
</div>

</body>
</html>