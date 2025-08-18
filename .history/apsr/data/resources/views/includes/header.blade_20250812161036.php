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
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    /* Paleta base */
/* =======================
   Paleta de Colores
======================= */
:root {
  --color-primario: #c7a193;
  --color-secundario: #242424;
  --color-acento: #756059;
  --color-gris-claro: #8c8c8c;
  --color-gris: #848484;
  --color-marron-oscuro: #4a3832;
  --color-gris-verde: #3b3c3b;
  --color-gris-suave: #545453;
  --color-gris-medio: #4c4b4c;
  --color-rosa-oscuro: #945c54;
}

/* =======================
   General
======================= */
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f4f4f4;
  transition: background-color 0.3s ease;
}

a {
  transition: all 0.3s ease;
}

/* =======================
   Navbar
======================= */
.navbar {
  background: linear-gradient(90deg, var(--color-secundario), var(--color-marron-oscuro));
  border-bottom: 3px solid var(--color-primario);
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

.navbar-brand {
  color: var(--color-primario) !important;
  font-weight: 600;
  letter-spacing: 0.5px;
}

.navbar-nav .nav-link {
  color: var(--color-primario) !important;
  font-weight: 500;
  position: relative;
}

.navbar-nav .nav-link::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 0;
  height: 2px;
  background: var(--color-primario);
  transition: width 0.3s ease;
}

.navbar-nav .nav-link:hover::after {
  width: 100%;
}

/* =======================
   Sidebar
======================= */
#sidebar {
  background: var(--color-secundario);
  min-width: 250px;
  max-width: 250px;
  color: white;
  border-right: 2px solid var(--color-primario);
  box-shadow: 4px 0 10px rgba(0,0,0,0.4);
  transition: all 0.3s ease;
}

#sidebar .components li a {
  padding: 12px 20px;
  font-size: 1rem;
  display: block;
  color: var(--color-primario);
  transition: all 0.3s ease;
}

#sidebar .components li a:hover {
  background: var(--color-acento);
  color: white !important;
  transform: translateX(5px);
}

#sidebar .components li.active > a {
  background: var(--color-acento);
  color: white !important;
}

/* =======================
   Usuario en Sidebar
======================= */
.user-logo img {
  border: 3px solid var(--color-primario);
  padding: 2px;
  border-radius: 50%;
  transition: all 0.3s ease;
  box-shadow: 0 4px 8px rgba(0,0,0,0.4);
}

.user-logo img:hover {
  transform: scale(1.08) rotate(1deg);
}

/* =======================
   Contenido
======================= */
#content {
  background-color: white;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  animation: fadeIn 0.5s ease-in-out;
}

/* =======================
   Botones
======================= */
.btn-primary {
  background-color: var(--color-primario);
  border: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  background-color: var(--color-rosa-oscuro);
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

/* =======================
   Animaciones
======================= */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes sidebarSlide {
  from { transform: translateX(-100px); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

#sidebar {
  animation: sidebarSlide 0.6s ease;
}

/* =======================
   Loading
======================= */
.loading {
  padding: 20px;
  font-size: 1.1rem;
  color: var(--color-gris);
  animation: fadeIn 0.5s ease;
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