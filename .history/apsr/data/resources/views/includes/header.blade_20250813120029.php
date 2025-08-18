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
  <link rel="icon" href="{{asset('/images/logo_cac.png')}}" type="image/png" /> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      /* Colores inspirados en la tesorería */
      --bg-primary: #f8fafc;
      --bg-secondary: #34495e;
      --bg-tertiary: #3a5169;
      --bg-card: #ffffff;
      --bg-elevated: #ffffff;
      --bg-hover: #e2e8f0;
      
      /* Colores de texto actualizados */
      --text-primary: #334155;
      --text-secondary: #64748b;
      --text-muted: #94a3b8;
      --text-white: #ffffff;
      
      /* Colores de acento similares a la tesorería */
      --primary-color: #3b82f6;
      --primary-light: #60a5fa;
      --primary-dark: #1e40af;
      --accent-teal: #14b8a6;
      --accent-emerald: #10b981;
      --accent-orange: #f97316;
      --accent-red: #ef4444;
      --accent-blue: #0ea5e9;
      
      /* Bordes y sombras más suaves */
      --border-color: #e2e8f0;
      --border-light: #cbd5e1;
      --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
      --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
      --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
      --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.1);
      
      /* Border radius más sutil */
      --radius: 8px;
      --radius-lg: 12px;
      --radius-xl: 16px;
      
      /* Transiciones */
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
      animation: bodyFadeIn 0.8s ease-out;
    }

    /* =================================
       ANIMACIONES PRINCIPALES (mantenidas pero suavizadas)
    ================================= */

    @keyframes bodyFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideInFromLeft {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInFromRight {
      from {
        opacity: 0;
        transform: translateX(30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInFromTop {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInFromBottom {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.95);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes gentlePulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.02); }
    }

    /* =================================
       NAVBAR ESTILO TESORERÍA
    ================================= */

    .navbar {
      background: var(--bg-secondary) !important;
      border: none !important;
      border-bottom: 1px solid var(--border-color) !important;
      box-shadow: var(--shadow-md);
      padding: 1rem 0 !important;
      position: sticky;
      top: 0;
      z-index: 1030;
      animation: slideInFromTop 0.6s ease-out;
    }

    .navbar-brand {
      font-weight: 700 !important;
      font-size: 1.4rem !important;
      color: var(--text-white) !important;
      display: flex;
      align-items: center;
      letter-spacing: -0.025em;
      animation: slideInFromLeft 0.8s ease-out;
    }

    .navbar-brand i {
      color: var(--primary-light);
      margin-right: 0.75rem;
      font-size: 1.5rem;
    }

    .navbar-nav {
      animation: slideInFromRight 0.8s ease-out 0.3s both;
    }

    .navbar-nav .nav-link {
      font-weight: 500 !important;
      color: rgba(255, 255, 255, 0.8) !important;
      padding: 0.75rem 1.25rem !important;
      border-radius: var(--radius) !important;
      margin: 0 0.25rem !important;
      transition: var(--transition) !important;
      position: relative;
    }

    .navbar-nav .nav-link:hover {
      color: var(--text-white) !important;
      background: rgba(255, 255, 255, 0.1) !important;
      transform: translateY(-1px);
    }

    .navbar-nav .nav-link i {
      margin-right: 0.5rem;
      font-size: 0.9rem;
    }

    .navbar-toggler {
      border: 1px solid rgba(255, 255, 255, 0.3) !important;
      border-radius: var(--radius);
    }

    .form-inline img {
      border-radius: var(--radius) !important;
      box-shadow: var(--shadow-sm) !important;
      border: 2px solid var(--border-light) !important;
      transition: var(--transition) !important;
    }

    .form-inline img:hover {
      transform: scale(1.05);
      border-color: var(--primary-color) !important;
    }

    /* =================================
       SIDEBAR ESTILO TESORERÍA
    ================================= */

    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: var(--bg-card);
      color: var(--text-primary);
      transition: var(--transition);
      box-shadow: var(--shadow-lg);
      position: relative;
      border-right: 1px solid var(--border-color);
      animation: slideInFromLeft 0.8s ease-out;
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

    .custom-menu {
      position: absolute;
      top: 1.5rem;
      right: 1.5rem;
      z-index: 999;
    }

    .custom-menu button {
      background: var(--primary-color) !important;
      border: none !important;
      border-radius: var(--radius) !important;
      width: 40px !important;
      height: 40px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      transition: var(--transition) !important;
      box-shadow: var(--shadow-sm) !important;
    }

    .custom-menu button:hover {
      background: var(--primary-dark) !important;
      transform: scale(1.05) !important;
      box-shadow: var(--shadow-md) !important;
    }

    /* =================================
       PERFIL DE USUARIO ESTILO TESORERÍA
    ================================= */

    .img.bg-wrap {
      background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%) !important;
      border-bottom: 1px solid var(--border-color) !important;
      padding: 2rem !important;
      position: relative;
    }

    .user-logo {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .user-logo img {
      border: 3px solid var(--primary-color) !important;
      box-shadow: var(--shadow-md) !important;
      transition: var(--transition) !important;
    }

    .user-logo img:hover {
      transform: scale(1.05);
      box-shadow: var(--shadow-lg);
    }

    .user-logo h1 {
      color: var(--text-white) !important;
      font-weight: 600 !important;
      margin-top: 1rem !important;
      font-size: 1.2rem !important;
      letter-spacing: -0.025em !important;
    }

    .fa-camera-retro {
      color: white !important;
      background: var(--primary-color) !important;
      padding: 6px !important;
      border-radius: 50% !important;
      box-shadow: var(--shadow-sm) !important;
      cursor: pointer !important;
      transition: var(--transition) !important;
      position: absolute !important;
      bottom: 5px !important;
      right: 5px !important;
      width: 28px !important;
      height: 28px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 0.7rem !important;
    }

    .fa-camera-retro:hover {
      background: var(--primary-dark) !important;
      transform: scale(1.1) !important;
    }

    /* =================================
       MENÚ DE NAVEGACIÓN ESTILO TESORERÍA
    ================================= */

    #sidebar ul.components {
      padding: 1rem 0;
      background: var(--bg-card);
    }

    #sidebar ul.components li {
      margin: 0.25rem 1rem;
    }

    #sidebar ul.components li a {
      color: var(--text-secondary) !important;
      padding: 0.875rem 1rem !important;
      font-weight: 500 !important;
      display: flex !important;
      align-items: center !important;
      border-radius: var(--radius) !important;
      transition: var(--transition) !important;
      text-decoration: none !important;
      position: relative;
    }

    #sidebar ul.components li a:hover {
      background: var(--bg-hover) !important;
      color: var(--text-primary) !important;
      transform: translateX(5px);
    }

    #sidebar ul.components li.active a {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
      color: white !important;
      box-shadow: var(--shadow-sm);
    }

    #sidebar ul.components li a span {
      margin-right: 0.875rem !important;
      width: 18px !important;
      text-align: center !important;
      font-size: 0.95rem !important;
    }

    /* =================================
       CONTENIDO PRINCIPAL
    ================================= */

    #content {
      width: 100%;
      padding: 2rem !important;
      background: var(--bg-primary);
      transition: var(--transition);
      min-height: calc(100vh - 80px);
    }

    /* =================================
       ELEMENTOS DE FORMULARIO ESTILO TESORERÍA
    ================================= */

    .form-control {
      background: var(--bg-card) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius) !important;
      padding: 0.75rem 1rem !important;
      font-weight: 400 !important;
      transition: var(--transition) !important;
      color: var(--text-primary) !important;
    }

    .form-control:focus {
      background: var(--bg-card) !important;
      border-color: var(--primary-color) !important;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
      color: var(--text-primary) !important;
    }

    .form-control::placeholder {
      color: var(--text-muted) !important;
    }

    /* =================================
       BOTONES ESTILO TESORERÍA
    ================================= */

    .btn {
      font-weight: 500 !important;
      padding: 0.625rem 1.25rem !important;
      border-radius: var(--radius) !important;
      border: none !important;
      transition: var(--transition) !important;
    }

    .btn-primary {
      background: var(--primary-color) !important;
      box-shadow: var(--shadow-sm) !important;
      color: white !important;
    }

    .btn-primary:hover {
      background: var(--primary-dark) !important;
      transform: translateY(-1px) !important;
      box-shadow: var(--shadow-md) !important;
    }

    .btn-success {
      background: var(--accent-emerald) !important;
      color: white !important;
      box-shadow: var(--shadow-sm) !important;
    }

    .btn-success:hover {
      background: #059669 !important;
      transform: translateY(-1px) !important;
      box-shadow: var(--shadow-md) !important;
    }

    /* =================================
       TABLAS ESTILO TESORERÍA
    ================================= */

    .table {
      color: var(--text-primary) !important;
      background: var(--bg-card) !important;
    }

    .table-dark {
      background: var(--bg-card) !important;
      border-radius: var(--radius-lg) !important;
      overflow: hidden !important;
      box-shadow: var(--shadow-md) !important;
      border: 1px solid var(--border-color) !important;
    }

    .table-dark th,
    .table-dark td {
      border-color: var(--border-color) !important;
      padding: 1rem !important;
      color: var(--text-primary) !important;
    }

    .table-dark thead th {
      background: var(--bg-hover) !important;
      border-bottom: 1px solid var(--border-color) !important;
      font-weight: 600 !important;
      font-size: 0.875rem !important;
      color: var(--text-primary) !important;
    }

    .table-dark tbody tr:hover {
      background: var(--bg-hover) !important;
    }

    /* =================================
       CARDS ESTILO TESORERÍA
    ================================= */

    .card {
      background: var(--bg-card) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-lg) !important;
      box-shadow: var(--shadow-md) !important;
      overflow: hidden !important;
      transition: var(--transition) !important;
    }

    .card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    .card-header {
      background: var(--bg-hover) !important;
      border-bottom: 1px solid var(--border-color) !important;
      font-weight: 600 !important;
      padding: 1.25rem !important;
      color: var(--text-primary) !important;
    }

    /* =================================
       ANIMACIÓN DE CARGA ESTILO TESORERÍA
    ================================= */

    .loading {
      color: var(--text-primary) !important;
      background: var(--bg-card) !important;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      justify-content: center !important;
      min-height: 400px !important;
      border-radius: var(--radius-lg) !important;
      box-shadow: var(--shadow-md) !important;
      border: 1px solid var(--border-color) !important;
    }

    .loading span {
      font-weight: 500 !important;
      margin-top: 1rem !important;
      color: var(--text-secondary) !important;
    }

    /* =================================
       SCROLLBAR ESTILO TESORERÍA
    ================================= */

    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-primary);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border-light);
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--text-muted);
    }

    /* =================================
       DATATABLES ESTILO TESORERÍA
    ================================= */

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: var(--text-primary) !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      background: var(--bg-card) !important;
      border: 1px solid var(--border-color) !important;
      color: var(--text-primary) !important;
      border-radius: var(--radius) !important;
    }

    .page-link {
      background: var(--bg-card) !important;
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

    /* =================================
       RESPONSIVE
    ================================= */

    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.1rem !important;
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

    /* =================================
       UTILITIES ADICIONALES
    ================================= */

    .fileInput {
      position: absolute !important;
      opacity: 0 !important;
      width: 100% !important;
      height: 100% !important;
      cursor: pointer !important;
      z-index: 10 !important;
    }

    #buttonContainer {
      margin-top: 1rem;
    }

    #buttonContainer .button {
      display: inline-block !important;
      border-radius: var(--radius) var(--radius) 0 0 !important;
      background: var(--bg-card) !important;
      color: var(--text-primary) !important;
      padding: 0.75rem 1.25rem !important;
      cursor: pointer !important;
      border: 1px solid var(--border-color) !important;
      font-weight: 500 !important;
      transition: var(--transition) !important;
    }

    #buttonContainer .button:hover {
      background: var(--bg-hover) !important;
    }

    /* Estados especiales */
    .navbar-nav .nav-link.active {
      color: var(--text-white) !important;
      background: rgba(255, 255, 255, 0.15) !important;
    }

    /* Mejoras de accesibilidad */
    .nav-link:focus,
    .components a:focus,
    .btn:focus {
      outline: 2px solid var(--primary-color) !important;
      outline-offset: 2px !important;
    }

    /* Animación principal del wrapper */
    .wrapper {
      animation: scaleIn 0.6s ease-out;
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
      <img style="width:50px; height:50px;" src="{{asset('/images/logo_cac.png')}}" />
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
      // =================================
      // FUNCIONES ORIGINALES MANTENIDAS
      // =================================

      $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
        
        const icon = $(this).find('i');
        if ($('#sidebar').hasClass('active')) {
          icon.css('transform', 'rotate(90deg)');
        } else {
          icon.css('transform', 'rotate(0deg)');
        }
      });

      document.getElementById('icono').addEventListener('click', function() {
        document.getElementById('archivo').click();
      });
      
      if (window.File && window.FileReader && window.FileList && window.Blob) {
        document.getElementById('archivo').addEventListener('change', handleFileSelect, false);
      } else {
        alert('The File APIs are not fully supported in this browser.');
      }

      function handleFileSelect(evt) {
        var f = evt.target.files[0];
        var reader = new FileReader();
        reader.onload = (function(theFile) {
          return function(e) {
            var binaryData = e.target.result;
            var base64String = window.btoa(binaryData);
            $("#image").attr("src", "data:image/jpeg;base64," + base64String);
          };
        })(f);
        reader.readAsBinaryString(f);
        document.getElementById('subir').click();
      }

      function cargar() {
        $('#content').html(`
          <div class="loading" style="text-align:center; padding: 2rem;">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Cargando...</span>
            </div>
            <br/>
            <span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem; display: block;">Un momento, por favor...</span>
          </div>
        `);
      }

      // =================================
      // FUNCIONES DE ANIMACIÓN SUAVIZADAS
      // =================================

      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      
      if (prefersReducedMotion) {
        document.body.classList.add('reduced-motion');
      }

      $(document).ready(function() {
        // Aplicar animaciones escalonadas más suaves
        $('#sidebar ul.components li').each(function(index) {
          $(this).css('animation-delay', (0.3 + index * 0.1) + 's');
        });

        $('.card').each(function(index) {
          $(this).css('animation-delay', (0.2 + index * 0.15) + 's');
        });

        $('.table tbody tr').each(function(index) {
          $(this).css('animation-delay', (0.1 + (index % 8) * 0.03) + 's');
        });

        // Efectos de hover más suaves
        $('.btn').hover(
          function() {
            if (!prefersReducedMotion) {
              $(this).css('transform', 'translateY(-1px)');
            }
          },
          function() {
            if (!prefersReducedMotion) {
              $(this).css('transform', 'translateY(0)');
            }
          }
        );

        // Navbar responsive mejorado
        $('.navbar-toggler').click(function() {
          $('#navbarSupportedContent').toggleClass('show');
          const icon = $(this).find('.navbar-toggler-icon');
          
          if (!prefersReducedMotion) {
            if ($('#navbarSupportedContent').hasClass('show')) {
              icon.css('transform', 'rotate(90deg)');
            } else {
              icon.css('transform', 'rotate(0deg)');
            }
          }
        });

        // Cerrar navbar en móviles al hacer click
        $('.navbar-nav .nav-link').click(function() {
          $('.navbar-collapse').removeClass('show');
          if (!prefersReducedMotion) {
            $('.navbar-toggler-icon').css('transform', 'rotate(0deg)');
          }
        });

        // Actualizar estado activo del menú
        function setActiveMenuItem(element) {
          $('#sidebar ul.components li').removeClass('active');
          $(element).closest('li').addClass('active');
        }

        $('#sidebar ul.components li a').click(function(e) {
          setActiveMenuItem(this);
        });

        // Detectar navegación por teclado
        $(document).keydown(function(e) {
          if (e.keyCode === 27) {
            $('.navbar-collapse').removeClass('show');
            if (!prefersReducedMotion) {
              $('.navbar-toggler-icon').css('transform', 'rotate(0deg)');
            }
          }
        });

        // Sistema de notificaciones simple
        window.showNotification = function(message, type = 'info') {
          const typeColors = {
            'info': 'var(--primary-color)',
            'success': 'var(--accent-emerald)',
            'warning': 'var(--accent-orange)',
            'error': 'var(--accent-red)'
          };
          
          const notification = $(`
            <div class="notification" style="
              position: fixed;
              top: 20px;
              right: 20px;
              background: var(--bg-card);
              color: var(--text-primary);
              padding: 1rem 1.5rem;
              border-radius: var(--radius);
              box-shadow: var(--shadow-lg);
              border-left: 4px solid ${typeColors[type] || typeColors.info};
              z-index: 9999;
              opacity: 0;
              transform: translateX(100%);
              transition: var(--transition);
            ">
              ${message}
            </div>
          `);
          
          $('body').append(notification);
          
          setTimeout(() => {
            notification.css({
              opacity: 1,
              transform: 'translateX(0)'
            });
          }, 100);
          
          setTimeout(() => {
            notification.css({
              opacity: 0,
              transform: 'translateX(100%)'
            });
            setTimeout(() => notification.remove(), 300);
          }, 3000);
        };

        // Animación de contenido dinámico
        window.animateContent = function() {
          if (prefersReducedMotion) return;
          
          $('#content').find('*').not('.animated').each(function(index) {
            const element = $(this);
            element.addClass('animated');
            
            setTimeout(() => {
              element.css({
                'opacity': '0',
                'transform': 'translateY(15px)'
              }).animate({
                'opacity': 1
              }, 200).css('transform', 'translateY(0)');
            }, index * 30);
          });
        };

        // Mejorar DataTables cuando se inicialicen
        $(document).on('init.dt', function() {
          $('.dataTables_wrapper').css('animation', 'slideInFromBottom 0.5s ease-out');
        });

        // Efectos sutiles para mejorar UX
        $('.form-control').focus(function() {
          $(this).parent().addClass('focused');
        }).blur(function() {
          $(this).parent().removeClass('focused');
        });

        // Mejoras para tooltips
        $('[data-toggle="tooltip"]').hover(
          function() {
            if (!prefersReducedMotion) {
              $(this).css('transform', 'scale(1.02)');
            }
          },
          function() {
            if (!prefersReducedMotion) {
              $(this).css('transform', 'scale(1)');
            }
          }
        );

        // Efectos de ripple suaves para botones
        $('.btn').on('click', function(e) {
          if (prefersReducedMotion) return;
          
          const button = $(this);
          const circle = $('<span class="ripple"></span>');
          
          const diameter = Math.max(button.width(), button.height());
          const radius = diameter / 2;
          
          circle.css({
            width: diameter,
            height: diameter,
            left: e.pageX - button.offset().left - radius,
            top: e.pageY - button.offset().top - radius,
            position: 'absolute',
            background: 'rgba(255, 255, 255, 0.2)',
            borderRadius: '50%',
            transform: 'scale(0)',
            animation: 'ripple 0.4s linear',
            pointerEvents: 'none'
          });
          
          button.css('position', 'relative').css('overflow', 'hidden');
          button.append(circle);
          
          setTimeout(() => circle.remove(), 400);
        });

        // CSS para el efecto ripple
        const rippleStyles = `
          @keyframes ripple {
            to {
              transform: scale(3);
              opacity: 0;
            }
          }
          .focused {
            transform: scale(1.01);
            transition: var(--transition);
          }
        `;
        $('<style>').text(rippleStyles).appendTo('head');
      });
    </script>

</body>
</html>