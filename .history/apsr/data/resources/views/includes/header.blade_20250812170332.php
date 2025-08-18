<!DOCTYPE html>
<html>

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
    }

    .nav-link:hover {
      background: rgba(99, 102, 241, 0.15);
      color: var(--primary-light) !important;
      transform: translateY(-1px);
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

    /* Sidebar oscuro premium */
    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: var(--bg-secondary);
      color: var(--text-primary);
      transition: var(--transition);
      box-shadow: var(--shadow-xl);
      position: relative;
      border-right: 1px solid var(--border-color);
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

    /* Contenido principal */
    #content {
      width: 100%;
      padding: 2rem;
      background: var(--bg-primary);
      transition: var(--transition);
      min-height: calc(100vh - 80px);
    }

    /* Dashboard inicial */
    .dashboard-welcome {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius-lg);
      box-shadow: var(--shadow-lg);
      padding: 2.5rem;
      margin-bottom: 2rem;
    }

    .dashboard-title {
      color: var(--text-primary);
      font-weight: 700;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
    }

    .dashboard-title i {
      color: var(--primary-color);
      margin-right: 0.7rem;
      font-size: 1.8rem;
    }

    .dashboard-subtitle {
      color: var(--text-secondary);
      margin-bottom: 2.5rem;
      font-size: 1.1rem;
    }

    /* Cards de estadísticas */
    .stat-card {
      background: var(--bg-elevated);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius);
      padding: 1.8rem;
      text-align: center;
      transition: var(--transition);
      height: 100%;
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-xl);
      border-color: var(--border-light);
    }

    .stat-card i {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      opacity: 0.9;
    }

    .stat-card h5 {
      color: var(--text-primary);
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .stat-card p {
      color: var(--text-muted);
      font-size: 0.9rem;
      margin: 0;
    }

    .card-clients i { color: var(--primary-color); }
    .card-employees i { color: var(--success-color); }
    .card-projects i { color: var(--accent-color); }
    .card-reports i { color: var(--warning-color); }

    /* Elementos de formulario */
    .form-control {
      background: var(--bg-elevated);
      border: 2px solid var(--border-color);
      border-radius: 10px;
      padding: 0.75rem 1rem;
      font-weight: 500;
      transition: var(--transition);
      color: var(--text-primary);
    }

    .form-control:focus {
      background: var(--bg-elevated);
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
      color: var(--text-primary);
    }

    .form-control::placeholder {
      color: var(--text-muted);
    }

    /* Botones */
    .btn {
      font-weight: 600;
      padding: 0.7rem 1.5rem;
      border-radius: 10px;
      border: none;
      transition: var(--transition);
      text-transform: none;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      box-shadow: var(--shadow-sm);
      color: white;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
      background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
    }

    /* Input de archivo invisible */
    .fileInput {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    /* Loading animation */
    .loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 60vh;
      color: var(--text-secondary);
      font-weight: 500;
    }

    .loading .spinner-border {
      color: var(--primary-color);
    }

    .loading p {
      margin-top: 1rem;
      color: var(--text-muted);
    }

    /* Responsive */
    @media (max-width: 768px) {
      #sidebar {
        min-width: 80px;
        max-width: 80px;
      }
      
      .components span {
        display: none;
      }
      
      .user-profile {
        padding: 1.5rem 1rem;
      }
      
      .user-name {
        font-size: 1rem;
      }
      
      #content {
        padding: 1rem;
      }

      .dashboard-welcome {
        padding: 1.5rem;
      }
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
    .components a:focus,
    .btn:focus {
      outline: 2px solid var(--primary-color);
      outline-offset: 2px;
    }

    /* Animaciones suaves */
    * {
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    .wrapper {
      min-height: 100vh;
    }
  </style>
</head>

<body>
  <!-- Navbar oscuro -->
  <nav class="navbar navbar-expand-lg dark-navbar">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <i class="fas fa-project-diagram"></i>
        Administración de proyectos SR
      </a>
      
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent" style="border-color: var(--border-color);">
        <i class="fas fa-bars" style="color: var(--text-secondary);"></i>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-chart-bar"></i>Reporte Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-users"></i>Reporte Empleados
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-tasks"></i>Proyecto y Tareas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-star"></i>Proyectos Principales
            </a>
          </li>
        </ul>
        
        <div class="logo-container ms-3">
          <i class="fas fa-building text-white"></i>
        </div>
      </div>
    </div>
  </nav>

  <div class="wrapper d-flex align-items-stretch">
    <!-- Sidebar oscuro -->
    <nav id="sidebar">
      <div class="custom-menu">
        <button type="button" id="sidebarCollapse" class="btn"></button>
      </div>
      
      <!-- Perfil de usuario -->
      <div class="user-profile">
        <div class="user-avatar">
          <form action="#" method="post" enctype="multipart/form-data">
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='85' height='85' fill='%236366f1' viewBox='0 0 16 16'%3E%3Cpath d='M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z'/%3E%3C/svg%3E" 
                 alt="Avatar" id="image">
            
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="avatar.png">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required>
            <div class="camera-icon" id="icono">
              <i class="fas fa-camera"></i>
            </div>
            <button type="submit" id="subir" style="display: none;"></button>
          </form>
        </div>
        <h1 class="user-name">Admin Usuario</h1>
      </div>

      <!-- Menú de navegación -->
      <ul class="list-unstyled components">
        <li class="active">
          <a href="#" onclick="loadHome();">
            <i class="fas fa-home"></i>
            <span>Home</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="cargar();">
            <i class="fas fa-handshake"></i>
            <span>Clientes</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="cargar();">
            <i class="fas fa-user-friends"></i>
            <span>Empleados</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="cargar();">
            <i class="fas fa-project-diagram"></i>
            <span>Proyectos</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="cargar();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
          </a>
        </li>
      </ul>
    </nav>

    <!-- Contenido principal -->
    
  </div>
  <div id="content" class="p-4 p-md-5 pt-5">
  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

  <script>
    // Función de carga con animación mejorada
    function cargar() {
      $('#content').html(`
        <div class="loading">
          <div class="spinner-border" role="status" style="width: 3rem; height: 3rem;">
            <span class="sr-only">Cargando...</span>
          </div>
          <p>Un momento, por favor...</p>
        </div>
      `);
    }

    // Función para actualizar el estado activo del menú
    function setActiveMenuItem(index) {
      $('.components li').removeClass('active');
      $('.components li').eq(index).addClass('active');
    }

    // Animaciones suaves al hacer hover en las cards
    $(document).ready(function() {
      $('.stat-card').hover(
        function() {
          $(this).css('transform', 'translateY(-5px)');
        },
        function() {
          $(this).css('transform', 'translateY(0)');
        }
      );

      // Actualizar timestamp cada minuto
      setInterval(function() {
        $('#last-update').text('Hace ' + Math.floor(Math.random() * 5 + 1) + ' minutos');
      }, 60000);

      // Efecto de typing en el título
      let title = "Panel de Administración";
      let index = 0;
      
      function typeEffect() {
        if (index < title.length) {
          $('.dashboard-title').text(title.substring(0, index + 1));
          index++;
          setTimeout(typeEffect, 100);
        }
      }
      
      // Iniciar efecto después de un pequeño delay
      setTimeout(typeEffect, 500);
    });

    // Manejar clicks en las cards del dashboard
    $(document).on('click', '.card-clients', function() {
      cargar();
      setTimeout(function() {
        // Simular carga de contenido de clientes
        $('#content').html(`
          <div class="dashboard-welcome">
            <h2 class="dashboard-title">
              <i class="fas fa-handshake"></i>
              Gestión de Clientes
            </h2>
            <p class="dashboard-subtitle">
              Administra y consulta la información de todos los clientes.
            </p>
            <div class="stat-card">
              <p>Contenido de clientes cargado correctamente...</p>
            </div>
          </div>
        `);
        setActiveMenuItem(1);
      }, 1500);
    });

    $(document).on('click', '.card-employees', function() {
      cargar();
      setTimeout(function() {
        $('#content').html(`
          <div class="dashboard-welcome">
            <h2 class="dashboard-title">
              <i class="fas fa-user-friends"></i>
              Gestión de Empleados
            </h2>
            <p class="dashboard-subtitle">
              Controla la información del personal de la empresa.
            </p>
            <div class="stat-card">
              <p>Contenido de empleados cargado correctamente...</p>
            </div>
          </div>
        `);
        setActiveMenuItem(2);
      }, 1500);
    });

    $(document).on('click', '.card-projects', function() {
      cargar();
      setTimeout(function() {
        $('#content').html(`
          <div class="dashboard-welcome">
            <h2 class="dashboard-title">
              <i class="fas fa-project-diagram"></i>
              Gestión de Proyectos
            </h2>
            <p class="dashboard-subtitle">
              Administra todos los proyectos de la empresa.
            </p>
            <div class="stat-card">
              <p>Contenido de proyectos cargado correctamente...</p>
            </div>
          </div>
        `);
        setActiveMenuItem(3);
      }, 1500);
    });

    $(document).on('click', '.card-reports', function() {
      cargar();
      setTimeout(function() {
        $('#content').html(`
          <div class="dashboard-welcome">
            <h2 class="dashboard-title">
              <i class="fas fa-chart-line"></i>
              Reportes y Análisis
            </h2>
            <p class="dashboard-subtitle">
              Consulta estadísticas y métricas del sistema.
            </p>
            <div class="stat-card">
              <p>Contenido de reportes cargado correctamente...</p>
            </div>
          </div>
        `);
      }, 1500);
    });

    // Navbar responsive toggle fix para Bootstrap 4
    $('.navbar-toggler').click(function() {
      $('#navbarContent').toggleClass('show');
    });

    // Cerrar navbar en móviles al hacer click en un enlace
    $('.navbar-nav .nav-link').click(function() {
      $('.navbar-collapse').removeClass('show');
    });
  </script>
  <!-- Page Content  -->


    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script src="{{asset('/js/popper.js')}}"></script>
    <script src="{{asset('/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/js/main.js')}}"></script>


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
    }

    .nav-link:hover {
      background: rgba(99, 102, 241, 0.15);
      color: var(--primary-light) !important;
      transform: translateY(-1px);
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

    /* Wrapper principal */
    .wrapper {
      display: flex;
      min-height: calc(100vh - 80px);
      width: 100%;
      align-items: stretch;
    }

    /* Sidebar oscuro premium */
    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: var(--bg-secondary);
      color: var(--text-primary);
      transition: var(--transition);
      box-shadow: var(--shadow-xl);
      position: relative;
      border-right: 1px solid var(--border-color);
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

    /* Contenido principal */
    #content {
      flex: 1;
      padding: 2rem;
      background: var(--bg-primary);
      transition: var(--transition);
      min-height: calc(100vh - 80px);
    }

    /* Dashboard inicial */
    .dashboard-welcome {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius-lg);
      box-shadow: var(--shadow-lg);
      padding: 2.5rem;
      margin-bottom: 2rem;
      position: relative;
      overflow: hidden;
    }

    .dashboard-welcome::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(99, 102, 241, 0.03), transparent);
      animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
      0% { transform: translateX(-100%) translateY(-100%) rotate(30deg); }
      100% { transform: translateX(100%) translateY(100%) rotate(30deg); }
    }

    .dashboard-title {
      color: var(--text-primary);
      font-weight: 700;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      position: relative;
      z-index: 2;
    }

    .dashboard-title i {
      color: var(--primary-color);
      margin-right: 0.7rem;
      font-size: 1.8rem;
    }

    .dashboard-subtitle {
      color: var(--text-secondary);
      margin-bottom: 2.5rem;
      font-size: 1.1rem;
      position: relative;
      z-index: 2;
    }

    .welcome-stats {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
      position: relative;
      z-index: 2;
    }

    .welcome-stat {
      text-align: center;
    }

    .welcome-stat h3 {
      color: var(--primary-color);
      font-weight: 700;
      margin: 0;
    }

    .welcome-stat small {
      color: var(--text-muted);
      font-size: 0.85rem;
    }

    /* Cards de estadísticas */
    .stat-card {
      background: var(--bg-elevated);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius);
      padding: 1.8rem;
      text-align: center;
      transition: var(--transition);
      height: 100%;
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-xl);
      border-color: var(--border-light);
    }

    .stat-card i {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      opacity: 0.9;
    }

    .stat-card h5 {
      color: var(--text-primary);
      font-weight: 700;
      margin-bottom: 0.5rem;
      font-size: 2rem;
    }

    .stat-card p {
      color: var(--text-muted);
      font-size: 0.9rem;
      margin: 0;
      font-weight: 500;
    }

    .card-clients i { color: var(--primary-color); }
    .card-employees i { color: var(--success-color); }
    .card-projects i { color: var(--accent-color); }
    .card-reports i { color: var(--warning-color); }

    /* Loading animation */
    .loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 60vh;
      color: var(--text-secondary);
      font-weight: 500;
    }

    .loading .spinner-border {
      color: var(--primary-color);
      width: 3rem;
      height: 3rem;
    }

    .loading p {
      margin-top: 1rem;
      color: var(--text-muted);
      font-size: 1.1rem;
    }

    /* Content sections */
    .content-section {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: var(--border-radius-lg);
      box-shadow: var(--shadow-lg);
      padding: 2rem;
      margin-bottom: 2rem;
    }

    .content-section h3 {
      color: var(--text-primary);
      font-weight: 600;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
    }

    .content-section h3 i {
      margin-right: 0.7rem;
      color: var(--primary-color);
    }

    /* Formularios y elementos */
    .form-control {
      background: var(--bg-elevated);
      border: 2px solid var(--border-color);
      border-radius: 10px;
      padding: 0.75rem 1rem;
      font-weight: 500;
      transition: var(--transition);
      color: var(--text-primary);
    }

    .form-control:focus {
      background: var(--bg-elevated);
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
      color: var(--text-primary);
    }

    .form-control::placeholder {
      color: var(--text-muted);
    }

    /* Botones */
    .btn {
      font-weight: 600;
      padding: 0.7rem 1.5rem;
      border-radius: 10px;
      border: none;
      transition: var(--transition);
      text-transform: none;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      box-shadow: var(--shadow-sm);
      color: white;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
      background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
      color: white;
    }

    /* Input de archivo invisible */
    .fileInput {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    /* Responsive */
    @media (max-width: 768px) {
      #sidebar {
        min-width: 80px;
        max-width: 80px;
      }
      
      .components span {
        display: none;
      }
      
      .user-profile {
        padding: 1.5rem 1rem;
      }
      
      .user-name {
        display: none;
      }
      
      #content {
        padding: 1rem;
      }

      .dashboard-welcome {
        padding: 1.5rem;
      }

      .welcome-stats {
        flex-direction: column;
        text-align: center;
      }

      .stat-card {
        margin-bottom: 1rem;
      }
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
    .components a:focus,
    .btn:focus {
      outline: 2px solid var(--primary-color);
      outline-offset: 2px;
    }

    /* Animaciones suaves */
    * {
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    /* DataTables dark theme */
    .dataTables_wrapper {
      color: var(--text-primary);
    }

    .table-dark {
      background-color: var(--bg-card);
      color: var(--text-primary);
    }

    .table-dark th,
    .table-dark td {
      border-color: var(--border-color);
    }

    /* Fade in animation */
    .fade-in {
      animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <!-- Navbar oscuro -->
  <nav class="navbar navbar-expand-lg dark-navbar">
    <div class="container-fluid">
      <a class="navbar-brand" href="#" onclick="loadHome();">
        <i class="fas fa-project-diagram"></i>
        Administración de proyectos SR
      </a>
      
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent" style="border-color: var(--border-color);">
        <i class="fas fa-bars" style="color: var(--text-secondary);"></i>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadClients();">
              <i class="fas fa-chart-bar"></i>Reporte Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadEmployees();">
              <i class="fas fa-users"></i>Reporte Empleados
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadProjects();">
              <i class="fas fa-tasks"></i>Proyecto y Tareas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadReports();">
              <i class="fas fa-star"></i>Proyectos Principales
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
      <ul class="list-unstyled components">
        <li class="active">
          <a href="#" onclick="loadHome();">
            <i class="fas fa-home"></i>
            <span>Home</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="loadClients();">
            <i class="fas fa-handshake"></i>
            <span>Clientes</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="loadEmployees();">
            <i class="fas fa-user-friends"></i>
            <span>Empleados</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="loadProjects();">
            <i class="fas fa-project-diagram"></i>
            <span>Proyectos</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="logout();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
          </a>
        </li>
      </ul>
    </nav>

    <!-- Contenido principal -->
    <div id="content" class="p-4 p-md-5 pt-5">
      <!-- Dashboard inicial -->
      <div class="dashboard-welcome fade-in">
        <h2 class="dashboard-title">
          <i class="fas fa-tachometer-alt"></i>
          <span id="titleText">Panel de Administración</span>
        </h2>
        <p class="dashboard-subtitle">
          Bienvenido al sistema de gestión de proyectos SR. Desde aquí puedes administrar clientes, empleados y proyectos.
        </p>
        
        <div class="welcome-stats">
          <div class="welcome-stat">
            <h3>12:45 PM</h3>
            <small>Hora Actual</small>
          </div>
          <div class="welcome-stat">
            <h3 id="currentDate">15 Agosto 2024</h3>
            <small>Fecha de Hoy</small>
          </div>
          <div class="welcome-stat">
            <h3 id="lastUpdate">Hace 5 minutos</h3>
            <small>Última Actualización</small>
          </div>
        </div>
      </div>

      <!-- Cards de estadísticas -->
      <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="stat-card card-clients fade-in" onclick="loadClients();">
            <i class="fas fa-handshake"></i>
            <h5>156</h5>
            <p>Clientes Activos</p>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="stat-card card-employees fade-in" onclick="loadEmployees();">
            <i class="fas fa-user-friends"></i>
            <h5>48</h5>
            <p>Empleados</p>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="stat-card card-projects fade-in" onclick="loadProjects();">
            <i class="fas fa-project-diagram"></i>
            <h5>23</h5>
            <p>Proyectos Activos</p>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="stat-card card-reports fade-in" onclick="loadReports();">
            <i class="fas fa-chart-line"></i>
            <h5>8</h5>
            <p>Reportes Generados</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

  <script>
    // Variables globales
    let currentSection = 'home';
    
    // Función de inicialización
    $(document).ready(function() {
      initializeApp();
      updateDateTime();
      setInterval(updateDateTime, 1000); // Actualizar cada segundo
      
      // Actualizar timestamp cada minuto
      setInterval(function() {
        $('#lastUpdate').text('Hace ' + Math.floor(Math.random() * 5 + 1) + ' minutos');
      }, 60000);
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

      // Navbar responsive toggle fix
      $('.navbar-toggler').click(function() {
        $('#navbarContent').toggleClass('show');
      });

      // Cerrar navbar en móviles
      $('.navbar-nav .nav-link').click(function() {
        $('.navbar-collapse').removeClass('show');
      });
    }

    function updateDateTime() {
      const now = new Date();
      const time = now.toLocaleTimeString('es-ES', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: true
      });
      const date = now.toLocaleDateString('es-ES', { 
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });
      
      $('.welcome-stat h3').first().text(time);
      $('#currentDate').text(date);
    }

    // Función de carga con animación
    function showLoading() {
      $('#content').html(`
        <div class="loading">
          <div class="spinner-border" role="status">
            <span class="sr-only">Cargando...</span>
          </div>
          <p>Un momento, por favor...</p>
        </div>
      `);
    }

    // Función para actualizar el estado activo del menú
    function setActiveMenuItem(index) {
      $('.components li').removeClass('active');
      $('.components li').eq(index).addClass('active');
    }

    // Función para cargar el home/dashboard
    function loadHome() {
      currentSection = 'home';
      setActiveMenuItem(0);
      
      showLoading();
      setTimeout(function() {
        $('#content').html(`
          <div class="dashboard-welcome fade-in">
            <h2 class="dashboard-title">
              <i class="fas fa-tachometer-alt"></i>
              <span id="titleText">Panel de Administración</span>
            </h2>
            <p class="dashboard-subtitle">
              Bienvenido al sistema de gestión de proyectos SR. Desde aquí puedes administrar clientes, empleados y proyectos.
            </p>
            
            <div class="welcome-stats">
              <div class="welcome-stat">
                <h3>12:45 PM</h3>
                <small>Hora Actual</small>
              </div>
              <div class="welcome-stat">
                <h3 id="currentDate">15 Agosto 2024</h3>
                <small>Fecha de Hoy</small>
              </div>
              <div class="welcome-stat">
                <h3 id="lastUpdate">Hace 5 minutos</h3>
                <small>Última Actualización</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
              <div class="stat-card card-clients fade-in" onclick="loadClients();">
                <i class="fas fa-handshake"></i>
                <h5>156</h5>
                <p>Clientes Activos</p>
              </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
              <div class="stat-card card-employees fade-in" onclick="loadEmployees();">
                <i class="fas fa-user-friends"></i>
                <h5>48</h5>
                <p>Empleados</p>
              </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
              <div class="stat-card card-projects fade-in" onclick="loadProjects();">
                <i class="fas fa-project-diagram"></i>
                <h5>23</h5>
                <p>Proyectos Activos</p>
              </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
              <div class="stat-card card-reports fade-in" onclick="loadReports();">
                <i class="fas fa-chart-line"></i>
                <h5>8</h5>
                <p>Reportes Generados</p>
              </div>
            </div>
          </div>
        `);
        updateDateTime();
      }, 800);
    }

    // Función para cargar sección de clientes
    function loadClients() {
      currentSection = 'clients';
      setActiveMenuItem(1);
      
      showLoading();
      setTimeout(function() {
        $('#content').html(`
          <div class="content-section fade-in">
            <h3>
              <i class="fas fa-handshake"></i>
              Gestión de Clientes
            </h3>
            <p class="text-muted mb-4">
              Administra y consulta la información de todos los clientes registrados en el sistema.
            </p>
            
            <div class="row mb-4">
              <div class="col-md-6">
                <button class="btn btn-primary" onclick="addClient();">
                  <i class="fas fa-plus"></i> Nuevo Cliente
                </button>
              </div>
              <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Buscar clientes..." id="searchClients">
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-dark table-striped" id="clientsTable">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>001</td>
                    <td>Empresa ABC S.A.</td>
                    <td>contacto@empresaabc.com</td>
                    <td>+52 55 1234 5678</td>
                    <td><span class="badge badge-success">Activo</span></td>
                    <td>
                      <button class="btn btn-sm btn-primary" onclick="editClient(1);">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" onclick="deleteClient(1);">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>002</td>
                    <td>Tech Solutions Ltd.</td>
                    <td>info@techsolutions.com</td>
                    <td>+52 55 9876 5432</td>
                    <td><span class="badge badge-success">Activo</span></td>
                    <td>
                      <button class="btn btn-sm btn-primary" onclick="editClient(2);">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" onclick="deleteClient(2);">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>003</td>
                    <td>Innovate Corp.</td>
                    <td>hello@innovatecorp.com</td>
                    <td>+52 55 5555 0000</td>
                    <td><span class="badge badge-warning">Pendiente</span></td>
                    <td>
                      <button class="btn btn-sm btn-primary" onclick="editClient(3);">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" onclick="deleteClient(3);">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        `);
        
        // Inicializar DataTable
        setTimeout(() => {
          $('#clientsTable').DataTable({
            language: {
              url: '//cdn.datatables.net/plug-ins/1.10.22/i18n/Spanish.json'
            },
            pageLength: 10,
            responsive: true
          });
        }, 100);
      }, 800);
    }

    // Función para cargar sección de empleados
    function loadEmployees() {
      currentSection = 'employees';
      setActiveMenuItem(2);
      
      showLoading();
      setTimeout(function() {
        $('#content').html(`
          <div class="content-section fade-in">
            <h3>
              <i class="fas fa-user-friends"></i>
              Gestión de Empleados
            </h3>
            <p class="text-muted mb-4">
              Controla la información del personal de la empresa y sus asignaciones.
            </p>
            
            <div class="row mb-4">
              <div class="col-md-6">
                <button class="btn btn-primary" onclick="addEmployee();">
                  <i class="fas fa-user-plus"></i> Nuevo Empleado
                </button>
              </div>
              <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Buscar empleados..." id="searchEmployees">
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-dark table-striped" id="employeesTable">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Departamento</th>
                    <th>Cargo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>E001</td>
                    <td>Juan Pérez García</td>
                    <td>juan.perez@empresa.com</td>
                    <td>Desarrollo</td>
                    <td>Senior Developer</td>
                    <td><span class="badge badge-success">Activo</span></td>
                    <td>
                      <button class="btn btn-sm btn-primary" onclick="editEmployee(1);">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" onclick="deleteEmployee(1);">
                        <i class="fas fa-user-minus"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>E002</td>
                    <td>María López Ruiz</td>
                    <td>maria.lopez@empresa.com</td>
                    <td>Diseño</td>
                    <td>UI/UX Designer</td>
                    <td><span class="badge badge-success">Activo</span></td>
                    <td>
                      <button class="btn btn-sm btn-primary" onclick="editEmployee(2);">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" onclick="deleteEmployee(2);">
                        <i class="fas fa-user-minus"></i>
                      </button>
                    </td>
                  </tr>
                  <tr>
                    <td>E003</td>
                    <td>Carlos Mendoza</td>
                    <td>carlos.mendoza@empresa.com</td>
                    <td>Gestión</td>
                    <td>Project Manager</td>
                    <td><span class="badge badge-warning">Vacaciones</span></td>
                    <td>
                      <button class="btn btn-sm btn-primary" onclick="editEmployee(3);">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" onclick="deleteEmployee(3);">
                        <i class="fas fa-user-minus"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        `);
        
        // Inicializar DataTable
        setTimeout(() => {
          $('#employeesTable').DataTable({
            language: {
              url: '//cdn.datatables.net/plug-ins/1.10.22/i18n/Spanish.json'
            },
            pageLength: 10,
            responsive: true
          });
        }, 100);
      }, 800);
    }

    // Función para cargar sección de proyectos
    function loadProjects() {
      currentSection = 'projects';
      setActiveMenuItem(3);
      
      showLoading();
      setTimeout(function() {
        $('#content').html(`
          <div class="content-section fade-in">
            <h3>
              <i class="fas fa-project-diagram"></i>
              Gestión de Proyectos
            </h3>
            <p class="text-muted mb-4">
              Administra todos los proyectos de la empresa y su progreso.
            </p>
            
            <div class="row mb-4">
              <div class="col-md-6">
                <button class="btn btn-primary" onclick="addProject();">
                  <i class="fas fa-plus"></i> Nuevo Proyecto
                </button>
              </div>
              <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Buscar proyectos..." id="searchProjects">
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="card bg-dark text-light">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-laptop-code text-primary"></i> Sistema de Inventario</h6>
                    <span class="badge badge-success">En Progreso</span>
                  </div>
                  <div class="card-body">
                    <p class="card-text">Desarrollo de sistema web para control de inventario.</p>
                    <div class="progress mb-3" style="height: 8px;">
                      <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <small class="text-muted">75% completado</small>
                    <div class="mt-3">
                      <button class="btn btn-sm btn-outline-primary" onclick="viewProject(1);">Ver Detalles</button>
                      <button class="btn btn-sm btn-outline-secondary" onclick="editProject(1);">Editar</button>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="col-md-4 mb-3">
                <div class="card bg-dark text-light">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-mobile-alt text-success"></i> App Móvil</h6>
                    <span class="badge badge-warning">Planificación</span>
                  </div>
                  <div class="card-body">
                    <p class="card-text">Aplicación móvil para gestión de tareas.</p>
                    <div class="progress mb-3" style="height: 8px;">
                      <div class="progress-bar bg-warning" style="width: 25%"></div>
                    </div>
                    <small class="text-muted">25% completado</small>
                    <div class="mt-3">
                      <button class="btn btn-sm btn-outline-primary" onclick="viewProject(2);">Ver Detalles</button>
                      <button class="btn btn-sm btn-outline-secondary" onclick="editProject(2);">Editar</button>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="col-md-4 mb-3">
                <div class="card bg-dark text-light">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-chart-line text-info"></i> Dashboard Analytics</h6>
                    <span class="badge badge-info">Finalizado</span>
                  </div>
                  <div class="card-body">
                    <p class="card-text">Panel de análisis y métricas empresariales.</p>
                    <div class="progress mb-3" style="height: 8px;">
                      <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <small class="text-muted">100% completado</small>
                    <div class="mt-3">
                      <button class="btn btn-sm btn-outline-primary" onclick="viewProject(3);">Ver Detalles</button>
                      <button class="btn btn-sm btn-outline-secondary" onclick="editProject(3);">Editar</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `);
      }, 800);
    }

    // Función para cargar sección de reportes
    function loadReports() {
      currentSection = 'reports';
      
      showLoading();
      setTimeout(function() {
        $('#content').html(`
          <div class="content-section fade-in">
            <h3>
              <i class="fas fa-chart-line"></i>
              Reportes y Análisis
            </h3>
            <p class="text-muted mb-4">
              Consulta estadísticas y métricas del sistema para toma de decisiones.
            </p>
            
            <div class="row mb-4">
              <div class="col-md-3">
                <div class="stat-card">
                  <i class="fas fa-dollar-sign text-success"></i>
                  <h5>$125,340</h5>
                  <p>Ingresos Este Mes</p>
                </div>
              </div>
              <div class="col-md-3">
                <div class="stat-card">
                  <i class="fas fa-clock text-warning"></i>
                  <h5>2,140</h5>
                  <p>Horas Trabajadas</p>
                </div>
              </div>
              <div class="col-md-3">
                <div class="stat-card">
                  <i class="fas fa-check-circle text-success"></i>
                  <h5>18</h5>
                  <p>Proyectos Completados</p>
                </div>
              </div>
              <div class="col-md-3">
                <div class="stat-card">
                  <i class="fas fa-star text-warning"></i>
                  <h5>4.8/5</h5>
                  <p>Satisfacción Cliente</p>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-8">
                <div class="content-section">
                  <h5><i class="fas fa-chart-bar text-primary"></i> Rendimiento Mensual</h5>
                  <canvas id="monthlyChart" width="400" height="200"></canvas>
                </div>
              </div>
              <div class="col-md-4">
                <div class="content-section">
                  <h5><i class="fas fa-pie-chart text-info"></i> Distribución de Proyectos</h5>
                  <canvas id="projectsChart" width="300" height="300"></canvas>
                </div>
              </div>
            </div>
          </div>
        `);
        
        // Inicializar gráficos después de un delay
        setTimeout(() => {
          initializeCharts();
        }, 200);
      }, 800);
    }

    // Función para inicializar gráficos
    function initializeCharts() {
      // Gráfico de barras mensual
      const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
      new Chart(monthlyCtx, {
        type: 'bar',
        data: {
          labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
          datasets: [{
            label: 'Ingresos ($)',
            data: [85000, 92000, 78000, 105000, 118000, 125000],
            backgroundColor: 'rgba(99, 102, 241, 0.6)',
            borderColor: 'rgba(99, 102, 241, 1)',
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          scales: {
            y: {
              beginAtZero: true,
              ticks: { color: '#cbd5e1' },
              grid: { color: 'rgba(51, 65, 85, 0.3)' }
            },
            x: {
              ticks: { color: '#cbd5e1' },
              grid: { color: 'rgba(51, 65, 85, 0.3)' }
            }
          },
          plugins: {
            legend: {
              labels: { color: '#cbd5e1' }
            }
          }
        }
      });

      // Gráfico circular de proyectos
      const projectsCtx = document.getElementById('projectsChart').getContext('2d');
      new Chart(projectsCtx, {
        type: 'doughnut',
        data: {
          labels: ['Completados', 'En Progreso', 'Planificación'],
          datasets: [{
            data: [18, 12, 8],
            backgroundColor: [
              'rgba(16, 185, 129, 0.8)',
              'rgba(99, 102, 241, 0.8)',
              'rgba(245, 158, 11, 0.8)'
            ],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              labels: { color: '#cbd5e1' }
            }
          }
        }
      });
    }

    // Funciones adicionales para interacciones
    function addClient() {
      swal("Nueva Funcionalidad", "Aquí se abriría el formulario para agregar un nuevo cliente", "info");
    }

    function editClient(id) {
      swal("Editar Cliente", `Editando cliente con ID: ${id}`, "info");
    }

    function deleteClient(id) {
      swal({
        title: "¿Estás seguro?",
        text: "Una vez eliminado, no podrás recuperar este cliente",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          swal("¡Eliminado!", "El cliente ha sido eliminado correctamente", "success");
        }
      });
    }

    function addEmployee() {
      swal("Nueva Funcionalidad", "Aquí se abriría el formulario para agregar un nuevo empleado", "info");
    }

    function editEmployee(id) {
      swal("Editar Empleado", `Editando empleado con ID: ${id}`, "info");
    }

    function deleteEmployee(id) {
      swal({
        title: "¿Estás seguro?",
        text: "Una vez eliminado, no podrás recuperar este empleado",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      }).then((willDelete) => {
        if (willDelete) {
          swal("¡Eliminado!", "El empleado ha sido eliminado correctamente", "success");
        }
      });
    }

    function addProject() {
      swal("Nueva Funcionalidad", "Aquí se abriría el formulario para agregar un nuevo proyecto", "info");
    }

    function viewProject(id) {
      swal("Ver Proyecto", `Mostrando detalles del proyecto ID: ${id}`, "info");
    }

    function editProject(id) {
      swal("Editar Proyecto", `Editando proyecto con ID: ${id}`, "info");
    }

    function logout() {
      swal({
        title: "Cerrar Sesión",
        text: "¿Estás seguro de que quieres cerrar sesión?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      }).then((willLogout) => {
        if (willLogout) {
          swal("¡Hasta luego!", "Sesión cerrada correctamente", "success").then(() => {
            // Aquí puedes redirigir a la página de login
            location.reload();
          });
        }
      });
    }

    // Funciones de utilidad
    function cargar() {
      showLoading();
      setTimeout(() => {
        swal("Información", "Esta funcionalidad está en desarrollo", "info");
        loadHome();
      }, 1000);
    }
  </script>
</body>
</html>