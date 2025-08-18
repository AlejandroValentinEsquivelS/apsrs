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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" /> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="{{asset('/css/style.css')}}">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      --primary-dark: #0f172a;
      --secondary-dark: #1e293b;
      --accent-dark: #334155;
      --text-light: #e2e8f0;
      --text-muted: #94a3b8;
      --border-color: #475569;
      --hover-color: #64748b;
      --primary-accent: #3b82f6;
      --success-accent: #10b981;
      --gradient-bg: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    }

    * {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
      background: var(--primary-dark);
      color: var(--text-light);
      font-family: 'Inter', sans-serif;
      font-weight: 400;
    }

    /* Navbar Styling */
    .navbar {
      background: var(--gradient-bg) !important;
      border-bottom: 1px solid var(--border-color);
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
    }

    .navbar-brand {
      color: var(--text-light) !important;
      font-weight: 600;
      font-size: 1.25rem;
      letter-spacing: -0.025em;
    }

    .navbar-nav .nav-link {
      color: var(--text-muted) !important;
      font-weight: 500;
      padding: 0.75rem 1.25rem !important;
      border-radius: 8px;
      margin: 0 0.25rem;
      position: relative;
      overflow: hidden;
    }

    .navbar-nav .nav-link:hover {
      color: var(--text-light) !important;
      background: rgba(59, 130, 246, 0.1);
      transform: translateY(-1px);
    }

    .navbar-nav .nav-link::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary-accent);
      transition: width 0.3s ease;
    }

    .navbar-nav .nav-link:hover::before {
      width: 100%;
    }

    .navbar-toggler {
      border: 1px solid var(--border-color);
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28226, 232, 240, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Sidebar Styling */
    #sidebar {
      background: var(--secondary-dark);
      border-right: 1px solid var(--border-color);
      box-shadow: 4px 0 10px rgba(0, 0, 0, 0.2);
    }

    .custom-menu button {
      background: var(--primary-accent);
      border: none;
      box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
    }

    .custom-menu button:hover {
      background: #2563eb;
      transform: scale(1.05);
    }

    .img.bg-wrap {
      background: var(--gradient-bg) !important;
      border-bottom: 1px solid var(--border-color);
    }

    .user-logo {
      position: relative;
    }

    .user-logo img {
      border: 3px solid var(--primary-accent);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      filter: brightness(1.1);
    }

    .user-logo h1 {
      color: var(--text-light) !important;
      font-weight: 600;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
      margin-top: 1rem;
    }

    .fa-camera-retro {
      color: var(--text-light);
      background: rgba(59, 130, 246, 0.8);
      padding: 8px;
      border-radius: 50%;
      box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
    }

    .fa-camera-retro:hover {
      background: var(--primary-accent);
      transform: scale(1.1);
    }

    #sidebar ul.components li {
      border-bottom: 1px solid rgba(71, 85, 105, 0.3);
    }

    #sidebar ul.components li:last-child {
      border-bottom: none;
    }

    #sidebar ul.components li a {
      color: var(--text-muted);
      padding: 1rem 1.5rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      border-radius: 0;
      position: relative;
      overflow: hidden;
    }

    #sidebar ul.components li a::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 0;
      background: var(--primary-accent);
      transition: width 0.3s ease;
    }

    #sidebar ul.components li a:hover,
    #sidebar ul.components li.active a {
      background: rgba(59, 130, 246, 0.1);
      color: var(--text-light);
      transform: translateX(8px);
    }

    #sidebar ul.components li a:hover::before,
    #sidebar ul.components li.active a::before {
      width: 4px;
    }

    #sidebar ul.components li a span {
      margin-right: 1rem;
      width: 20px;
      text-align: center;
      z-index: 1;
      position: relative;
    }

    /* Content Area */
    #content {
      background: var(--primary-dark);
      min-height: 100vh;
    }

    /* Form Controls */
    .form-control {
      background: var(--secondary-dark) !important;
      border: 1px solid var(--border-color) !important;
      color: var(--text-light) !important;
      border-radius: 8px;
    }

    .form-control:focus {
      background: var(--secondary-dark) !important;
      border-color: var(--primary-accent) !important;
      color: var(--text-light) !important;
      box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
    }

    .form-control::placeholder {
      color: var(--text-muted) !important;
    }

    /* Buttons */
    .btn-primary {
      background: var(--primary-accent);
      border-color: var(--primary-accent);
      font-weight: 500;
      box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
      background: #2563eb;
      border-color: #2563eb;
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(59, 130, 246, 0.4);
    }

    .btn-success {
      background: var(--success-accent);
      border-color: var(--success-accent);
      font-weight: 500;
    }

    .btn-success:hover {
      background: #059669;
      border-color: #059669;
      transform: translateY(-1px);
    }

    /* Tables */
    .table {
      color: var(--text-light);
    }

    .table-dark {
      background: var(--secondary-dark);
    }

    .table-dark th,
    .table-dark td {
      border-color: var(--border-color);
    }

    .table-dark thead th {
      background: var(--accent-dark);
      border-bottom: 2px solid var(--border-color);
      font-weight: 600;
    }

    /* Cards */
    .card {
      background: var(--secondary-dark);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .card-header {
      background: var(--accent-dark);
      border-bottom: 1px solid var(--border-color);
      font-weight: 600;
    }

    /* Loading Animation */
    .loading {
      color: var(--text-light);
      background: rgba(15, 23, 42, 0.95);
      backdrop-filter: blur(5px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 300px;
      border-radius: 12px;
    }

    .loading img {
      filter: brightness(1.2);
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--primary-dark);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--accent-dark);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--hover-color);
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .wrapper {
      animation: fadeIn 0.5s ease-out;
    }

    /* Button Container */
    #buttonContainer .button {
      display: inline-block;
      border-radius: 10px 10px 0 0;
      background: var(--secondary-dark);
      color: var(--text-light);
      padding: 8px 16px;
      cursor: pointer;
      border: 1px solid var(--border-color);
      font-weight: 500;
    }

    #buttonContainer .button:hover {
      background: var(--accent-dark);
      transform: translateY(-2px);
    }

    /* File Input */
    .fileInput {
      height: 0%;
      position: absolute;
      top: 0;
      right: 0;
      z-index: 99;
      font-size: 0px;
      opacity: 0;
      -moz-opacity: 0;
      filter: progid:DXImageTransform.Microsoft.Alpha(opacity=0);
    }

    #icono {
      cursor: pointer;
      transition: all 0.3s ease;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.1rem;
      }
      
      #sidebar ul.components li a {
        padding: 0.75rem 1rem;
      }
      
      #content {
        padding: 1rem !important;
      }
    }

    /* DataTables Dark Theme */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: var(--text-light);
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      background: var(--secondary-dark);
      border: 1px solid var(--border-color);
      color: var(--text-light);
      border-radius: 6px;
    }

    .page-link {
      background: var(--secondary-dark);
      border-color: var(--border-color);
      color: var(--text-light);
    }

    .page-link:hover {
      background: var(--accent-dark);
      border-color: var(--border-color);
      color: var(--text-light);
    }

    .page-item.active .page-link {
      background: var(--primary-accent);
      border-color: var(--primary-accent);
    }
  </style>

</head>

<nav class="navbar navbar-expand-lg navbar-light">
  <a class="navbar-brand" href="#">
    <i class="fas fa-project-diagram me-2"></i>
    Administración de proyectos SR
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteClientes') }}" onclick="cargar();">
          <i class="fas fa-chart-bar me-2"></i>Reporte Clientes
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">
          <i class="fas fa-users me-2"></i>Reporte Empleados
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">
          <i class="fas fa-tasks me-2"></i>Proyecto y Tareas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">
          <i class="fas fa-star me-2"></i>Proyectos Principales
        </a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:50px; height:50px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.3);" src="{{asset('/images/sr-negras.png')}}" />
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
    <div class="img bg-wrap text-center py-4">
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
          <img class="img" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;" src="{{$url}}" id="image">
          <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
          <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
          <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1 style="color: var(--text-light); font-size: 1.25rem; margin-top: 0.75rem;">{{$usuario->usuario}}</h1>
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
    </script>