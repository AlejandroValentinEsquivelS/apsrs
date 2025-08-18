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
    /* Paleta de colores */
    :root {
      --primary-color: #c7a193;
      --dark-color: #242424;
      --accent-color: #756059;
      --light-gray: #8c8c8c;
      --medium-gray: #848484;
      --brown-dark: #4a3832;
      --charcoal: #3b3c3b;
      --slate: #545453;
      --dark-slate: #4c4b4c;
      --terracotta: #945c54;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--dark-color) 0%, var(--charcoal) 100%);
      color: var(--light-gray);
    }

    /* Navbar mejorado */
    .navbar {
      background: linear-gradient(135deg, var(--dark-color), var(--brown-dark)) !important;
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(199, 161, 147, 0.2);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand {
      color: var(--primary-color) !important;
      font-weight: 700;
      text-shadow: 0 0 10px rgba(199, 161, 147, 0.3);
      transition: all 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.05);
      text-shadow: 0 0 20px rgba(199, 161, 147, 0.6);
    }

    .nav-link {
      color: var(--light-gray) !important;
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-link::before {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      width: 0;
      height: 2px;
      background: var(--primary-color);
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-link:hover {
      color: var(--primary-color) !important;
      transform: translateY(-2px);
    }

    .nav-link:hover::before {
      width: 100%;
    }

    /* Sidebar mejorado */
    #sidebar {
      background: linear-gradient(180deg, var(--dark-color), var(--brown-dark));
      backdrop-filter: blur(20px);
      border-right: 1px solid rgba(199, 161, 147, 0.2);
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
    }

    .custom-menu .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      border: none;
      border-radius: 50%;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(199, 161, 147, 0.3);
    }

    .custom-menu .btn-primary:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 15px rgba(199, 161, 147, 0.5);
    }

    .img.bg-wrap {
      border-radius: 0 0 20px 20px;
      position: relative;
      overflow: hidden;
    }

    .img.bg-wrap::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(180deg, rgba(36, 36, 36, 0.3) 0%, rgba(74, 56, 50, 0.7) 100%);
    }

    .user-logo {
      position: relative;
      z-index: 2;
    }

    .user-logo .img {
      border: 3px solid var(--primary-color);
      box-shadow: 0 0 20px rgba(199, 161, 147, 0.4);
      transition: all 0.3s ease;
    }

    .user-logo .img:hover {
      transform: scale(1.05);
      box-shadow: 0 0 30px rgba(199, 161, 147, 0.6);
    }

    .user-logo h1 {
      color: var(--primary-color) !important;
      font-weight: 600;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
      animation: glow 3s ease-in-out infinite alternate;
    }

    @keyframes glow {
      from { text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5), 0 0 10px rgba(199, 161, 147, 0.3); }
      to { text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5), 0 0 20px rgba(199, 161, 147, 0.6); }
    }

    .inputWrapper {
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      padding: 6px;
      border-radius: 50%;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(199, 161, 147, 0.3);
    }

    .inputWrapper:hover {
      transform: scale(1.2);
      box-shadow: 0 4px 12px rgba(199, 161, 147, 0.5);
    }

    /* Navigation mejorada */
    .components li a {
      color: var(--light-gray);
      padding: 15px 25px;
      border-radius: 12px;
      margin: 5px 15px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .components li a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(199, 161, 147, 0.1), transparent);
      transition: all 0.3s ease;
    }

    .components li a:hover {
      background: rgba(199, 161, 147, 0.15);
      color: var(--primary-color);
      transform: translateX(8px);
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(199, 161, 147, 0.2);
    }

    .components li a:hover::before {
      left: 100%;
    }

    .components li.active a {
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      color: white;
      box-shadow: 0 6px 20px rgba(199, 161, 147, 0.4);
    }

    .components li a span {
      transition: all 0.3s ease;
    }

    .components li a:hover span {
      transform: scale(1.1);
    }

    /* Content area */
    #content {
      background: linear-gradient(135deg, var(--charcoal), var(--dark-slate));
      position: relative;
    }

    #content::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: 
        radial-gradient(circle at 20% 20%, rgba(199, 161, 147, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(148, 92, 84, 0.05) 0%, transparent 50%);
      pointer-events: none;
    }

    #buttonContainer .button {
      display: inline-block;
      border-radius: 10px 10px 0 0;
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.2), rgba(148, 92, 84, 0.2));
      padding: 8px 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      border: 1px solid rgba(199, 161, 147, 0.3);
    }

    #buttonContainer .button:hover {
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(199, 161, 147, 0.3);
    }

    .form-control {
      background: rgba(199, 161, 147, 0.1) !important;
      border: 1px solid rgba(199, 161, 147, 0.3) !important;
      color: var(--light-gray) !important;
      border-radius: 8px !important;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      background: rgba(199, 161, 147, 0.15) !important;
      border-color: var(--primary-color) !important;
      box-shadow: 0 0 15px rgba(199, 161, 147, 0.3) !important;
      color: white !important;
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

    /* Loading animation */
    .loading {
      background: rgba(36, 36, 36, 0.95);
      backdrop-filter: blur(10px);
      color: var(--primary-color);
      font-size: 18px;
      font-weight: 500;
    }

    .loading img {
      filter: drop-shadow(0 0 10px rgba(199, 161, 147, 0.5));
      animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    /* Navbar logo hover */
    .navbar img {
      transition: all 0.3s ease;
      border-radius: 50%;
      filter: drop-shadow(0 0 8px rgba(199, 161, 147, 0.3));
    }

    .navbar img:hover {
      transform: scale(1.1);
      filter: drop-shadow(0 0 15px rgba(199, 161, 147, 0.6));
    }

    /* Entrada suave */
    .navbar {
      animation: slideDown 0.6s ease-out;
    }

    #sidebar {
      animation: slideLeft 0.6s ease-out;
    }

    #content {
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes slideDown {
      from { transform: translateY(-100%); }
      to { transform: translateY(0); }
    }

    @keyframes slideLeft {
      from { transform: translateX(-100%); }
      to { transform: translateX(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--dark-color);
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, var(--primary-color), var(--terracotta));
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(180deg, var(--terracotta), var(--primary-color));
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
    <!-- <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteProyectosDetalles') }}">Proyectos y Detalles</a>
      </li> -->
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">Proyectos Principales</a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:66px; height: :66px" src="{{asset('/images/sr-negras.png')}}" />
    </div>
  </div>
</nav>

<div class="wrapper d-flex align-items-stretch">

  <nav id="sidebar">
    <div class="custom-menu">
      <button type="button" id="sidebarCollapse" class="btn btn-primary">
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
          <img class="img" src="{{$url}}" id="image">
          <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
          <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
          <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1 style="color:white;">{{$usuario->usuario}} </h1>
      </div>
    </div>
    <ul class="list-unstyled components mb-5">
      <li class="active">
        <a href = "{{ url('/homeAdmin') }}" onclick="cargar();"><span class="fa fa-home mr-3"></span> Home</a>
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
            //   document.getElementById('base64').value = base64String;
            $("#image").attr("src", "data:image/jpeg;base64," + base64String);
            //   alert('File converted to base64 successfuly!\nCheck in Textarea');
          };
        })(f);
        // Read in the image file as a data URL.
        reader.readAsBinaryString(f);
        document.getElementById('subir').click();
      }


      function cargar() {
$('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
        }
      
    </script>