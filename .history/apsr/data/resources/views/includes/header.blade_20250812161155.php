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
import { motion } from "framer-motion";
import { Button } from "@/components/ui/button";

export default function EleganteCard() {
  return (
    <motion.div
      className="max-w-sm mx-auto bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl"
      initial={{ opacity: 0, y: 50 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ duration: 0.6, ease: "easeOut" }}
    >
      {/* Imagen con animación */}
      <motion.img
        src="https://source.unsplash.com/500x300/?technology,office"
        alt="Imagen elegante"
        className="w-full h-48 object-cover"
        whileHover={{ scale: 1.05 }}
        transition={{ duration: 0.3 }}
      />

      {/* Contenido */}
      <motion.div
        className="p-6"
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
        transition={{ delay: 0.3, duration: 0.6 }}
      >
        <h2 className="text-2xl font-bold mb-2">Título elegante</h2>
        <p className="text-sm opacity-90 mb-4">
          Este es un texto de ejemplo con un diseño limpio, moderno y animaciones
          fluidas para una mejor experiencia visual.
        </p>

        <motion.div whileHover={{ scale: 1.05 }} whileTap={{ scale: 0.95 }}>
          <Button className="bg-white text-indigo-600 font-semibold px-4 py-2 rounded-lg shadow hover:bg-indigo-50">
            Ver más
          </Button>
        </motion.div>
      </motion.div>
    </motion.div>
  );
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