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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" /> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="{{asset('/css/style.css')}}">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      /* Dark Theme Colors */
      --bg-primary: #0f0f23;
      --bg-secondary: #16213e;
      --bg-tertiary: #1e293b;
      --bg-card: #1e2a3a;
      --bg-elevated: #2a3441;
      --bg-hover: #334155;
      
      /* Text Colors */
      --text-primary: #f8fafc;
      --text-secondary: #cbd5e1;
      --text-muted: #64748b;
      
      /* Accent Colors */
      --primary-color: #6366f1;
      --primary-light: #818cf8;
      --primary-dark: #4338ca;
      --accent-cyan: #06b6d4;
      --accent-emerald: #10b981;
      --accent-amber: #f59e0b;
      --accent-rose: #f43f5e;
      
      /* Borders & Shadows */
      --border-color: #334155;
      --border-light: #475569;
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.3);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.4);
      --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.5);
      --shadow-xl: 0 25px 50px rgba(0, 0, 0, 0.6);
      
      /* Border Radius */
      --radius: 12px;
      --radius-lg: 16px;
      --radius-xl: 20px;
      
      /* Transitions */
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --transition-fast: all 0.15s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-primary);
      color: var(--text-primary);
      line-height: 1.6;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    /* Navbar elegante y moderno */
    .navbar {
      background: rgba(30, 41, 59, 0.95) !important;
      backdrop-filter: blur(20px);
      border: none !important;
      border-bottom: 1px solid var(--border-color) !important;
      box-shadow: var(--shadow-md);
      padding: 1rem 0 !important;
      position: sticky;
      top: 0;
      z-index: 1030;
    }

    .navbar-brand {
      font-weight: 700 !important;
      font-size: 1.4rem !important;
      color: var(--text-primary) !important;
      display: flex;
      align-items: center;
      letter-spacing: -0.025em;
    }

    .navbar-brand i {
      color: var(--primary-color);
      margin-right: 0.75rem;
      font-size: 1.5rem;
    }

    .navbar-nav .nav-link {
      font-weight: 500 !important;
      color: var(--text-secondary) !important;
      padding: 0.75rem 1.25rem !important;
      border-radius: var(--radius) !important;
      margin: 0 0.25rem !important;
      transition: var(--transition) !important;
      position: relative;
    }

    .navbar-nav .nav-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, var(--primary-color), var(--accent-cyan));
      opacity: 0;
      border-radius: var(--radius);
      transition: var(--transition);
      z-index: -1;
    }

    .navbar-nav .nav-link:hover {
      color: var(--text-primary) !important;
      transform: translateY(-1px);
    }

    .navbar-nav .nav-link:hover::before {
      opacity: 0.1;
    }

    .navbar-nav .nav-link i {
      margin-right: 0.5rem;
      opacity: 0.8;
      font-size: 0.9rem;
    }

    .navbar-toggler {
      border: 1px solid var(--border-color) !important;
      background: var(--bg-elevated);
      border-radius: var(--radius);
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28248, 250, 252, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    /* Logo container moderno */
    .form-inline img {
      border-radius: var(--radius) !important;
      box-shadow: var(--shadow-sm) !important;
      border: 2px solid var(--border-color) !important;
      transition: var(--transition) !important;
    }

    .form-inline img:hover {
      transform: scale(1.05);
      border-color: var(--primary-color) !important;
      box-shadow: var(--shadow-md) !important;
    }

    /* Sidebar moderno y elegante */
    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: var(--bg-secondary);
      color: var(--text-primary);
      transition: var(--transition);
      box-shadow: var(--shadow-xl);
      position: relative;
      border-right: 1px solid var(--border-color);
    }

    #sidebar.active {
      min-width: 80px;
      max-width: 80px;
    }

    #sidebar.active .components span {
      display: none;
    }

    #sidebar.active .user-logo h1 {
      display: none;
    }

    #sidebar.active .user-profile {
      padding: 1.5rem 0.5rem;
    }

    .custom-menu {
      position: absolute;
      top: 1.5rem;
      right: 1.5rem;
      z-index: 999;
    }

    .custom-menu button {
      background: var(--primary-color) !important;
      border: none !important;
      border-radius: 50% !important;
      width: 45px !important;
      height: 45px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      transition: var(--transition) !important;
      box-shadow: var(--shadow-md) !important;
    }

    .custom-menu button:hover {
      background: var(--primary-light) !important;
      transform: scale(1.1) !important;
      box-shadow: var(--shadow-lg) !important;
    }

    .custom-menu button:focus {
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3) !important;
    }

    /* Perfil de usuario elegante */
    .img.bg-wrap {
      background: linear-gradient(135deg, var(--bg-tertiary) 0%, var(--bg-elevated) 100%) !important;
      border-bottom: 1px solid var(--border-color) !important;
      padding: 2rem !important;
      position: relative;
    }

    .img.bg-wrap::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-cyan));
    }

    .user-logo {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .user-logo img {
      border: 3px solid var(--primary-color) !important;
      box-shadow: var(--shadow-lg) !important;
      transition: var(--transition) !important;
      position: relative;
    }

    .user-logo img:hover {
      transform: scale(1.05);
      box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
    }

    .user-logo h1 {
      color: var(--text-primary) !important;
      font-weight: 600 !important;
      margin-top: 1rem !important;
      font-size: 1.3rem !important;
      letter-spacing: -0.025em !important;
    }

    .fa-camera-retro {
      color: white !important;
      background: var(--primary-color) !important;
      padding: 8px !important;
      border-radius: 50% !important;
      box-shadow: var(--shadow-md) !important;
      cursor: pointer !important;
      transition: var(--transition) !important;
      position: absolute !important;
      bottom: 5px !important;
      right: 5px !important;
      width: 32px !important;
      height: 32px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 0.8rem !important;
    }

    .fa-camera-retro:hover {
      background: var(--primary-light) !important;
      transform: scale(1.1) !important;
      box-shadow: var(--shadow-lg) !important;
    }

    /* Menú de navegación moderno */
    #sidebar ul.components {
      padding: 1rem 0;
    }

    #sidebar ul.components li {
      margin: 0.25rem 1rem;
    }

    #sidebar ul.components li:last-child {
      border-bottom: none;
    }

    #sidebar ul.components li a {
      color: var(--text-secondary) !important;
      padding: 1rem 1.25rem !important;
      font-weight: 500 !important;
      display: flex !important;
      align-items: center !important;
      border-radius: var(--radius) !important;
      transition: var(--transition) !important;
      text-decoration: none !important;
      position: relative;
      overflow: hidden;
    }

    #sidebar ul.components li a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary-color), var(--accent-cyan));
      transition: left 0.4s ease;
      z-index: -1;
      opacity: 0.1;
    }

    #sidebar ul.components li a:hover,
    #sidebar ul.components li.active a {
      background: var(--bg-hover) !important;
      color: var(--text-primary) !important;
      transform: translateX(8px);
      box-shadow: var(--shadow-sm);
    }

    #sidebar ul.components li a:hover::before,
    #sidebar ul.components li.active a::before {
      left: 0;
    }

    #sidebar ul.components li.active a {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
      color: white !important;
      box-shadow: var(--shadow-md);
    }

    #sidebar ul.components li a span {
      margin-right: 1rem !important;
      width: 20px !important;
      text-align: center !important;
      font-size: 1rem !important;
    }

    /* Contenido principal */
    #content {
      width: 100%;
      padding: 2rem !important;
      background: var(--bg-primary);
      transition: var(--transition);
      min-height: calc(100vh - 80px);
    }

    /* Elementos de formulario modernos */
    .form-control {
      background: var(--bg-elevated) !important;
      border: 2px solid var(--border-color) !important;
      border-radius: var(--radius) !important;
      padding: 0.75rem 1rem !important;
      font-weight: 500 !important;
      transition: var(--transition) !important;
      color: var(--text-primary) !important;
    }

    .form-control:focus {
      background: var(--bg-elevated) !important;
      border-color: var(--primary-color) !important;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
      color: var(--text-primary) !important;
    }

    .form-control::placeholder {
      color: var(--text-muted) !important;
    }

    /* Botones modernos */
    .btn {
      font-weight: 600 !important;
      padding: 0.75rem 1.5rem !important;
      border-radius: var(--radius) !important;
      border: none !important;
      transition: var(--transition) !important;
      position: relative;
      overflow: hidden;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
      box-shadow: var(--shadow-sm) !important;
      color: white !important;
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .btn-primary:hover {
      transform: translateY(-2px) !important;
      box-shadow: var(--shadow-md) !important;
      background: linear-gradient(135deg, var(--primary-light), var(--primary-color)) !important;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-success {
      background: linear-gradient(135deg, var(--accent-emerald), #059669) !important;
      color: white !important;
      box-shadow: var(--shadow-sm) !important;
    }

    .btn-success:hover {
      transform: translateY(-2px) !important;
      box-shadow: var(--shadow-md) !important;
      background: linear-gradient(135deg, #10b981, var(--accent-emerald)) !important;
    }

    /* Tablas modernas */
    .table {
      color: var(--text-primary) !important;
    }

    .table-dark {
      background: var(--bg-card) !important;
      border-radius: var(--radius-lg) !important;
      overflow: hidden !important;
      box-shadow: var(--shadow-lg) !important;
      border: 1px solid var(--border-color) !important;
    }

    .table-dark th,
    .table-dark td {
      border-color: var(--border-color) !important;
      padding: 1rem !important;
    }

    .table-dark thead th {
      background: var(--bg-elevated) !important;
      border-bottom: 2px solid var(--border-color) !important;
      font-weight: 700 !important;
      text-transform: uppercase !important;
      font-size: 0.85rem !important;
      letter-spacing: 0.05em !important;
      color: var(--text-secondary) !important;
    }

    .table-dark tbody tr:hover {
      background: var(--bg-hover) !important;
      transform: scale(1.01);
    }

    /* Cards elegantes */
    .card {
      background: var(--bg-card) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-xl) !important;
      box-shadow: var(--shadow-lg) !important;
      overflow: hidden !important;
      transition: var(--transition) !important;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-xl);
    }

    .card-header {
      background: var(--bg-elevated) !important;
      border-bottom: 1px solid var(--border-color) !important;
      font-weight: 700 !important;
      padding: 1.5rem !important;
    }

    /* Animación de carga moderna */
    .loading {
      color: var(--text-primary) !important;
      background: var(--bg-card) !important;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      justify-content: center !important;
      min-height: 400px !important;
      border-radius: var(--radius-xl) !important;
      box-shadow: var(--shadow-lg) !important;
      border: 1px solid var(--border-color) !important;
    }

    .loading img {
      filter: brightness(1.2) !important;
      border-radius: 50% !important;
    }

    .loading span {
      font-weight: 500 !important;
      margin-top: 1rem !important;
      color: var(--text-secondary) !important;
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-primary);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border-color);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--border-light);
    }

    /* Archivo input oculto */
    .fileInput {
      position: absolute !important;
      opacity: 0 !important;
      width: 100% !important;
      height: 100% !important;
      cursor: pointer !important;
      z-index: 10 !important;
    }

    /* Container de botones */
    #buttonContainer .button {
      display: inline-block !important;
      border-radius: var(--radius) var(--radius) 0 0 !important;
      background: var(--bg-card) !important;
      color: var(--text-primary) !important;
      padding: 12px 20px !important;
      cursor: pointer !important;
      border: 1px solid var(--border-color) !important;
      font-weight: 600 !important;
      transition: var(--transition) !important;
    }

    #buttonContainer .button:hover {
      background: var(--bg-hover) !important;
      transform: translateY(-2px) !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.2rem !important;
      }
      
      #sidebar {
        min-width: 80px !important;
        max-width: 80px !important;
      }

      #sidebar ul.components li a span {
        display: none !important;
      }
      
      #content {
        padding: 1rem !important;
      }

      .user-logo h1 {
        display: none !important;
      }

      .img.bg-wrap {
        padding: 1.5rem 0.5rem !important;
      }
    }

    /* DataTables tema oscuro */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: var(--text-primary) !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      background: var(--bg-elevated) !important;
      border: 1px solid var(--border-color) !important;
      color: var(--text-primary) !important;
      border-radius: var(--radius) !important;
    }

    .page-link {
      background: var(--bg-elevated) !important;
      border-color: var(--border-color) !important;
      color: var(--text-primary) !important;
    }

    .page-link:hover {
      background: var(--bg-hover) !important;
      border-color: var(--border-color) !important;
      color: var(--text-primary) !important;
    }

    .page-item.active .page-link {
      background: var(--primary-color) !important;
      border-color: var(--primary-color) !important;
    }

    /* Mejoras de accesibilidad */
    .nav-link:focus,
    .components a:focus,
    .btn:focus {
      outline: 2px solid var(--primary-color) !important;
      outline-offset: 2px !important;
    }

    /* Animaciones */
    .wrapper {
      animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Estados especiales */
    .navbar-nav .nav-link.active {
      color: var(--primary-light) !important;
      background: rgba(99, 102, 241, 0.15) !important;
    }
  </style>

</head>

<nav class="navbar navbar-expand-lg navbar-light">
  <a class="navbar-brand" href="#">
    <i class="fas fa-project-diagram"></i>
    Administración de proyectos SR
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteClientes') }}" onclick="cargar();">
          <i class="fas fa-chart-bar"></i>Reporte Clientes
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">
          <i class="fas fa-users"></i>Reporte Empleados
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">
          <i class="fas fa-tasks"></i>Proyecto y Tareas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">
          <i class="fas fa-star"></i>Proyectos Principales
        </a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:50px; height:50px;" src="{{asset('/images/sr-negras.png')}}" />
    </div>
  </div>
</nav>

<div class="wrapper d-flex align-items-stretch">

  <nav id="sidebar">
    <div class="custom-menu">
      <button type="button" id="sidebarCollapse" class="btn btn-primary">
        <i class="fas fa-bars"></i>
      </button>
    </div>
    <div class="img bg-wrap text-center">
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
            <img class="img" style="width: 85px; height: 85px; border-radius: 50%; object-fit: cover;" src="{{$url}}" id="image">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          </div>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1>{{$usuario->usuario}}</h1>
      </div>
    </div>
    <ul class="list-unstyled components mb-5">
      <li class="active">
        <a href="{{ url('/homeAdmin') }}" onclick="cargar();">
          <span class="fas fa-home"></span>
          Home
        </a>
      </li>
      <li>
        <a href="{{ url('/') }}" onclick="cargar();">
          <span class="fas fa-briefcase"></span>
          Clientes
        </a>
      </li>
      <li>
        <a href="{{ url('/empleados') }}" onclick="cargar();">
          <span class="fas fa-user-circle"></span>
          Empleados
        </a>
      </li>
      <li>
        <a href="{{ url('/proyectos') }}" onclick="cargar();">
          <span class="fas fa-cogs"></span>
          Proyectos
        </a>
      </li>
      <li>
        <a href="{{ route('loginOut') }}" onclick="cargar();">
          <span class="fas fa-sign-out-alt"></span>
          Cerrar Sesión
        </a>
      </li>
    </ul>
  </nav>

  <!-- Page Content  -->
  <div id="content" class="p-4 p-md-5 pt-5">

    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script src="{{asset('/js/popper.js')}}"></script>
    <script src="{{asset('/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/js/main.js')}}"></script>

    <script type="text/javascript">
      // Funcionalidad del sidebar collapse
      $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
      });

      // Función de cambio de imagen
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
          };
        })(f);
        // Read in the image file as a data URL.
        reader.readAsBinaryString(f);
        document.getElementById('subir').click();
      }

      function cargar() {
        $('#content').html('<div class="loading"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" style="width: 64px; height: 64px; margin-bottom: 1rem;" /><center><br/><span style="font-weight: 500;">Un momento, por favor...</span></div>');
      }

      // Mejorar la experiencia del navbar responsive
      $('.navbar-toggler').click(function() {
        $('#navbarSupportedContent').toggleClass('show');
      });

      // Cerrar navbar en móviles al hacer click en un enlace
      $('.navbar-nav .nav-link').click(function() {
        $('.navbar-collapse').removeClass('show');
      });

      // Actualizar estado activo del menú
      function setActiveMenuItem(element) {
        $('#sidebar ul.components li').removeClass('active');
        $(element).closest('li').addClass('active');
      }

      // Agregar funcionalidad a los enlaces del sidebar
      $('#sidebar ul.components li a').click(function(e) {
        setActiveMenuItem(this);
      });

      // Mejorar la animación del sidebar collapse
      $('#sidebarCollapse').hover(
        function() {
          $(this).css('transform', 'scale(1.1)');
        },
        function() {
          $(this).css('transform', 'scale(1)');
        }
      );

      // Efecto hover para las cards y elementos interactivos
      $(document).ready(function() {
        // Efectos suaves en elementos interactivos
        $('.card, .btn, .form-control').hover(
          function() {
            $(this).css('transform', 'translateY(-2px)');
          },
          function() {
            $(this).css('transform', 'translateY(0)');
          }
        );

        // Animación de entrada para el contenido
        $('#content').css('opacity', '0').animate({'opacity': '1'}, 600);

        // Mejorar la experiencia de focus en formularios
        $('.form-control').focus(function() {
          $(this).closest('.form-group').addClass('focused');
        }).blur(function() {
          $(this).closest('.form-group').removeClass('focused');
        });
      });

      // Función para mostrar notificaciones (opcional)
      function showNotification(message, type = 'info') {
        // Implementar sistema de notificaciones si es necesario
        console.log(`${type}: ${message}`);
      }

      // Mejorar la accesibilidad con navegación por teclado
      $(document).keydown(function(e) {
        // Esc para cerrar modales o menús
        if (e.keyCode === 27) {
          $('.navbar-collapse').removeClass('show');
        }
      });
    </script>

</body>
</html>