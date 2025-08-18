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
    /* Todos tus estilos CSS actuales */
    :root {
      --primary-color: #6366f1;
      /* Mantén todo tu CSS actual aquí */
    }
    /* ... resto de tus estilos ... */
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
            <a class="nav-link" href="{{ url('/clientes') }}">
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

      <!-- Menú de navegación -->
      <ul class="list-unstyled components mb-5">
        <li class="{{ request()->is('homeAdmin') ? 'active' : '' }}">
          <a href="{{ url('/homeAdmin') }}">
            <i class="fa fa-home"></i>
            <span>Home</span>
          </a>
        </li>
        <li class="{{ request()->is('clientes') ? 'active' : '' }}">
          <a href="{{ url('/clientes') }}">
            <i class="fa fa-suitcase"></i>
            <span>Clientes</span>
          </a>
        </li>
        <li class="{{ request()->is('empleados') ? 'active' : '' }}">
          <a href="{{ url('/empleados') }}">
            <i class="fa fa-user-circle"></i>
            <span>Empleados</span>
          </a>
        </li>
        <li class="{{ request()->is('proyectos') ? 'active' : '' }}">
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
      <div class="fade-in">
        @yield('content')
      </div>
    </main>
  </div>

  <!-- Scripts comunes -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

  <script>
    $(document).ready(function() {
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

      // DataTables inicialización
      $('.datatable').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/1.10.22/i18n/Spanish.json'
        }
      });
    });
  </script>

  @stack('scripts')
</body>
</html>