<nav class="navbar navbar-expand-lg navbar-light bg-light modern-nav">
  <a class="navbar-brand modern-brand" href="#">
    <span class="brand-highlight">Administración de proyectos SR</span>
  </a>
  <button class="navbar-toggler modern-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto modern-nav-links">
      <li class="nav-item">
        <a class="nav-link modern-link" href="{{ url('/reporteClientes') }}" onclick="cargar();">Reporte Clientes</a>
      </li>
      <li class="nav-item">
        <a class="nav-link modern-link" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">Reporte Empleados</a>
      </li>
      <li class="nav-item">
        <a class="nav-link modern-link" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">Proyecto y Tareas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link modern-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">Proyectos Principales</a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0 modern-logo">
      <img src="{{asset('/images/sr-negras.png')}}" />
    </div>
  </div>
</nav>

<style>
  /* Estilos modernizados pero conservando la estructura original */
  .modern-nav {
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    padding: 0.8rem 1rem;
    background-color: #fff !important;
  }
  
  .modern-brand {
    font-weight: 600;
    color: #333 !important;
    position: relative;
    transition: all 0.3s ease;
  }
  
  .brand-highlight {
    position: relative;
  }
  
  .brand-highlight:after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, #3498db, #2ecc71);
    transform: scaleX(0);
    transform-origin: right;
    transition: transform 0.3s ease;
  }
  
  .modern-brand:hover .brand-highlight:after {
    transform: scaleX(1);
    transform-origin: left;
  }
  
  .modern-nav-links .nav-item {
    margin: 0 5px;
  }
  
  .modern-link {
    color: #555 !important;
    font-weight: 500;
    position: relative;
    padding: 0.5rem 1rem !important;
    transition: all 0.3s ease;
  }
  
  .modern-link:before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #3498db, #2ecc71);
    transition: width 0.3s ease;
  }
  
  .modern-link:hover {
    color: #222 !important;
  }
  
  .modern-link:hover:before {
    width: 100%;
  }
  
  .modern-logo img {
    width: 66px;
    height: 66px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  
  .modern-logo img:hover {
    transform: rotate(5deg) scale(1.05);
  }
  
  .modern-toggler {
    border: none;
    padding: 0.5rem;
  }
  
  .modern-toggler:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.3);
  }
  
  /* Efecto al hacer scroll */
  .modern-nav.scrolled {
    padding: 0.5rem 1rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  }
</style>

<script>
  // Añadir efecto al hacer scroll
  document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.modern-nav');
    
    window.addEventListener('scroll', function() {
      if (window.scrollY > 10) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
    
    // Efecto hover para los enlaces
    const links = document.querySelectorAll('.modern-link');
    links.forEach(link => {
      link.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
      });
      link.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
      });
    });
  });
</script>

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