<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administración de proyectos SR</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Google Charts -->
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root {
      --sidebar-width: 280px;
      --sidebar-collapsed-width: 80px;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      @apply bg-gray-50;
    }
    
    .sidebar-transition {
      transition: all 0.3s ease-in-out;
    }
    
    .sidebar-link {
      @apply transition-all duration-300 ease-in-out;
    }
    
    .sidebar-link:hover {
      @apply bg-gradient-to-r from-blue-500 to-indigo-600 text-white transform -translate-x-1;
    }
    
    .sidebar-link.active {
      @apply bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-medium;
    }
    
    .avatar-hover-effect {
      transition: all 0.3s ease;
    }
    
    .avatar-hover-effect:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .nav-item {
      @apply transition-all duration-200 ease-in-out;
    }
    
    .nav-item:hover {
      @apply text-indigo-600 transform scale-105;
    }
    
    .content-area {
      transition: margin-left 0.3s ease-in-out;
    }
    
    .loading {
      @apply fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50;
    }
    
    .loading-content {
      @apply bg-white p-8 rounded-xl shadow-2xl text-center;
    }
  </style>
</head>

<body class="overflow-x-hidden">
  <!-- Navbar -->
  <nav class="bg-white shadow-lg animate__animated animate__fadeInDown">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center">
          <button id="sidebarToggle" class="mr-4 text-gray-600 hover:text-indigo-600 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
          </button>
          <span class="text-xl font-semibold text-gray-800">Administración de proyectos SR</span>
        </div>
        <div class="hidden md:flex items-center space-x-4">
          <a href="{{ url('/reporteClientes') }}" onclick="cargar();" class="nav-item px-3 py-2 text-gray-700 hover:text-indigo-600">Reporte Clientes</a>
          <a href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();" class="nav-item px-3 py-2 text-gray-700 hover:text-indigo-600">Reporte Empleados</a>
          <a href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();" class="nav-item px-3 py-2 text-gray-700 hover:text-indigo-600">Proyecto y Tareas</a>
          <a href="{{ url('/proyectoEstrella') }}" onclick="cargar();" class="nav-item px-3 py-2 text-gray-700 hover:text-indigo-600">Proyectos Principales</a>
        </div>
        <div class="flex items-center">
          <img class="h-10 w-10" src="{{asset('/images/sr-negras.png')}}" alt="Logo SR">
        </div>
      </div>
    </div>
  </nav>

  <!-- Sidebar and Content Wrapper -->
  <div class="flex">
    <!-- Sidebar -->
    <aside id="sidebar" class="bg-gradient-to-b from-indigo-700 to-indigo-900 text-white h-screen fixed shadow-xl sidebar-transition" style="width: var(--sidebar-width);">
      <div class="flex flex-col h-full">
        <!-- User Profile -->
        <div class="p-6 text-center bg-indigo-800 bg-opacity-30">
          <div class="relative inline-block group">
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
              <img class="w-24 h-24 rounded-full border-4 border-white border-opacity-30 mx-auto avatar-hover-effect" src="{{$url}}" id="image">
              <input type="text" id="nombreImagen" name="nombreImagen" class="hidden" value="{{$imagen}}">
              <input class="hidden" accept="image/*" type="file" name="archivo" id="archivo" required>
              <button type="button" id="icono" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-2 rounded-full hover:bg-indigo-700 transition-all">
                <i class="fas fa-camera"></i>
              </button>
              <button type="submit" id="subir" class="hidden"></button>
            </form>
          </div>
          <h2 class="mt-4 text-xl font-semibold">{{$usuario->usuario}}</h2>
          <p class="text-indigo-200 text-sm">Administrador</p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto">
          <ul class="space-y-1 p-4">
            <li>
              <a href="{{ url('/homeAdmin') }}" onclick="cargar();" class="sidebar-link flex items-center p-3 rounded-lg group">
                <i class="fas fa-home mr-3 text-indigo-300 group-hover:text-white"></i>
                <span class="group-hover:text-white">Home</span>
              </a>
            </li>
            <li>
              <a href="{{ url('/') }}" onclick="cargar();" class="sidebar-link flex items-center p-3 rounded-lg group">
                <i class="fas fa-suitcase mr-3 text-indigo-300 group-hover:text-white"></i>
                <span class="group-hover:text-white">Clientes</span>
              </a>
            </li>
            <li>
              <a href="{{ url('/empleados') }}" onclick="cargar();" class="sidebar-link flex items-center p-3 rounded-lg group">
                <i class="fas fa-user-circle mr-3 text-indigo-300 group-hover:text-white"></i>
                <span class="group-hover:text-white">Empleados</span>
              </a>
            </li>
            <li>
              <a href="{{ url('/proyectos') }}" onclick="cargar();" class="sidebar-link flex items-center p-3 rounded-lg group">
                <i class="fas fa-gears mr-3 text-indigo-300 group-hover:text-white"></i>
                <span class="group-hover:text-white">Proyectos</span>
              </a>
            </li>
          </ul>
        </nav>

        <!-- Bottom Section -->
        <div class="p-4 border-t border-indigo-800">
          <a href="{{ route('loginOut') }}" onclick="cargar();" class="flex items-center p-3 text-indigo-200 hover:text-white rounded-lg transition-all hover:bg-indigo-800">
            <i class="fas fa-sign-out-alt mr-3"></i>
            <span>Cerrar Sesión</span>
          </a>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <main id="content" class="content-area min-h-screen bg-gray-50" style="margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width));">
      <div class="p-6 md:p-8">
        <!-- Your content will be loaded here -->
      </div>
    </main>
  </div>

  <!-- Loading Overlay -->
  <div id="loadingOverlay" class="loading hidden">
    <div class="loading-content animate__animated animate__pulse">
      <img src="{{asset('/images/cargar.gif')}}" alt="loading" class="w-20 h-20 mx-auto mb-4" />
      <p class="text-gray-700 font-medium">Un momento, por favor...</p>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // Toggle sidebar
    $('#sidebarToggle').click(function() {
      const sidebar = $('#sidebar');
      const content = $('#content');
      
      if (sidebar.css('width') === '280px') {
        sidebar.css('width', '80px');
        content.css({
          'margin-left': '80px',
          'width': 'calc(100% - 80px)'
        });
        $('.sidebar-link span').addClass('hidden');
        $('.user-logo h2, .user-logo p').addClass('hidden');
      } else {
        sidebar.css('width', '280px');
        content.css({
          'margin-left': '280px',
          'width': 'calc(100% - 280px)'
        });
        $('.sidebar-link span').removeClass('hidden');
        $('.user-logo h2, .user-logo p').removeClass('hidden');
      }
    });

    // Avatar upload functionality
    document.getElementById('icono').addEventListener('click', function() {
      document.getElementById('archivo').click();
    });

    if (window.File && window.FileReader && window.FileList && window.Blob) {
      document.getElementById('archivo').addEventListener('change', handleFileSelect, false);
    } else {
      Swal.fire({
        title: 'Error',
        text: 'The File APIs are not fully supported in this browser.',
        icon: 'error'
      });
    }

    function handleFileSelect(evt) {
      var f = evt.target.files[0];
      if (!f.type.match('image.*')) {
        Swal.fire({
          title: 'Error',
          text: 'Por favor selecciona una imagen',
          icon: 'error'
        });
        return;
      }

      var reader = new FileReader();
      reader.onload = (function(theFile) {
        return function(e) {
          var binaryData = e.target.result;
          var base64String = window.btoa(binaryData);
          $("#image").attr("src", "data:image/jpeg;base64," + base64String);
          
          // Show success message
          Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Imagen actualizada',
            showConfirmButton: false,
            timer: 1500
          });
          
          // Auto-submit the form
          setTimeout(() => {
            document.getElementById('subir').click();
          }, 1600);
        };
      })(f);
      reader.readAsBinaryString(f);
    }

    function cargar() {
      $('#loadingOverlay').removeClass('hidden');
      $('#content').html('');
    }

    // Smooth animations for navigation
    $('a').on('click', function() {
      if ($(this).attr('href') !== '#') {
        $('#content').addClass('animate__animated animate__fadeOut');
        setTimeout(() => {
          $('#content').removeClass('animate__animated animate__fadeOut');
        }, 300);
      }
    });

    // Initialize tooltips
    $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    });
  </script>
</body>

</html>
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