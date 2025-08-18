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
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="{{asset('/css/style.css')}}">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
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
    }

    /* Navbar mejorado con tu paleta */
    .navbar {
      background: linear-gradient(135deg, var(--dark-charcoal), var(--deep-brown)) !important;
      box-shadow: 0 2px 10px rgba(36, 36, 36, 0.3);
      border-bottom: 2px solid var(--primary-cream);
    }

    .navbar-brand {
      color: var(--primary-cream) !important;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .navbar-brand:hover {
      color: white !important;
    }

    .navbar-nav .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      padding: 8px 16px !important;
      margin: 0 4px;
      border-radius: 20px;
      transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      background: rgba(199, 161, 147, 0.2);
      color: var(--primary-cream) !important;
      transform: translateY(-1px);
    }

    .navbar img {
      border-radius: 8px;
      transition: transform 0.3s ease;
    }

    .navbar img:hover {
      transform: scale(1.05);
    }

    /* Sidebar con tu paleta */
    #sidebar {
      background: linear-gradient(180deg, var(--dark-charcoal), var(--deep-brown)) !important;
      box-shadow: 2px 0 15px rgba(0, 0, 0, 0.2);
    }

    #sidebar .btn-primary {
      background: var(--primary-cream);
      border: none;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      box-shadow: 0 3px 10px rgba(199, 161, 147, 0.4);
      transition: all 0.3s ease;
    }

    #sidebar .btn-primary:hover {
      background: var(--accent-red);
      transform: scale(1.1);
    }

    /* Usuario section */
    .img.bg-wrap {
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.9), rgba(148, 92, 84, 0.9)), url({{asset('/images/bg_1.jpg')}}) !important;
      background-size: cover !important;
      border-bottom: 2px solid var(--primary-cream);
    }

    .user-logo img {
      border: 3px solid var(--primary-cream);
      border-radius: 50%;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .user-logo img:hover {
      border-color: white;
      transform: scale(1.05);
    }

    .user-logo h1 {
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      font-weight: 600;
    }

    #icono {
      position: absolute;
      bottom: 5px;
      right: 5px;
      background: var(--primary-cream);
      color: white;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    #icono:hover {
      background: var(--accent-red);
      transform: scale(1.1);
    }

    /* Navegación del sidebar */
    #sidebar ul li a {
      color: rgba(255, 255, 255, 0.8);
      padding: 15px 25px;
      border-radius: 0 25px 25px 0;
      margin-right: 15px;
      transition: all 0.3s ease;
      position: relative;
      border-left: 3px solid transparent;
    }

    #sidebar ul li a:hover,
    #sidebar ul li.active a {
      background: rgba(199, 161, 147, 0.15);
      color: white;
      border-left-color: var(--primary-cream);
      transform: translateX(5px);
    }

    #sidebar ul li a span {
      margin-right: 15px;
      font-size: 18px;
      width: 25px;
      text-align: center;
    }

    /* Contenido principal */
    #content {
      background: linear-gradient(135deg, #f8f6f4, #f2ede8);
      min-height: calc(100vh - 76px);
    }

    /* Form controls mejorados */
    .form-control {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid rgba(199, 161, 147, 0.3);
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--primary-cream);
      box-shadow: 0 0 0 0.2rem rgba(199, 161, 147, 0.25);
    }

    /* Botones */
    .btn-primary {
      background: linear-gradient(135deg, var(--primary-cream), var(--accent-red));
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 3px 10px rgba(199, 161, 147, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(199, 161, 147, 0.4);
    }

    /* Loading mejorado */
    .loading {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      padding: 40px;
      text-align: center;
      color: var(--warm-brown);
      font-weight: 500;
    }

    .loading img {
      margin-bottom: 20px;
      border-radius: 10px;
    }

    /* Button container */
    #buttonContainer .button {
      background: linear-gradient(135deg, var(--primary-cream), var(--warm-brown));
      color: white;
      border: none;
      padding: 10px 15px;
      transition: all 0.3s ease;
    }

    #buttonContainer .button:hover {
      background: linear-gradient(135deg, var(--accent-red), var(--deep-brown));
      transform: translateY(-2px);
    }

    /* Responsive mejoras */
    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.1rem;
      }
      
      #sidebar {
        margin-left: -250px;
      }
      
      #sidebar.active {
        margin-left: 0;
      }
    }

    /* Scrollbar personalizado */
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
      <img style="width:66px; height:66px" src="{{asset('/images/sr-negras.png')}}" />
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
            <img class="img" src="{{$url}}" id="image" style="width: 80px; height: 80px;">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          </div>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1 style="color:white;">{{$usuario->usuario}}</h1>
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

  <!-- Page Content  -->
  <div id="content" class="p-4 p-md-5 pt-5">
    <!-- Tu contenido va aquí -->
  </div>

</div>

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
    $('#content').html('<div class="loading"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" style="width: 60px; height: 60px;" /><center><br/>Un momento, por favor...</div>');
  }
</script>

</body>
</html>