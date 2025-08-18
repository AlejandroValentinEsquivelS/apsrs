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

    /* Animaciones de carga moderna - NUEVA */
    .table-dark thead th:nth-child(1) { animation-delay: 0.1s; }
    .table-dark thead th:nth-child(2) { animation-delay: 0.2s; }
    .table-dark thead th:nth-child(3) { animation-delay: 0.3s; }
    .table-dark thead th:nth-child(4) { animation-delay: 0.4s; }
    .table-dark thead th:nth-child(5) { animation-delay: 0.5s; }

    .table-dark tbody tr {
      animation: fadeInUp 0.6s ease-out;
      animation-fill-mode: both;
    }

    .table-dark tbody tr:nth-child(1) { animation-delay: 0.1s; }
    .table-dark tbody tr:nth-child(2) { animation-delay: 0.2s; }
    .table-dark tbody tr:nth-child(3) { animation-delay: 0.3s; }
    .table-dark tbody tr:nth-child(4) { animation-delay: 0.4s; }
    .table-dark tbody tr:nth-child(5) { animation-delay: 0.5s; }

    .table-dark tbody tr:hover {
      background: var(--bg-hover) !important;
      transform: scale(1.02) translateX(5px);
      box-shadow: 0 5px 15px rgba(99, 102, 241, 0.2);
      animation: row-highlight 0.3s ease-out;
    }

    @keyframes row-highlight {
      0% {
        background: var(--bg-card);
      }
      50% {
        background: var(--bg-hover);
      }
      100% {
        background: var(--bg-hover);
      }
    }

    /* Cards elegantes con animaciones */
    .card {
      background: var(--bg-card) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-xl) !important;
      box-shadow: var(--shadow-lg) !important;
      overflow: hidden !important;
      transition: var(--transition) !important;
      animation: cardSlideIn 0.8s ease-out;
      animation-fill-mode: both;
    }

    @keyframes cardSlideIn {
      from {
        transform: translateY(50px) scale(0.9);
        opacity: 0;
      }
      to {
        transform: translateY(0) scale(1);
        opacity: 1;
      }
    }

    .card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: var(--shadow-xl);
      animation: card-glow 0.6s ease-out;
    }

    @keyframes card-glow {
      0% {
        box-shadow: var(--shadow-lg);
      }
      50% {
        box-shadow: 0 15px 40px rgba(99, 102, 241, 0.3);
      }
      100% {
        box-shadow: var(--shadow-xl);
      }
    }

    .card-header {
      background: var(--bg-elevated) !important;
      border-bottom: 1px solid var(--border-color) !important;
      font-weight: 700 !important;
      padding: 1.5rem !important;
      position: relative;
    }

    .card-header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-cyan));
      transition: width 0.3s ease;
    }

    .card:hover .card-header::after {
      width: 100%;
    }

    /* Animación de carga moderna - REEMPLAZA EL GIF */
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
      animation: loading-container 1s ease-out;
    }

    @keyframes loading-container {
      from {
        transform: scale(0.9);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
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

    /* Scrollbar personalizado con animaciones */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-primary);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border-color);
      border-radius: 4px;
      transition: var(--transition);
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--border-light);
      animation: scrollbar-glow 0.3s ease-out;
    }

    @keyframes scrollbar-glow {
      0% {
        background: var(--border-color);
      }
      100% {
        background: var(--primary-color);
      }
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

    /* Container de botones con animaciones */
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
      animation: slideInUp 0.6s ease-out;
      animation-fill-mode: both;
    }

    #buttonContainer .button:nth-child(1) { animation-delay: 0.1s; }
    #buttonContainer .button:nth-child(2) { animation-delay: 0.2s; }
    #buttonContainer .button:nth-child(3) { animation-delay: 0.3s; }

    @keyframes slideInUp {
      from {
        transform: translateY(30px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    #buttonContainer .button:hover {
      background: var(--bg-hover) !important;
      transform: translateY(-3px) scale(1.05) !important;
      animation: button-bounce 0.4s ease-out;
    }

    @keyframes button-bounce {
      0%, 100% {
        transform: translateY(-3px) scale(1.05);
      }
      50% {
        transform: translateY(-5px) scale(1.1);
      }
    }

    /* Animaciones adicionales para elementos interactivos */
    .interactive-element {
      animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }

    /* Efecto de ondas en hover */
    .wave-effect {
      position: relative;
      overflow: hidden;
    }

    .wave-effect::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      transition: left 0.8s;
    }

    .wave-effect:hover::before {
      left: 100%;
    }

    /* Responsive con animaciones */
    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.2rem !important;
        animation: mobileSlideIn 0.8s ease-out;
      }

      @keyframes mobileSlideIn {
        from {
          transform: translateX(-50px);
          opacity: 0;
        }
        to {
          transform: translateX(0);
          opacity: 1;
        }
      }
      
      #sidebar {
        min-width: 80px !important;
        max-width: 80px !important;
        animation: mobileSidebarSlide 0.8s ease-out;
      }

      @keyframes mobileSidebarSlide {
        from {
          transform: translateX(-100%);
        }
        to {
          transform: translateX(0);
        }
      }

      #sidebar ul.components li a span {
        display: none !important;
      }
      
      #content {
        padding: 1rem !important;
        animation: mobileContentFade 1s ease-out;
      }

      @keyframes mobileContentFade {
        from {
          opacity: 0;
          transform: scale(0.95);
        }
        to {
          opacity: 1;
          transform: scale(1);
        }
      }

      .user-logo h1 {
        display: none !important;
      }

      .img.bg-wrap {
        padding: 1.5rem 0.5rem !important;
      }
    }

    /* DataTables tema oscuro con animaciones */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: var(--text-primary) !important;
      animation: fadeInUp 0.8s ease-out;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      background: var(--bg-elevated) !important;
      border: 1px solid var(--border-color) !important;
      color: var(--text-primary) !important;
      border-radius: var(--radius) !important;
      transition: var(--transition);
    }

    .dataTables_wrapper .dataTables_filter input:focus {
      transform: scale(1.05);
      border-color: var(--primary-color) !important;
      animation: input-glow 0.3s ease-out;
    }

    @keyframes input-glow {
      0% {
        box-shadow: none;
      }
      100% {
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
      }
    }

    .page-link {
      background: var(--bg-elevated) !important;
      border-color: var(--border-color) !important;
      color: var(--text-primary) !important;
      transition: var(--transition);
    }

    .page-link:hover {
      background: var(--bg-hover) !important;
      border-color: var(--border-color) !important;
      color: var(--text-primary) !important;
      transform: scale(1.1);
      animation: page-bounce 0.3s ease-out;
    }

    @keyframes page-bounce {
      0%, 100% {
        transform: scale(1.1);
      }
      50% {
        transform: scale(1.2);
      }
    }

    .page-item.active .page-link {
      background: var(--primary-color) !important;
      border-color: var(--primary-color) !important;
      animation: active-page-pulse 2s ease-in-out infinite;
    }

    @keyframes active-page-pulse {
      0%, 100% {
        box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4);
      }
      50% {
        box-shadow: 0 0 0 5px rgba(99, 102, 241, 0);
      }
    }

    /* Mejoras de accesibilidad con animaciones */
    .nav-link:focus,
    .components a:focus,
    .btn:focus {
      outline: 2px solid var(--primary-color) !important;
      outline-offset: 2px !important;
      animation: focus-ring 0.3s ease-out;
    }

    @keyframes focus-ring {
      0% {
        outline-width: 0;
        outline-offset: 0;
      }
      100% {
        outline-width: 2px;
        outline-offset: 2px;
      }
    }

    /* Animaciones de entrada principales */
    .wrapper {
      animation: pageEntry 1.2s ease-out;
    }

    @keyframes pageEntry {
      from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    /* Estados especiales con animaciones */
    .navbar-nav .nav-link.active {
      color: var(--primary-light) !important;
      background: rgba(99, 102, 241, 0.15) !important;
      animation: active-nav-glow 2s ease-in-out infinite;
    }

    @keyframes active-nav-glow {
      0%, 100% {
        background: rgba(99, 102, 241, 0.15);
      }
      50% {
        background: rgba(99, 102, 241, 0.25);
      }
    }

    /* Animaciones para modales y overlays */
    .modal-backdrop {
      animation: backdrop-fade 0.3s ease-out;
    }

    @keyframes backdrop-fade {
      from { opacity: 0; }
      to { opacity: 0.5; }
    }

    .modal.fade .modal-dialog {
      animation: modal-slide 0.4s ease-out;
    }

    @keyframes modal-slide {
      from {
        transform: translateY(-50px) scale(0.9);
        opacity: 0;
      }
      to {
        transform: translateY(0) scale(1);
        opacity: 1;
      }
    }

    /* Efectos de partículas en el fondo (opcional) */
    .background-particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
    }

    .particle {
      position: absolute;
      background: var(--primary-color);
      border-radius: 50%;
      opacity: 0.1;
      animation: float-particle 20s linear infinite;
    }

    @keyframes float-particle {
      0% {
        transform: translateY(100vh) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 0.1;
      }
      90% {
        opacity: 0.1;
      }
      100% {
        transform: translateY(-100px) rotate(360deg);
        opacity: 0;
      }
    }

    /* Animaciones de micro-interacciones */
    .micro-bounce {
      animation: micro-bounce 0.2s ease-out;
    }

    @keyframes micro-bounce {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.05);
      }
    }

    /* Efecto de typing para texto */
    .typing-effect {
      overflow: hidden;
      white-space: nowrap;
      animation: typing 3s steps(40, end), blink-caret 0.75s step-end infinite;
    }

    @keyframes typing {
      from { width: 0; }
      to { width: 100%; }
    }

    @keyframes blink-caret {
      from, to { border-color: transparent; }
      50% { border-color: var(--primary-color); }
    }

    /* Efectos de hover mejorados para iconos */
    .animated-icon {
      transition: var(--transition);
    }

    .animated-icon:hover {
      animation: icon-dance 0.6s ease-in-out;
    }

    @keyframes icon-dance {
      0%, 100% { transform: rotate(0deg) scale(1); }
      25% { transform: rotate(-10deg) scale(1.1); }
      50% { transform: rotate(10deg) scale(1.2); }
      75% { transform: rotate(-5deg) scale(1.1); }
    }

    /* Animación de éxito para acciones completadas */
    .success-animation {
      animation: success-pop 0.6s ease-out;
    }

    @keyframes success-pop {
      0% {
        transform: scale(0.8);
        opacity: 0;
      }
      50% {
        transform: scale(1.1);
        opacity: 1;
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    /* Animación de error */
    .error-animation {
      animation: error-shake 0.5s ease-in-out;
    }

    @keyframes error-shake {
      0%, 100% { transform: translateX(0); }
      20% { transform: translateX(-10px); }
      40% { transform: translateX(10px); }
      60% { transform: translateX(-10px); }
      80% { transform: translateX(10px); }
    }

    /* Efecto de ondulación para clicks */
    .ripple {
      position: relative;
      overflow: hidden;
    }

    .ripple::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      animation: ripple-animation 0.6s ease-out;
    }

    @keyframes ripple-animation {
      to {
        width: 300px;
        height: 300px;
        opacity: 0;
      }
    }
  </style>

</head>

<nav class="navbar navbar-expand-lg navbar-light">
  <a class="navbar-brand" href="#">
    <i class="fas fa-project-diagram animated-icon"></i>
    Administración de proyectos SR
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link wave-effect" href="{{ url('/reporteClientes') }}" onclick="cargar();">
          <i class="fas fa-chart-bar animated-icon"></i>Reporte Clientes
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link wave-effect" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">
          <i class="fas fa-users animated-icon"></i>Reporte Empleados
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link wave-effect" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">
          <i class="fas fa-tasks animated-icon"></i>Proyecto y Tareas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link wave-effect" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">
          <i class="fas fa-star animated-icon"></i>Proyectos Principales
        </a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img class="interactive-element" style="width:50px; height:50px;" src="{{asset('/images/sr-negras.png')}}" />
    </div>
  </div>
</nav>

<div class="wrapper d-flex align-items-stretch">

  <nav id="sidebar">
    <div class="custom-menu">
      <button type="button" id="sidebarCollapse" class="btn btn-primary ripple">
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
            <img class="img interactive-element" style="width: 85px; height: 85px; border-radius: 50%; object-fit: cover;" src="{{$url}}" id="image">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fa fa-camera-retro inputWrapper animated-icon" id="icono" aria-hidden="true"></i>
          </div>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1>{{$usuario->usuario}}</h1>
      </div>
    </div>
    <ul class="list-unstyled components mb-5">
      <li class="active">
        <a href="{{ url('/homeAdmin') }}" onclick="cargar();" class="wave-effect">
          <span class="fas fa-home animated-icon"></span>
          Home
        </a>
      </li>
      <li>
        <a href="{{ url('/') }}" onclick="cargar();" class="wave-effect">
          <span class="fas fa-briefcase animated-icon"></span>
          Clientes
        </a>
      </li>
      <li>
        <a href="{{ url('/empleados') }}" onclick="cargar();" class="wave-effect">
          <span class="fas fa-user-circle animated-icon"></span>
          Empleados
        </a>
      </li>
      <li>
        <a href="{{ url('/proyectos') }}" onclick="cargar();" class="wave-effect">
          <span class="fas fa-cogs animated-icon"></span>
          Proyectos
        </a>
      </li>
      <li>
        <a href="{{ route('loginOut') }}" onclick="cargar();" class="wave-effect">
          <span class="fas fa-sign-out-alt animated-icon"></span>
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
      // Funcionalidad del sidebar collapse con animaciones mejoradas
      $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
        
        // Añadir efecto ripple
        $(this).addClass('ripple');
        setTimeout(() => {
          $(this).removeClass('ripple');
        }, 600);
      });

      // Función de cambio de imagen con animaciones
      document.getElementById('icono').addEventListener('click', function() {
        // Animación de click
        this.style.animation = 'micro-bounce 0.2s ease-out';
        setTimeout(() => {
          this.style.animation = '';
        }, 200);
        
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
        
        // Añadir animación de éxito a la imagen
        $('#image').addClass('success-animation');
        setTimeout(() => {
          $('#image').removeClass('success-animation');
        }, 600);
        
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

      // NUEVA función de carga con animación CSS en lugar de GIF
      function cargar() {
        $('#content').html(`
          <div class="loading">
            <div class="modern-loader">
              <div class="loader-spinner"></div>
              <div class="loader-dots">
                <div class="loader-dot"></div>
                <div class="loader-dot"></div>
                <div class="loader-dot"></div>
              </div>
              <div class="loader-text">Un momento, por favor...</div>
            </div>
          </div>
        `);
      }

      // Mejorar la experiencia del navbar responsive con animaciones
      $('.navbar-toggler').click(function() {
        const collapse = $('#navbarSupportedContent');
        collapse.toggleClass('show');
        
        if (collapse.hasClass('show')) {
          collapse.css('animation', 'slideDown 0.3s ease-out');
        }
      });

      // Cerrar navbar en móviles al hacer click en un enlace con animación
      $('.navbar-nav .nav-link').click(function() {
        const collapse = $('.navbar-collapse');
        collapse.css('animation', 'slideUp 0.3s ease-out');
        setTimeout(() => {
          collapse.removeClass('show');
        }, 300);
      });

      @keyframes slideUp {
        from {
          transform: translateY(0);
          opacity: 1;
        }
        to {
          transform: translateY(-20px);
          opacity: 0;
        }
      }

      // Actualizar estado activo del menú con animaciones
      function setActiveMenuItem(element) {
        $('#sidebar ul.components li').removeClass('active');
        $(element).closest('li').addClass('active');
        
        // Animación de activación
        $(element).addClass('success-animation');
        setTimeout(() => {
          $(element).removeClass('success-animation');
        }, 600);
      }

      // Agregar funcionalidad a los enlaces del sidebar con efectos
      $('#sidebar ul.components li a').click(function(e) {
        setActiveMenuItem(this);
        
        // Efecto de ondulación
        $(this).addClass('wave-effect');
      });

      // Mejorar la animación del sidebar collapse
      $('#sidebarCollapse').hover(
        function() {
          $(this).css('transform', 'scale(1.15) rotate(90deg)');
          $(this).find('i').css('animation', 'wiggle 0.5s ease-in-out');
        },
        function() {
          $(this).css('transform', 'scale(1)');
        }
      );

      // Efecto hover mejorado para elementos interactivos
      $(document).ready(function() {
        // Efectos suaves en elementos interactivos
        $('.card').hover(
          function() {
            $(this).css('transform', 'translateY(-8px) scale(1.02)');
            $(this).addClass('card-glow');
          },
          function() {
            $(this).css('transform', 'translateY(0) scale(1)');
            $(this).removeClass('card-glow');
          }
        );

        $('.btn').hover(
          function() {
            $(this).addClass('micro-bounce');
          },
          function() {
            setTimeout(() => {
              $(this).removeClass('micro-bounce');
            }, 200);
          }
        );

        $('.form-control').hover(
          function() {
            $(this).css('transform', 'translateY(-1px)');
          },
          function() {
            $(this).css('transform', 'translateY(0)');
          }
        );

        // Animación de entrada para el contenido mejorada
        $('#content').css('opacity', '0').css('transform', 'translateY(30px)').animate({
          'opacity': '1'
        }, 800, function() {
          $(this).css('transform', 'translateY(0)');
        });

        // Mejorar la experiencia de focus en formularios con animaciones
        $('.form-control').focus(function() {
          $(this).closest('.form-group').addClass('focused');
          $(this).addClass('micro-bounce');
          setTimeout(() => {
            $(this).removeClass('micro-bounce');
          }, 200);
        }).blur(function() {
          $(this).closest('.form-group').removeClass('focused');
        });

        // Agregar efectos de partículas de fondo (opcional)
        createBackgroundParticles();

        // Animaciones secuenciales para elementos de la página
        animatePageElements();

        // Efectos de sonido visuales para interacciones (sin sonido real)
        addVisualSoundEffects();
      });

      // Función para crear partículas de fondo
      function createBackgroundParticles() {
        const particleContainer = $('<div class="background-particles"></div>');
        $('body').append(particleContainer);

        for (let i = 0; i < 20; i++) {
          const particle = $('<div class="particle"></div>');
          const size = Math.random() * 4 + 2;
          const left = Math.random() * 100;
          const delay = Math.random() * 20;

          particle.css({
            'width': size + 'px',
            'height': size + 'px',
            'left': left + '%',
            'animation-delay': delay + 's'
          });

          particleContainer.append(particle);
        }
      }

      // Función para animar elementos de la página secuencialmente
      function animatePageElements() {
        // Animar cards con retraso
        $('.card').each(function(index) {
          $(this).css({
            'animation-delay': (index * 0.1) + 's',
            'animation-fill-mode': 'both'
          });
        });

        // Animar elementos de tabla
        $('.table tbody tr').each(function(index) {
          $(this).css({
            'animation-delay': (index * 0.05) + 's',
            'animation-fill-mode': 'both'
          });
        });

        // Animar botones
        $('.btn').each(function(index) {
          $(this).css({
            'animation-delay': (index * 0.1) + 's',
            'animation-fill-mode': 'both'
          }).addClass('slideInUp');
        });
      }

      // Función para agregar efectos visuales de "sonido"
      function addVisualSoundEffects() {
        // Efecto para clicks en botones
        $('.btn').on('click', function() {
          const ripple = $('<span class="ripple-effect"></span>');
          $(this).append(ripple);
          
          setTimeout(() => {
            ripple.remove();
          }, 600);
        });

        // Efecto para enlaces del menú
        $('#sidebar ul.components li a').on('click', function() {
          $(this).addClass('success-animation');
          setTimeout(() => {
            $(this).removeClass('success-animation');
          }, 600);
        });
      }

      // Función para mostrar notificaciones animadas
      function showNotification(message, type = 'info') {
        const notificationTypes = {
          'info': { color: 'var(--accent-cyan)', icon: 'fas fa-info-circle' },
          'success': { color: 'var(--accent-emerald)', icon: 'fas fa-check-circle' },
          'warning': { color: 'var(--accent-amber)', icon: 'fas fa-exclamation-triangle' },
          'error': { color: 'var(--accent-rose)', icon: 'fas fa-times-circle' }
        };

        const config = notificationTypes[type];
        const notification = $(`
          <div class="animated-notification" style="
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--bg-card);
            color: var(--text-primary);
            padding: 1rem 1.5rem;
            border-radius: var(--radius);
            border-left: 4px solid ${config.color};
            box-shadow: var(--shadow-lg);
            z-index: 9999;
            min-width: 300px;
            animation: slideInRight 0.5s ease-out;
          ">
            <i class="${config.icon}" style="color: ${config.color}; margin-right: 0.5rem;"></i>
            ${message}
          </div>
        `);

        $('body').append(notification);

        // Remover después de 4 segundos con animación
        setTimeout(() => {
          notification.css('animation', 'slideOutRight 0.5s ease-out');
          setTimeout(() => {
            notification.remove();
          }, 500);
        }, 4000);
      }

      // Animaciones CSS adicionales para las notificaciones
      const notificationStyles = `
        @keyframes slideInRight {
          from {
            transform: translateX(100%);
            opacity: 0;
          }
          to {
            transform: translateX(0);
            opacity: 1;
          }
        }

        @keyframes slideOutRight {
          from {
            transform: translateX(0);
            opacity: 1;
          }
          to {
            transform: translateX(100%);
            opacity: 0;
          }
        }

        .ripple-effect {
          position: absolute;
          border-radius: 50%;
          background: rgba(255, 255, 255, 0.3);
          transform: scale(0);
          animation: ripple-expand 0.6s linear;
          pointer-events: none;
        }

        @keyframes ripple-expand {
          to {
            transform: scale(4);
            opacity: 0;
          }
        }
      `;

      // Agregar los estilos adicionales al head
      $('<style>').text(notificationStyles).appendTo('head');

      // Mejorar la accesibilidad con navegación por teclado y animaciones
      $(document).keydown(function(e) {
        // Esc para cerrar modales o menús con animación
        if (e.keyCode === 27) {
          $('.navbar-collapse').css('animation', 'slideUp 0.3s ease-out');
          setTimeout(() => {
            $('.navbar-collapse').removeClass('show');
          }, 300);
        }

        // Navegación por teclado mejorada
        if (e.ctrlKey || e.metaKey) {
          switch(e.keyCode) {
            case 72: // Ctrl+H - Home
              e.preventDefault();
              $('#sidebar ul.components li:first-child a').click();
              break;
            case 67: // Ctrl+C - Clientes  
              e.preventDefault();
              $('#sidebar ul.components li:nth-child(2) a').click();
              break;
            case 69: // Ctrl+E - Empleados
              e.preventDefault();
              $('#sidebar ul.components li:nth-child(3) a').click();
              break;
            case 80: // Ctrl+P - Proyectos
              e.preventDefault();
              $('#sidebar ul.components li:nth-child(4) a').click();
              break;
          }
        }
      });

      // Función para animar elementos cuando entran en el viewport
      function animateOnScroll() {
        const observer = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const element = $(entry.target);
              
              if (element.hasClass('card')) {
                element.addClass('slideInUp');
              } else if (element.hasClass('table')) {
                element.addClass('slideUp');
              } else if (element.hasClass('btn')) {
                element.addClass('bounceIn');
              }
            }
          });
        }, { threshold: 0.1 });

        // Observar elementos
        $('.card, .table, .btn').each(function() {
          observer.observe(this);
        });
      }

      // Inicializar animaciones cuando se carga el contenido
      $(window).on('load', function() {
        animateOnScroll();
        
        // Animación de bienvenida
        setTimeout(() => {
          showNotification('¡Bienvenido! Sistema cargado correctamente.', 'success');
        }, 1000);
      });

      // Función para manejar errores con animaciones
      function handleError(element, message) {
        $(element).addClass('error-animation');
        $(element).css('border-color', 'var(--accent-rose)');
        
        setTimeout(() => {
          $(element).removeClass('error-animation');
          $(element).css('border-color', '');
        }, 500);

        if (message) {
          showNotification(message, 'error');
        }
      }

      // Función para manejar éxito con animaciones
      function handleSuccess(element, message) {
        $(element).addClass('success-animation');
        $(element).css('border-color', 'var(--accent-emerald)');
        
        setTimeout(() => {
          $(element).removeClass('success-animation');
          $(element).css('border-color', '');
        }, 600);

        if (message) {
          showNotification(message, 'success');
        }
      }

      // Mejorar los efectos de hover en tiempo real
      $(document).on('mouseenter', '.interactive-element, .animated-icon', function() {
        $(this).css('animation', 'float 2s ease-in-out infinite');
      }).on('mouseleave', '.interactive-element, .animated-icon', function() {
        $(this).css('animation', '');
      });

      // Efectos especiales para el logo principal
      $('.navbar-brand i').hover(
        function() {
          $(this).css({
            'animation': 'rotate-glow 1s ease-in-out infinite',
            'transform': 'scale(1.2)'
          });
        },
        function() {
          $(this).css({
            'animation': 'rotate-glow 3s ease-in-out infinite',
            'transform': 'scale(1)'
          });
        }
      );

      // Animaciones para formularios
      $('form').on('submit', function() {
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
        submitBtn.prop('disabled', true);
        
        // Simulación de procesamiento
        setTimeout(() => {
          submitBtn.html('<i class="fas fa-check"></i> Completado');
          submitBtn.removeClass('btn-primary').addClass('btn-success');
          
          setTimeout(() => {
            submitBtn.html('Enviar');
            submitBtn.prop('disabled', false);
            submitBtn.removeClass('btn-success').addClass('btn-primary');
          }, 2000);
        }, 1000);
      });

      // Efectos de transición suave para cambios de contenido
      function smoothContentTransition(newContent) {
        $('#content').css('animation', 'fadeOut 0.3s ease-out');
        
        setTimeout(() => {
          $('#content').html(newContent);
          $('#content').css('animation', 'fadeIn 0.5s ease-out');
          
          // Re-aplicar animaciones a los nuevos elementos
          setTimeout(() => {
            animatePageElements();
            animateOnScroll();
          }, 100);
        }, 300);
      }

      // Estilos adicionales para transiciones de contenido
      const transitionStyles = `
        @keyframes fadeOut {
          from { opacity: 1; transform: translateY(0); }
          to { opacity: 0; transform: translateY(-20px); }
        }

        @keyframes fadeIn {
          from { opacity: 0; transform: translateY(20px); }
          to { opacity: 1; transform: translateY(0); }
        }
      `;

      $('<style>').text(transitionStyles).appendTo('head');

      // Función para crear efectos de loading personalizados
      function createCustomLoader(container, text = 'Cargando...') {
        return `
          <div class="loading">
            <div class="modern-loader">
              <div class="loader-spinner"></div>
              <div class="loader-dots">
                <div class="loader-dot"></div>
                <div class="loader-dot"></div>
                <div class="loader-dot"></div>
              </div>
              <div class="loader-text">${text}</div>
            </div>
          </div>
        `;
      }

      // Mejorar la función cargar original con más opciones
      function cargarConTexto(texto = 'Un momento, por favor...') {
        $('#content').html(createCustomLoader('#content', texto));
      }

      // Función para animar contadores
      function animateCounter(element, target, duration = 2000) {
        const start = 0;
        const increment = target / (duration / 16);
        let current = start;

        const timer = setInterval(() => {
          current += increment;
          $(element).text(Math.floor(current));
          
          if (current >= target) {
            $(element).text(target);
            clearInterval(timer);
            $(element).addClass('success-animation');
            setTimeout(() => {
              $(element).removeClass('success-animation');
            }, 600);
          }
        }, 16);
      }

      // Efectos especiales para el tema oscuro
      function toggleThemeAnimation() {
        $('body').css('animation', 'theme-transition 0.5s ease-out');
        setTimeout(() => {
          $('body').css('animation', '');
        }, 500);
      }

      // Inicialización final de todas las animaciones
      $(document).ready(function() {
        // Añadir clases de animación a elementos existentes
        $('.navbar').addClass('slideDown');
        $('#sidebar').addClass('slideInLeft');
        $('.form-inline img').addClass('logoFloat');
        
        // Configurar observadores de mutación para nuevos elementos
        const observer = new MutationObserver((mutations) => {
          mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
              if (node.nodeType === 1) { // Element node
                const $node = $(node);
                
                // Aplicar animaciones a nuevos elementos
                if ($node.hasClass('card')) {
                  $node.addClass('cardSlideIn');
                } else if ($node.hasClass('btn')) {
                  $node.addClass('bounceIn');
                } else if ($node.hasClass('table')) {
                  $node.addClass('slideUp');
                }
              }
            });
          });
        });

        observer.observe(document.getElementById('content'), {
          childList: true,
          subtree: true
        });
      });
    </script>

</body>
</html>modern-loader {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 2rem;
    }

    .loader-spinner {
      width: 60px;
      height: 60px;
      position: relative;
      animation: spin 2s linear infinite;
    }

    .loader-spinner::before,
    .loader-spinner::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      border: 3px solid transparent;
    }

    .loader-spinner::before {
      width: 60px;
      height: 60px;
      border-top: 3px solid var(--primary-color);
      border-right: 3px solid var(--primary-color);
      animation: spin 1.5s linear infinite;
    }

    .loader-spinner::after {
      width: 40px;
      height: 40px;
      top: 10px;
      left: 10px;
      border-bottom: 3px solid var(--accent-cyan);
      border-left: 3px solid var(--accent-cyan);
      animation: spin 2s linear infinite reverse;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .loader-dots {
      display: flex;
      gap: 0.5rem;
    }

    .loader-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: var(--primary-color);
      animation: pulse-dot 1.4s ease-in-out infinite both;
    }

    .loader-dot:nth-child(1) { animation-delay: -0.32s; }
    .loader-dot:nth-child(2) { animation-delay: -0.16s; }
    .loader-dot:nth-child(3) { animation-delay: 0s; }

    @keyframes pulse-dot {
      0%, 80%, 100% {
        transform: scale(0.8);
        opacity: 0.5;
      }
      40% {
        transform: scale(1.2);
        opacity: 1;
      }
    }

    .loader-text {
      font-weight: 500;
      color: var(--text-secondary);
      font-size: 1rem;
      animation: fade-pulse 2s ease-in-out infinite;
    }

    @keyframes fade-pulse {
      0%, 100% { opacity: 0.7; }
      50% { opacity: 1; }
    }

    /* Navbar elegante y moderno con animaciones mejoradas */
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
      animation: slideDown 0.8s ease-out;
    }

    @keyframes slideDown {
      from {
        transform: translateY(-100%);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .navbar-brand {
      font-weight: 700 !important;
      font-size: 1.4rem !important;
      color: var(--text-primary) !important;
      display: flex;
      align-items: center;
      letter-spacing: -0.025em;
      animation: fadeInLeft 1s ease-out;
    }

    @keyframes fadeInLeft {
      from {
        transform: translateX(-30px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    .navbar-brand i {
      color: var(--primary-color);
      margin-right: 0.75rem;
      font-size: 1.5rem;
      animation: rotate-glow 3s ease-in-out infinite;
    }

    @keyframes rotate-glow {
      0%, 100% { 
        transform: rotate(0deg);
        text-shadow: 0 0 10px rgba(99, 102, 241, 0.3);
      }
      50% { 
        transform: rotate(5deg);
        text-shadow: 0 0 20px rgba(99, 102, 241, 0.6);
      }
    }

    .navbar-nav .nav-link {
      font-weight: 500 !important;
      color: var(--text-secondary) !important;
      padding: 0.75rem 1.25rem !important;
      border-radius: var(--radius) !important;
      margin: 0 0.25rem !important;
      transition: var(--transition) !important;
      position: relative;
      animation: fadeInUp 1s ease-out;
      animation-fill-mode: both;
    }

    .navbar-nav .nav-item:nth-child(1) .nav-link { animation-delay: 0.1s; }
    .navbar-nav .nav-item:nth-child(2) .nav-link { animation-delay: 0.2s; }
    .navbar-nav .nav-item:nth-child(3) .nav-link { animation-delay: 0.3s; }
    .navbar-nav .nav-item:nth-child(4) .nav-link { animation-delay: 0.4s; }

    @keyframes fadeInUp {
      from {
        transform: translateY(20px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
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
      transform: translateY(-2px) scale(1.05);
    }

    .navbar-nav .nav-link:hover::before {
      opacity: 0.1;
    }

    .navbar-nav .nav-link i {
      margin-right: 0.5rem;
      opacity: 0.8;
      font-size: 0.9rem;
      transition: var(--transition);
    }

    .navbar-nav .nav-link:hover i {
      transform: scale(1.2);
      opacity: 1;
    }

    .navbar-toggler {
      border: 1px solid var(--border-color) !important;
      background: var(--bg-elevated);
      border-radius: var(--radius);
      animation: fadeInRight 1s ease-out;
    }

    @keyframes fadeInRight {
      from {
        transform: translateX(30px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28248, 250, 252, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    /* Logo container moderno con animaciones */
    .form-inline img {
      border-radius: var(--radius) !important;
      box-shadow: var(--shadow-sm) !important;
      border: 2px solid var(--border-color) !important;
      transition: var(--transition) !important;
      animation: logoFloat 3s ease-in-out infinite, fadeInRight 1.2s ease-out;
    }

    @keyframes logoFloat {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-5px); }
    }

    .form-inline img:hover {
      transform: scale(1.1) rotate(5deg);
      border-color: var(--primary-color) !important;
      box-shadow: var(--shadow-md) !important;
    }

    /* Sidebar moderno y elegante con animaciones */
    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: var(--bg-secondary);
      color: var(--text-primary);
      transition: var(--transition);
      box-shadow: var(--shadow-xl);
      position: relative;
      border-right: 1px solid var(--border-color);
      animation: slideInLeft 0.8s ease-out;
    }

    @keyframes slideInLeft {
      from {
        transform: translateX(-100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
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
      animation: bounceIn 1.2s ease-out;
      animation-delay: 0.5s;
      animation-fill-mode: both;
    }

    @keyframes bounceIn {
      0% {
        transform: scale(0.3);
        opacity: 0;
      }
      50% {
        transform: scale(1.05);
      }
      70% {
        transform: scale(0.9);
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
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
      transform: scale(1.15) rotate(180deg) !important;
      box-shadow: var(--shadow-lg) !important;
    }

    .custom-menu button:focus {
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3) !important;
    }

    .custom-menu button i {
      transition: var(--transition);
    }

    .custom-menu button:hover i {
      animation: wiggle 0.5s ease-in-out;
    }

    @keyframes wiggle {
      0%, 7% { transform: rotateZ(0); }
      15% { transform: rotateZ(-15deg); }
      20% { transform: rotateZ(10deg); }
      25% { transform: rotateZ(-10deg); }
      30% { transform: rotateZ(6deg); }
      35% { transform: rotateZ(-4deg); }
      40%, 100% { transform: rotateZ(0); }
    }

    /* Perfil de usuario elegante con animaciones */
    .img.bg-wrap {
      background: linear-gradient(135deg, var(--bg-tertiary) 0%, var(--bg-elevated) 100%) !important;
      border-bottom: 1px solid var(--border-color) !important;
      padding: 2rem !important;
      position: relative;
      animation: slideInDown 1s ease-out;
    }

    @keyframes slideInDown {
      from {
        transform: translateY(-50px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .img.bg-wrap::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-cyan));
      animation: shimmer 2s ease-in-out infinite;
    }

    @keyframes shimmer {
      0% {
        background: linear-gradient(90deg, var(--primary-color), var(--accent-cyan));
      }
      50% {
        background: linear-gradient(90deg, var(--accent-cyan), var(--primary-color));
      }
      100% {
        background: linear-gradient(90deg, var(--primary-color), var(--accent-cyan));
      }
    }

    .user-logo {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      animation: zoomIn 1s ease-out;
      animation-delay: 0.3s;
      animation-fill-mode: both;
    }

    @keyframes zoomIn {
      from {
        transform: scale(0);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    .user-logo img {
      border: 3px solid var(--primary-color) !important;
      box-shadow: var(--shadow-lg) !important;
      transition: var(--transition) !important;
      position: relative;
    }

    .user-logo img:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
      animation: pulse-border 1s ease-in-out;
    }

    @keyframes pulse-border {
      0%, 100% { border-color: var(--primary-color); }
      50% { border-color: var(--accent-cyan); }
    }

    .user-logo h1 {
      color: var(--text-primary) !important;
      font-weight: 600 !important;
      margin-top: 1rem !important;
      font-size: 1.3rem !important;
      letter-spacing: -0.025em !important;
      animation: typewriter 2s ease-out;
      animation-delay: 1s;
      animation-fill-mode: both;
    }

    @keyframes typewriter {
      from {
        width: 0;
        opacity: 0;
      }
      to {
        width: auto;
        opacity: 1;
      }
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
      transform: scale(1.2) rotate(15deg) !important;
      box-shadow: var(--shadow-lg) !important;
      animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0) scale(1.2); }
      25% { transform: translateX(-5px) scale(1.2); }
      75% { transform: translateX(5px) scale(1.2); }
    }

    /* Menú de navegación moderno con animaciones */
    #sidebar ul.components {
      padding: 1rem 0;
    }

    #sidebar ul.components li {
      margin: 0.25rem 1rem;
      animation: fadeInLeft 0.8s ease-out;
      animation-fill-mode: both;
    }

    #sidebar ul.components li:nth-child(1) { animation-delay: 0.1s; }
    #sidebar ul.components li:nth-child(2) { animation-delay: 0.2s; }
    #sidebar ul.components li:nth-child(3) { animation-delay: 0.3s; }
    #sidebar ul.components li:nth-child(4) { animation-delay: 0.4s; }
    #sidebar ul.components li:nth-child(5) { animation-delay: 0.5s; }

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
      transform: translateX(12px) scale(1.02);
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
      animation: glow-pulse 2s ease-in-out infinite;
    }

    @keyframes glow-pulse {
      0%, 100% {
        box-shadow: var(--shadow-md);
      }
      50% {
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.6);
      }
    }

    #sidebar ul.components li a span {
      margin-right: 1rem !important;
      width: 20px !important;
      text-align: center !important;
      font-size: 1rem !important;
      transition: var(--transition);
    }

    #sidebar ul.components li a:hover span {
      transform: scale(1.3) rotate(5deg);
      color: var(--accent-cyan);
    }

    /* Contenido principal con animaciones */
    #content {
      width: 100%;
      padding: 2rem !important;
      background: var(--bg-primary);
      transition: var(--transition);
      min-height: calc(100vh - 80px);
      animation: fadeIn 1s ease-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Elementos de formulario modernos con animaciones */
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
      transform: scale(1.02);
      animation: focus-glow 0.3s ease-out;
    }

    @keyframes focus-glow {
      0% {
        box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4);
      }
      70% {
        box-shadow: 0 0 0 6px rgba(99, 102, 241, 0);
      }
      100% {
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
      }
    }

    .form-control::placeholder {
      color: var(--text-muted) !important;
    }

    /* Botones modernos con animaciones mejoradas */
    .btn {
      font-weight: 600 !important;
      padding: 0.75rem 1.5rem !important;
      border-radius: var(--radius) !important;
      border: none !important;
      transition: var(--transition) !important;
      position: relative;
      overflow: hidden;
    }

    .btn::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      transition: width 0.6s, height 0.6s, top 0.6s, left 0.6s;
      transform: translate(-50%, -50%);
    }

    .btn:active::after {
      width: 300px;
      height: 300px;
      top: 50%;
      left: 50%;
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
      transform: translateY(-3px) scale(1.05) !important;
      box-shadow: var(--shadow-md) !important;
      background: linear-gradient(135deg, var(--primary-light), var(--primary-color)) !important;
      animation: button-pulse 0.6s ease-out;
    }

    @keyframes button-pulse {
      0% {
        box-shadow: var(--shadow-sm);
      }
      50% {
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
      }
      100% {
        box-shadow: var(--shadow-md);
      }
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
      transform: translateY(-3px) scale(1.05) !important;
      box-shadow: var(--shadow-md) !important;
      background: linear-gradient(135deg, #10b981, var(--accent-emerald)) !important;
      animation: button-pulse-green 0.6s ease-out;
    }

    @keyframes button-pulse-green {
      0% {
        box-shadow: var(--shadow-sm);
      }
      50% {
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
      }
      100% {
        box-shadow: var(--shadow-md);
      }
    }

    /* Tablas modernas con animaciones */
    .table {
      color: var(--text-primary) !important;
    }

    .table-dark {
      background: var(--bg-card) !important;
      border-radius: var(--radius-lg) !important;
      overflow: hidden !important;
      box-shadow: var(--shadow-lg) !important;
      border: 1px solid var(--border-color) !important;
      animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
      from {
        transform: translateY(30px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .table-dark th,
    .table-dark td {
      border-color: var(--border-color) !important;
      padding: 1rem !important;
      transition: var(--transition);
    }

    .table-dark thead th {
      background: var(--bg-elevated) !important;
      border-bottom: 2px solid var(--border-color) !important;
      font-weight: 700 !important;
      text-transform: uppercase !important;
      font-size: 0.85rem !important;
      letter-spacing: 0.05em !important;
      color: var(--text-secondary) !important;
      animation: slideInDown 0.6s ease-out;
      animation-fill-mode: both;
    }

    .