<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Tus estilos existentes -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" /> 
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="{{asset('/css/style.css')}}">
  
  <!-- Nuevos estilos para el navbar -->
  <style>
    /* Navbar principal */
    .navbar-modern {
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 0.8rem 1rem;
      transition: all 0.3s ease;
    }
    
    .navbar-modern:hover {
      box-shadow: 0 6px 25px rgba(0,0,0,0.15);
    }
    
    .navbar-brand-modern {
      color: #fff !important;
      font-weight: 600;
      font-size: 1.4rem;
      letter-spacing: 1px;
      position: relative;
      transition: all 0.3s ease;
    }
    
    .navbar-brand-modern:after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: #3498db;
      transition: width 0.3s ease;
    }
    
    .navbar-brand-modern:hover:after {
      width: 100%;
    }
    
    .nav-link-modern {
      color: #ecf0f1 !important;
      font-weight: 500;
      padding: 0.5rem 1.2rem !important;
      margin: 0 0.2rem;
      position: relative;
      transition: all 0.3s ease;
      border-radius: 4px;
    }
    
    .nav-link-modern:before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: #3498db;
      transition: width 0.3s ease;
    }
    
    .nav-link-modern:hover {
      color: #fff !important;
      background: rgba(255,255,255,0.1);
    }
    
    .nav-link-modern:hover:before {
      width: 70%;
    }
    
    /* Efecto para el logo */
    .logo-hover {
      transition: all 0.4s ease;
      transform: scale(1);
    }
    
    .logo-hover:hover {
      transform: scale(1.1) rotate(5deg);
    }
    
    /* Botón del toggler personalizado */
    .navbar-toggler-modern {
      border: none;
      padding: 0.5rem;
    }
    
    .navbar-toggler-modern:focus {
      outline: none;
    }
    
    .navbar-toggler-icon-modern {
      width: 24px;
      height: 2px;
      background: #fff;
      position: relative;
      transition: all 0.3s ease;
    }
    
    .navbar-toggler-icon-modern:before,
    .navbar-toggler-icon-modern:after {
      content: '';
      position: absolute;
      width: 24px;
      height: 2px;
      background: #fff;
      left: 0;
      transition: all 0.3s ease;
    }
    
    .navbar-toggler-icon-modern:before {
      top: -8px;
    }
    
    .navbar-toggler-icon-modern:after {
      top: 8px;
    }
    
    .navbar-toggler-modern[aria-expanded="true"] .navbar-toggler-icon-modern {
      background: transparent;
    }
    
    .navbar-toggler-modern[aria-expanded="true"] .navbar-toggler-icon-modern:before {
      transform: rotate(45deg);
      top: 0;
    }
    
    .navbar-toggler-modern[aria-expanded="true"] .navbar-toggler-icon-modern:after {
      transform: rotate(-45deg);
      top: 0;
    }
    
    /* Responsive adjustments */
    @media (max-width: 991px) {
      .nav-link-modern {
        margin: 0.2rem 0;
      }
      
      .nav-link-modern:before {
        display: none;
      }
    }
  </style>
  
  <!-- Tus scripts existentes -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>
</head>

<body>
  <!-- Navbar moderno -->
  <nav class="navbar navbar-expand-lg navbar-modern sticky-top">
    <div class="container">
      <a class="navbar-brand navbar-brand-modern" href="#">
        <span style="color: #3498db;">SR</span> Administración de Proyectos
      </a>
      
      <button class="navbar-toggler navbar-toggler-modern" type="button" data-toggle="collapse" data-target="#navbarModernContent" aria-controls="navbarModernContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon-modern"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarModernContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link nav-link-modern" href="{{ url('/reporteClientes') }}" onclick="cargar();">
              <i class="fa fa-users mr-2"></i>Reporte Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-modern" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">
              <i class="fa fa-id-card mr-2"></i>Reporte Empleados
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-modern" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">
              <i class="fa fa-tasks mr-2"></i>Proyecto y Tareas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-modern" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">
              <i class="fa fa-star mr-2"></i>Proyectos Principales
            </a>
          </li>
        </ul>
        
        <div class="ml-3">
          <img class="logo-hover" style="width:50px; height:50px" src="{{asset('/images/sr-negras.png')}}" />
        </div>
      </div>
    </div>
  </nav>

  <!-- Resto de tu código... -->
  <div class="wrapper d-flex align-items-stretch">
    <!-- Tu sidebar existente... -->
  </div>

  <!-- Script para animaciones adicionales -->
  <script>
    $(document).ready(function() {
      // Efecto hover más suave para los enlaces
      $('.nav-link-modern').hover(
        function() {
          $(this).css('transform', 'translateY(-2px)');
        },
        function() {
          $(this).css('transform', 'translateY(0)');
        }
      );
      
      // Efecto scroll para el navbar
      $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
          $('.navbar-modern').css('padding', '0.5rem 1rem');
          $('.navbar-modern').css('background', 'rgba(44, 62, 80, 0.95)');
        } else {
          $('.navbar-modern').css('padding', '0.8rem 1rem');
          $('.navbar-modern').css('background', 'linear-gradient(135deg, #2c3e50 0%, #34495e 100%)');
        }
      });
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