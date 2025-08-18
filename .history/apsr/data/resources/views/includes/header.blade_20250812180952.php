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
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --dark-gradient: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
      --surface-dark: rgba(255, 255, 255, 0.05);
      --surface-light: rgba(255, 255, 255, 0.1);
      --glass-bg: rgba(255, 255, 255, 0.08);
      --glass-border: rgba(255, 255, 255, 0.15);
      --text-primary: #ffffff;
      --text-secondary: rgba(255, 255, 255, 0.8);
      --text-muted: rgba(255, 255, 255, 0.6);
      --accent-blue: #4fc3f7;
      --accent-purple: #ab47bc;
      --accent-pink: #ec407a;
      --accent-gold: #ffc107;
      --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    * {
      transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    body {
      background: var(--dark-gradient);
      color: var(--text-primary);
      font-family: 'Inter', sans-serif;
      font-weight: 400;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                  radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                  radial-gradient(circle at 40% 80%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
      pointer-events: none;
      z-index: -1;
    }

    /* Glassmorphism Navbar */
    .navbar {
      background: var(--glass-bg) !important;
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--glass-border);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      position: relative;
      z-index: 1000;
    }

    .navbar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: var(--primary-gradient);
    }

    .navbar-brand {
      color: var(--text-primary) !important;
      font-weight: 700;
      font-size: 1.4rem;
      letter-spacing: -0.02em;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand i {
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-right: 0.75rem;
      font-size: 1.3rem;
    }

    .navbar-nav .nav-link {
      color: var(--text-secondary) !important;
      font-weight: 500;
      padding: 0.75rem 1.5rem !important;
      border-radius: 12px;
      margin: 0 0.25rem;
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
      background: var(--primary-gradient);
      transition: left 0.5s ease;
      z-index: -1;
      opacity: 0.1;
    }

    .navbar-nav .nav-link:hover {
      color: var(--text-primary) !important;
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
    }

    .navbar-nav .nav-link:hover::before {
      left: 0;
    }

    .navbar-nav .nav-link i {
      margin-right: 0.5rem;
      font-size: 0.9rem;
    }

    .navbar-toggler {
      border: 1px solid var(--glass-border);
      background: var(--glass-bg);
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Elegant Sidebar */
    #sidebar {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border-right: 1px solid var(--glass-border);
      box-shadow: var(--shadow-xl);
      position: relative;
    }

    #sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 1px;
      height: 100%;
      background: var(--primary-gradient);
    }

    .custom-menu button {
      background: var(--primary-gradient);
      border: none;
      border-radius: 12px;
      box-shadow: var(--shadow-lg);
      position: relative;
      overflow: hidden;
    }

    .custom-menu button::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .custom-menu button:hover::before {
      width: 300px;
      height: 300px;
    }

    .custom-menu button:hover {
      transform: scale(1.05);
      box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }

    .img.bg-wrap {
      background: var(--surface-light) !important;
      border-bottom: 1px solid var(--glass-border);
      position: relative;
    }

    .img.bg-wrap::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: var(--primary-gradient);
    }

    .user-logo {
      position: relative;
    }

    .user-logo img {
      border: 3px solid transparent;
      background: var(--primary-gradient);
      background-clip: padding-box;
      box-shadow: var(--shadow-lg);
      filter: brightness(1.1);
      position: relative;
    }

    .user-logo img::before {
      content: '';
      position: absolute;
      top: -3px;
      left: -3px;
      right: -3px;
      bottom: -3px;
      background: var(--primary-gradient);
      border-radius: 50%;
      z-index: -1;
    }

    .user-logo h1 {
      color: var(--text-primary) !important;
      font-weight: 600;
      text-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
      margin-top: 1rem;
      font-size: 1.2rem;
      letter-spacing: -0.01em;
    }

    .fa-camera-retro {
      color: var(--text-primary);
      background: var(--accent-blue);
      padding: 10px;
      border-radius: 50%;
      box-shadow: 0 8px 25px rgba(79, 195, 247, 0.4);
      cursor: pointer;
    }

    .fa-camera-retro:hover {
      background: var(--primary-gradient);
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
    }

    #sidebar ul.components li {
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      position: relative;
    }

    #sidebar ul.components li:last-child {
      border-bottom: none;
    }

    #sidebar ul.components li a {
      color: var(--text-secondary);
      padding: 1.25rem 1.5rem;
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
      background: var(--primary-gradient);
      transition: width 0.4s ease;
      z-index: 0;
    }

    #sidebar ul.components li a span,
    #sidebar ul.components li a {
      position: relative;
      z-index: 1;
    }

    #sidebar ul.components li a:hover,
    #sidebar ul.components li.active a {
      background: var(--surface-light);
      color: var(--text-primary);
      transform: translateX(12px);
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    #sidebar ul.components li a:hover::before,
    #sidebar ul.components li.active a::before {
      width: 4px;
    }

    #sidebar ul.components li a span {
      margin-right: 1rem;
      width: 22px;
      text-align: center;
      font-size: 1.1rem;
    }

    #sidebar ul.components li a:hover span {
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      transform: scale(1.1);
    }

    /* Content Area */
    #content {
      background: transparent;
      min-height: 100vh;
      position: relative;
    }

    /* Enhanced Form Controls */
    .form-control {
      background: var(--glass-bg) !important;
      border: 1px solid var(--glass-border) !important;
      color: var(--text-primary) !important;
      border-radius: 12px;
      backdrop-filter: blur(10px);
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
      background: var(--surface-light) !important;
      border-color: var(--accent-blue) !important;
      color: var(--text-primary) !important;
      box-shadow: 0 0 0 3px rgba(79, 195, 247, 0.1), var(--shadow-lg) !important;
    }

    .form-control::placeholder {
      color: var(--text-muted) !important;
    }

    /* Premium Buttons */
    .btn-primary {
      background: var(--primary-gradient);
      border: none;
      border-radius: 12px;
      font-weight: 600;
      box-shadow: var(--shadow-lg);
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
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .btn-primary:hover {
      background: var(--secondary-gradient);
      transform: translateY(-2px);
      box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-success {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      border: none;
      border-radius: 12px;
      font-weight: 600;
      box-shadow: var(--shadow-lg);
    }

    .btn-success:hover {
      background: linear-gradient(135deg, #0f7b6c 0%, #2dd65a 100%);
      transform: translateY(-2px);
      box-shadow: 0 15px 35px rgba(17, 153, 142, 0.4);
    }

    /* Sophisticated Tables */
    .table {
      color: var(--text-primary);
    }

    .table-dark {
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: var(--shadow-lg);
    }

    .table-dark th,
    .table-dark td {
      border-color: var(--glass-border);
      padding: 1rem;
    }

    .table-dark thead th {
      background: var(--surface-light);
      border-bottom: 2px solid var(--glass-border);
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.05em;
    }

    .table-dark tbody tr:hover {
      background: var(--surface-light);
      transform: scale(1.01);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    /* Elegant Cards */
    .card {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border: 1px solid var(--glass-border);
      border-radius: 20px;
      box-shadow: var(--shadow-xl);
      overflow: hidden;
    }

    .card-header {
      background: var(--surface-light);
      border-bottom: 1px solid var(--glass-border);
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.9rem;
      letter-spacing: 0.05em;
    }

    /* Premium Loading Animation */
    .loading {
      color: var(--text-primary);
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 400px;
      border-radius: 20px;
      box-shadow: var(--shadow-xl);
      border: 1px solid var(--glass-border);
    }

    .loading img {
      filter: brightness(1.3) saturate(1.2);
      border-radius: 50%;
    }

    .loading span {
      font-weight: 500;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
      margin-top: 1rem;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: transparent;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary-gradient);
      border-radius: 8px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--secondary-gradient);
    }

    /* Floating Elements Animation */
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-10px) rotate(2deg); }
    }

    @keyframes slideInUp {
      from { 
        opacity: 0; 
        transform: translateY(30px); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0); 
      }
    }

    .wrapper {
      animation: slideInUp 0.8s ease-out;
    }

    #sidebar ul.components li {
      animation: slideInUp 0.6s ease-out;
      animation-fill-mode: both;
    }

    #sidebar ul.components li:nth-child(1) { animation-delay: 0.1s; }
    #sidebar ul.components li:nth-child(2) { animation-delay: 0.2s; }
    #sidebar ul.components li:nth-child(3) { animation-delay: 0.3s; }
    #sidebar ul.components li:nth-child(4) { animation-delay: 0.4s; }
    #sidebar ul.components li:nth-child(5) { animation-delay: 0.5s; }

    /* Button Container Enhancement */
    #buttonContainer .button {
      display: inline-block;
      border-radius: 12px 12px 0 0;
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      color: var(--text-primary);
      padding: 12px 20px;
      cursor: pointer;
      border: 1px solid var(--glass-border);
      font-weight: 600;
      position: relative;
      overflow: hidden;
    }

    #buttonContainer .button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: var(--primary-gradient);
      transition: left 0.3s ease;
      z-index: -1;
    }

    #buttonContainer .button:hover::before {
      left: 0;
    }

    #buttonContainer .button:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-lg);
    }

    /* Logo Enhancement */
    .navbar .form-inline img {
      filter: brightness(1.2) drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
      transition: all 0.3s ease;
    }

    .navbar .form-inline img:hover {
      transform: scale(1.05) rotate(2deg);
      filter: brightness(1.3) drop-shadow(0 6px 12px rgba(0, 0, 0, 0.4));
    }

    /* File Input Enhancement */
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
      transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    }

    /* Responsive Enhancements */
    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.2rem;
      }
      
      #sidebar ul.components li a {
        padding: 1rem;
      }
      
      #content {
        padding: 1rem !important;
      }

      body::before {
        background: radial-gradient(circle at 50% 50%, rgba(120, 119, 198, 0.2) 0%, transparent 70%);
      }
    }

    /* DataTables Enhancement */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: var(--text-primary);
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      color: var(--text-primary);
      border-radius: 8px;
      backdrop-filter: blur(10px);
    }

    .page-link {
      background: var(--glass-bg);
      border-color: var(--glass-border);
      color: var(--text-primary);
      backdrop-filter: blur(10px);
    }

    .page-link:hover {
      background: var(--surface-light);
      border-color: var(--glass-border);
      color: var(--text-primary);
      transform: translateY(-1px);
    }

    .page-item.active .page-link {
      background: var(--primary-gradient);
      border-color: transparent;
    }

    /* Additional Micro-interactions */
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 32px 64px rgba(0, 0, 0, 0.2);
    }

    .btn:hover {
      letter-spacing: 0.5px;
    }

    /* Glow effects for important elements */
    .navbar-brand:hover {
      text-shadow: 0 0 20px rgba(102, 126, 234, 0.6);
    }

    #sidebar ul.components li.active a span {
      filter: drop-shadow(0 0 8px rgba(79, 195, 247, 0.8));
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
      <img style="width:50px; height:50px; border-radius: 12px;" src="{{asset('/images/sr-negras.png')}}" />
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
          <img class="img" style="width: 85px; height: 85px; border-radius: 50%; object-fit: cover;" src="{{$url}}" id="image">
          <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
          <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
          <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1 style="margin-top: 1rem;">{{$usuario->usuario}}</h1>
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

</body>
</html>