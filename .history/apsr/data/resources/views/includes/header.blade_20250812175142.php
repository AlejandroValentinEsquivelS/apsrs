<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap y DataTables -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  
  <!-- Fuentes y iconos -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  
  <!-- Scripts -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style>
    :root {
      --primary-color: #6366f1;
      --primary-light: #818cf8;
      --primary-dark: #4338ca;
      --accent-color: #06b6d4;
      --accent-light: #22d3ee;
      --success-color: #10b981;
      --warning-color: #f59e0b;
      --danger-color: #ef4444;
      
      /* Dark theme colors */
      --bg-primary: #0f0f23;
      --bg-secondary: #16213e;
      --bg-tertiary: #1e293b;
      --bg-card: #1e2a3a;
      --bg-elevated: #2a3441;
      
      --text-primary: #f8fafc;
      --text-secondary: #cbd5e1;
      --text-muted: #64748b;
      
      --border-color: #334155;
      --border-light: #475569;
      
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.3);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.4);
      --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.5);
      --shadow-xl: 0 25px 50px rgba(0, 0, 0, 0.6);
      
      --border-radius: 12px;
      --border-radius-lg: 16px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-primary);
      color: var(--text-primary);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* Navbar oscuro y elegante */
    .dark-navbar {
      background: rgba(30, 41, 59, 0.95);
      backdrop-filter: blur(20px);
      border: none;
      border-bottom: 1px solid var(--border-color);
      box-shadow: var(--shadow-md);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1030;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
      color: var(--text-primary) !important;
      display: flex;
      align-items: center;
      text-decoration: none;
    }

    .navbar-brand i {
      color: var(--primary-color);
      margin-right: 0.5rem;
      font-size: 1.6rem;
    }

    .nav-link {
      font-weight: 500;
      color: var(--text-secondary) !important;
      padding: 0.7rem 1.2rem !important;
      border-radius: 10px;
      margin: 0 0.2rem;
      transition: var(--transition);
      position: relative;
      text-decoration: none;
    }

    .nav-link:hover {
      background: rgba(99, 102, 241, 0.15);
      color: var(--primary-light) !important;
      transform: translateY(-1px);
      text-decoration: none;
    }

    .nav-link i {
      margin-right: 0.5rem;
      opacity: 0.8;
    }

    .logo-container {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: var(--shadow-sm);
    }

.wrapper {
  display: flex;
  flex-direction: row;
  align-items: stretch;
}


#sidebar {
  flex-shrink: 0;
}




    /* Sidebar oscuro premium */
    #sidebar {
      min-width: 280px;
      max-width: 280px;
      width: 280px;
      background: var(--bg-secondary);
      color: var(--text-primary);
      transition: var(--transition);
      box-shadow: var(--shadow-xl);
      position: relative;
      border-right: 1px solid var(--border-color);
      flex-shrink: 0;
      height: calc(100vh - 80px);
      overflow-y: auto;
    }

    #sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 200px;
      background: linear-gradient(180deg, rgba(99, 102, 241, 0.08) 0%, transparent 100%);
      pointer-events: none;
    }

    #sidebar.active {
      min-width: 80px;
      max-width: 80px;
      width: 80px;
    }

    #sidebar.active .user-profile h1,
    #sidebar.active .components span {
      display: none;
    }

    #sidebar.active .user-profile {
      text-align: center;
      padding: 1rem;
    }

    #sidebar.active .user-avatar img {
      width: 50px;
      height: 50px;
    }

    .custom-menu {
      position: absolute;
      top: 20px;
      right: 20px;
      z-index: 999;
    }

    #sidebarCollapse {
      background: rgba(99, 102, 241, 0.2);
      border: 1px solid rgba(99, 102, 241, 0.3);
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
      color: var(--primary-light);
    }

    #sidebarCollapse:hover {
      background: rgba(99, 102, 241, 0.3);
      transform: rotate(180deg);
      box-shadow: var(--shadow-sm);
    }

    #sidebarCollapse::before {
      content: '\f0c9';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
    }

    /* Usuario perfil */
    .user-profile {
      padding: 2.5rem 2rem;
      text-align: center;
      position: relative;
      background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(6, 182, 212, 0.1) 100%);
      margin: 1rem;
      border-radius: var(--border-radius-lg);
      border: 1px solid var(--border-color);
    }

    .user-avatar {
      position: relative;
      display: inline-block;
      margin-bottom: 1.5rem;
    }

    .user-avatar img {
      width: 85px;
      height: 85px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid var(--primary-color);
      transition: var(--transition);
      box-shadow: var(--shadow-md);
    }

    .user-avatar:hover img {
      transform: scale(1.05);
      box-shadow: var(--shadow-lg);
    }

    .camera-icon {
      position: absolute;
      bottom: 5px;
      right: 5px;
      background: var(--primary-color);
      color: white;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: var(--transition);
      font-size: 0.85rem;
      box-shadow: var(--shadow-sm);
    }

    .camera-icon:hover {
      background: var(--primary-light);
      transform: scale(1.1);
      box-shadow: var(--shadow-md);
    }

    .user-name {
      font-size: 1.3rem;
      font-weight: 600;
      margin: 0;
      color: var(--text-primary);
    }

    /* Menu de navegación */
    .components {
      padding: 1rem;
    }

    .components li {
      margin: 0.4rem 0;
    }

    .components a {
      display: flex;
      align-items: center;
      padding: 1rem 1.2rem;
      color: var(--text-secondary);
      text-decoration: none;
      border-radius: var(--border-radius);
      transition: var(--transition);
      font-weight: 500;
      border: 1px solid transparent;
    }

    .components a:hover {
      background: rgba(99, 102, 241, 0.15);
      color: var(--text-primary);
      text-decoration: none;
      transform: translateX(5px);
      border-color: rgba(99, 102, 241, 0.2);
    }

    .components .active a {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      color: white;
      box-shadow: var(--shadow-md);
      border-color: var(--primary-light);
    }

    .components i {
      width: 20px;
      margin-right: 1rem;
      text-align: center;
      font-size: 1rem;
    }

    #content {
  flex: 1;
  padding: 2rem;
  background: var(--bg-primary);
  transition: var(--transition);
  min-height: calc(100vh - 80px);
  overflow-y: auto;
  width: auto; /* ← así flex maneja el tamaño */
}


    /* Loading overlay */
    .loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(15, 15, 35, 0.95);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      backdrop-filter: blur(5px);
    }

    .loading-content {
      text-align: center;
      color: var(--text-primary);
    }

    .loading-spinner {
      width: 50px;
      height: 50px;
      border: 4px solid var(--border-color);
      border-top: 4px solid var(--primary-color);
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 1rem;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .wrapper {
        flex-direction: column;
      }
      
      #sidebar {
        min-width: 100%;
        max-width: 100%;
        width: 100%;
        height: auto;
        position: relative;
      }
      
      #sidebar.active {
        min-width: 100%;
        max-width: 100%;
        width: 100%;
      }
      
      .components span {
        display: inline;
      }
      
      .user-profile {
        padding: 1.5rem 1rem;
      }
      
      .user-name {
        display: block;
      }
      
      #content {
        padding: 1rem;
        width: 100%;
      }
    }

    @media (min-width: 769px) and (max-width: 992px) {
      #sidebar {
        min-width: 250px;
        max-width: 250px;
        width: 250px;
      }
      
      #content {
        width: calc(100% - 250px);
      }
    }

    /* Input de archivo invisible */
    .fileInput {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-secondary);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border-color);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--border-light);
    }

    /* Mejoras de accesibilidad */
    .nav-link:focus,
    .components a:focus {
      outline: 2px solid var(--primary-color);
      outline-offset: 2px;
    }

    /* Animaciones suaves */
    * {
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
  </style>
</head>

<body>
  <!-- Loading overlay -->
  <div class="loading-overlay" id="loadingOverlay">
    <div class="loading-content">
      <div class="loading-spinner"></div>
      <p>Cargando...</p>
    </div>
  </div>

  <!-- Navbar oscuro -->
  <nav class="navbar navbar-expand-lg dark-navbar">
    <div class="container-fluid">
      <!-- Usando la sintaxis de Laravel para la ruta -->
      <a class="navbar-brand" href="{{ url('/homeAdmin') }}">
        <i class="fas fa-project-diagram"></i>
        Administración de proyectos SR
      </a>
      
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent" style="border-color: var(--border-color);">
        <i class="fas fa-bars" style="color: var(--text-secondary);"></i>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/') }}">
              <i class="fas fa-handshake"></i>Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/empleados') }}">
              <i class="fas fa-users"></i>Empleados
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('/proyectos') }}">
              <i class="fas fa-tasks"></i>Proyectos
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('loginOut') }}">
              <i class="fas fa-sign-out-alt"></i>Cerrar Sesión
            </a>
          </li>
        </ul>
        
        <div class="logo-container ml-3">
          <i class="fas fa-building text-white"></i>
        </div>
      </div>
    </div>
  </nav>

  <div class="wrapper">
    <!-- Sidebar oscuro -->
    <nav id="sidebar">
      <div class="custom-menu">
        <button type="button" id="sidebarCollapse" class="btn"></button>
      </div>
      
      <!-- Perfil de usuario -->
      <div class="user-profile">
        <div class="user-avatar">
          <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='85' height='85' fill='%236366f1' viewBox='0 0 16 16'%3E%3Cpath d='M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z'/%3E%3C/svg%3E" 
               alt="Avatar" id="userAvatar">
          
          <input type="file" class="fileInput" accept="image/*" id="avatarInput">
          <div class="camera-icon" id="cameraIcon">
            <i class="fas fa-camera"></i>
          </div>
        </div>
        <h1 class="user-name">Admin Usuario</h1>
      </div>

      <!-- Menú de navegación con rutas de Laravel -->
      <ul class="list-unstyled components mb-5">
        <li class="active">
          <a href="{{ url('/homeAdmin') }}">
            <i class="fa fa-home"></i>
            <span>Home</span>
          </a>
        </li>
        <li>
          <a href="{{ url('/') }}">
            <i class="fa fa-suitcase"></i>
            <span>Clientes</span>
          </a>
        </li>
        <li>
          <a href="{{ url('/empleados') }}">
            <i class="fa fa-user-circle"></i>
            <span>Empleados</span>
          </a>
        </li>
        <li>
          <a href="{{ url('/proyectos') }}">
            <i class="fa fa-gears"></i>
            <span>Proyectos</span>
          </a>
        </li>
        <li>
          <a href="{{ route('loginOut') }}">
            <i class="fa fa-sign-out"></i>
            <span>Cerrar Sesión</span>
          </a>
        </li>
      </ul>
    </nav>

    <!-- Contenido principal -->
    <main id="content">
      <!-- Aquí va el contenido específico de cada página -->
      <!-- Este contenido será diferente en cada vista de Laravel -->
      <div class="fade-in">
        <!-- El contenido específico se incluirá aquí desde las vistas de Laravel -->
        @yield('content')
      </div>
    </main>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

  <script>
    // Función de inicialización
    $(document).ready(function() {
      initializeApp();
    });

    function initializeApp() {
      // Toggle del sidebar
      $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
      });

      // Manejo de upload de imagen
      $('#avatarInput').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            $('#userAvatar').attr('src', e.target.result);
            swal("¡Éxito!", "Avatar actualizado correctamente", "success");
          };
          reader.readAsDataURL(file);
        }
      });

      // Click en icono de cámara
      $('#cameraIcon').on('click', function() {
        $('#avatarInput').click();
      });

      // Navbar responsive toggle
      $('.navbar-toggler').click(function() {
        $('#navbarContent').toggleClass('show');
      });

      // Cerrar navbar en móviles al hacer click en un enlace
      $('.navbar-nav .nav-link').click(function() {
        $('.navbar-collapse').removeClass('show');
      });

      // Función de carga para enlaces (opcional)
      $('a').not('[href^="http"]').not('[href^="mailto"]').not('[href^="tel"]').on('click', function(e) {
        // Solo mostrar loading si no es un enlace externo
        if ($(this).attr('href') !== '#') {
          showLoading();
        }
      });

      // Marcar elemento activo en el menú basado en la URL actual
      setActiveMenuBasedOnURL();
    }

    // Función para mostrar el overlay de carga
    function showLoading() {
      $('#loadingOverlay').css('display', 'flex');
    }

    // Función para ocultar el overlay de carga
    function hideLoading() {
      $('#loadingOverlay').hide();
    }

    // Función para establecer el elemento activo del menú basado en la URL
    function setActiveMenuBasedOnURL() {
      const currentPath = window.location.pathname;
      
      // Remover clase active de todos los elementos
      $('.components li').removeClass('active');
      
      // Encontrar y activar el elemento correspondiente
      $('.components a').each(function() {
        const href = $(this).attr('href');
        if (href && currentPath.includes(href.split('/').pop())) {
          $(this).parent('li').addClass('active');
        }
      });
      
      // Si ningún elemento coincide, activar Home
      if (!$('.components li').hasClass('active')) {
        $('.components li').first().addClass('active');
      }
    }

    // Función para manejar la carga de páginas (mantener compatibilidad)
    function cargar() {
      showLoading();
      // El navegador manejará la navegación real
    }

    // Ocultar loading cuando la página termine de cargar
    window.addEventListener('load', function() {
      hideLoading();
    });

    // También ocultar loading después de un tiempo límite
    setTimeout(function() {
      hideLoading();
    }, 3000);
  </script>

  <!-- Scripts adicionales específicos de cada vista -->
  @stack('scripts')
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