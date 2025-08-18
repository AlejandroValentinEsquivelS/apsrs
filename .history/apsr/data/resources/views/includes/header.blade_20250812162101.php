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
  <!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    /* Paleta de colores */
    :root {
      --color1: #c7a193;
      --color2: #242424;
      --color3: #756059;
      --color4: #8c8c8c;
      --color5: #848484;
      --color6: #4a3832;
      --color7: #3b3c3b;
      --color8: #545453;
      --color9: #4c4b4c;
      --color10: #945c54;
    }

    /* Animaciones suaves para toda la página */
    * {
      transition: all 0.3s ease;
    }

    /* Animación de carga de página */
    body {
      animation: fadeIn 0.8s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* Animaciones para el navbar */
    .navbar {
      animation: slideDown 0.6s ease-out;
    }

    @keyframes slideDown {
      from { transform: translateY(-100%); }
      to { transform: translateY(0); }
    }

    .navbar-brand {
      transition: all 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.05);
      color: var(--color1) !important;
    }

    .nav-link {
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .nav-link::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: -100%;
      width: 100%;
      height: 2px;
      background: var(--color1);
      transition: left 0.4s ease;
    }

    .nav-link:hover::before {
      left: 0;
    }

    .nav-link:hover {
      transform: translateY(-2px);
      color: var(--color1) !important;
    }

    /* Animación para la imagen del navbar */
    .navbar img {
      transition: all 0.3s ease;
    }

    .navbar img:hover {
      transform: rotate(10deg) scale(1.1);
    }

    /* Animaciones para el sidebar */
    #sidebar {
      animation: slideInLeft 0.6s ease-out;
    }

    @keyframes slideInLeft {
      from { transform: translateX(-100%); }
      to { transform: translateX(0); }
    }

    #sidebar .btn-primary {
      transition: all 0.3s ease;
    }

    #sidebar .btn-primary:hover {
      transform: scale(1.2) rotate(180deg);
      background: var(--color10) !important;
      box-shadow: 0 5px 15px rgba(148, 92, 84, 0.4);
    }

    /* Animación para la sección del usuario */
    .user-logo {
      animation: bounceIn 1s ease-out 0.3s both;
    }

    @keyframes bounceIn {
      0% { 
        opacity: 0;
        transform: scale(0.3) rotate(-15deg);
      }
      50% {
        opacity: 1;
        transform: scale(1.1) rotate(5deg);
      }
      100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
      }
    }

    .user-logo img {
      transition: all 0.3s ease;
    }

    .user-logo img:hover {
      transform: scale(1.1);
      filter: brightness(1.1);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .user-logo h1 {
      animation: fadeInUp 0.8s ease-out 0.6s both;
    }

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

    /* Animaciones para la navegación del sidebar */
    #sidebar ul li {
      animation: slideInLeft 0.6s ease-out both;
    }

    #sidebar ul li:nth-child(1) { animation-delay: 0.1s; }
    #sidebar ul li:nth-child(2) { animation-delay: 0.2s; }
    #sidebar ul li:nth-child(3) { animation-delay: 0.3s; }
    #sidebar ul li:nth-child(4) { animation-delay: 0.4s; }
    #sidebar ul li:nth-child(5) { animation-delay: 0.5s; }

    #sidebar ul li a {
      transition: all 0.3s ease;
      position: relative;
    }

    #sidebar ul li a::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: var(--color1);
      transform: scaleY(0);
      transition: transform 0.3s ease;
    }

    #sidebar ul li a:hover {
      transform: translateX(10px);
      background: rgba(199, 161, 147, 0.1) !important;
      color: var(--color1) !important;
    }

    #sidebar ul li a:hover::before {
      transform: scaleY(1);
    }

    #sidebar ul li a span {
      transition: all 0.3s ease;
    }

    #sidebar ul li a:hover span {
      transform: scale(1.2);
      color: var(--color1);
    }

    /* Animación para el ícono de cámara */
    #icono {
      transition: all 0.3s ease;
      background: var(--color1) !important;
      color: white;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: absolute;
      bottom: 5px;
      right: 5px;
      cursor: pointer;
    }

    #icono:hover {
      background: var(--color10) !important;
      transform: scale(1.2) rotate(15deg);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    /* Animación para el contenido principal */
    #content {
      animation: fadeInRight 0.8s ease-out 0.3s both;
    }

    @keyframes fadeInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    /* Animación mejorada para loading */
    .loading {
      animation: pulse 1.5s infinite;
    }

    .loading img {
      animation: spin 2s linear infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.7; }
    }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    /* Animaciones para formularios */
    .form-control {
      background: #F9F9F9;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(199, 161, 147, 0.3);
      border-color: var(--color1);
    }

    /* Animación para botones */
    .btn {
      transition: all 0.3s ease;
    }

    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    #buttonContainer .button {
      display: inline-block;
      border-radius: 10px 10px 0 0;
      background-color: #eef;
      padding: 5px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    #buttonContainer .button:hover {
      background: var(--color1);
      color: white;
      transform: translateY(-2px);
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

    /* Animación para hover en enlaces */
    a {
      transition: all 0.3s ease;
    }

    /* Animación de escalado suave para imágenes */
    img {
      transition: all 0.3s ease;
    }

    /* Animación flotante para elementos importantes */
    .floating {
      animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }

    /* Animación de resplandor para elementos activos */
    .glow {
      animation: glow 2s ease-in-out infinite alternate;
    }

    @keyframes glow {
      from { box-shadow: 0 0 5px var(--color1); }
      to { box-shadow: 0 0 20px var(--color1), 0 0 30px var(--color1); }
    }

    /* Mejoras responsivas con animaciones */
    @media (max-width: 768px) {
      .navbar-collapse {
        animation: slideDown 0.4s ease-out;
      }
      
      #sidebar.active {
        animation: slideInLeft 0.4s ease-out;
      }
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
          <div style="position: relative; display: inline-block;">
            <img class="img" src="{{$url}}" id="image">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          </div>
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
      
      // Añadir clase floating a elementos importantes
      $(document).ready(function() {
        $('.user-logo img').addClass('floating');
        $('#sidebarCollapse').addClass('glow');
      });
    </script>

  </div>

</div>

</body>
</html>