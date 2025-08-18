<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap y DataTables -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  
  <!-- Fuentes y iconos -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  
  <!-- Scripts -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style>
    :root {
      --primary-color: #667eea;
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --secondary-color: #f093fb;
      --accent-color: #4facfe;
      --dark-bg: #1a1d29;
      --sidebar-bg: #242940;
      --card-bg: #ffffff;
      --text-primary: #2d3748;
      --text-secondary: #718096;
      --border-color: #e2e8f0;
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
      --border-radius: 12px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      color: var(--text-primary);
      line-height: 1.6;
    }

    /* Navbar moderno */
    .modern-navbar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: none;
      box-shadow: var(--shadow-sm);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1030;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .nav-link {
      font-weight: 500;
      color: var(--text-primary) !important;
      padding: 0.7rem 1.2rem !important;
      border-radius: 8px;
      margin: 0 0.2rem;
      transition: var(--transition);
      position: relative;
    }

    .nav-link:hover {
      background: rgba(102, 126, 234, 0.1);
      color: var(--primary-color) !important;
      transform: translateY(-1px);
    }

    .logo-container {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      padding: 8px;
      background: var(--primary-gradient);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Sidebar moderno */
    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: var(--sidebar-bg);
      color: white;
      transition: var(--transition);
      box-shadow: var(--shadow-lg);
      position: relative;
      overflow: hidden;
    }

    #sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(180deg, rgba(102, 126, 234, 0.1) 0%, transparent 50%);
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
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }

    #sidebarCollapse:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: rotate(180deg);
    }

    #sidebarCollapse::before {
      content: '\f0c9';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: white;
    }

    /* Usuario perfil */
    .user-profile {
      padding: 2rem;
      text-align: center;
      position: relative;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
      margin: 1rem;
      border-radius: var(--border-radius);
    }

    .user-avatar {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }

    .user-avatar img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid rgba(255, 255, 255, 0.2);
      transition: var(--transition);
    }

    .user-avatar:hover img {
      transform: scale(1.05);
      border-color: rgba(255, 255, 255, 0.4);
    }

    .camera-icon {
      position: absolute;
      bottom: 5px;
      right: 5px;
      background: var(--primary-color);
      color: white;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: var(--transition);
      font-size: 0.8rem;
    }

    .camera-icon:hover {
      background: var(--accent-color);
      transform: scale(1.1);
    }

    .user-name {
      font-size: 1.2rem;
      font-weight: 600;
      margin: 0;
      color: white;
    }

    /* Menu de navegación */
    .components {
      padding: 0 1rem;
    }

    .components li {
      margin: 0.3rem 0;
    }

    .components a {
      display: flex;
      align-items: center;
      padding: 1rem;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      border-radius: var(--border-radius);
      transition: var(--transition);
      font-weight: 500;
    }

    .components a:hover {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      text-decoration: none;
      transform: translateX(5px);
    }

    .components .active a {
      background: var(--primary-gradient);
      color: white;
      box-shadow: var(--shadow-sm);
    }

    .components i {
      width: 20px;
      margin-right: 1rem;
      text-align: center;
    }

    /* Contenido principal */
    #content {
      width: 100%;
      padding: 2rem;
      background: transparent;
      transition: var(--transition);
    }

    /* Elementos de formulario modernos */
    .form-control {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid var(--border-color);
      border-radius: 10px;
      padding: 0.75rem 1rem;
      font-weight: 500;
      transition: var(--transition);
    }

    .form-control:focus {
      background: white;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    /* Botones modernos */
    .btn {
      font-weight: 600;
      padding: 0.7rem 1.5rem;
      border-radius: 10px;
      border: none;
      transition: var(--transition);
      text-transform: none;
    }

    .btn-primary {
      background: var(--primary-gradient);
      box-shadow: var(--shadow-sm);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-lg);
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

    .loading img {
      width: 60px;
      height: 60px;
      margin-bottom: 1rem;
      border-radius: 50%;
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
        padding: 1rem;
      }
      
      .user-name {
        font-size: 0.9rem;
      }
      
      #content {
        padding: 1rem;
      }
    }

    /* Animaciones suaves */
    * {
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    /* Mejoras de accesibilidad */
    .nav-link:focus,
    .components a:focus,
    .btn:focus {
      outline: 2px solid var(--primary-color);
      outline-offset: 2px;
    }
  </style>
</head>

<body>
  <!-- Navbar moderno -->
  <nav class="navbar navbar-expand-lg modern-navbar">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <i class="fas fa-project-diagram me-2"></i>
        Administración de proyectos SR
      </a>
      
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-chart-bar me-1"></i>Reporte Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-users me-1"></i>Reporte Empleados
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-tasks me-1"></i>Proyecto y Tareas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="cargar();">
              <i class="fas fa-star me-1"></i>Proyectos Principales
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
    <!-- Sidebar moderno -->
    <nav id="sidebar">
      <div class="custom-menu">
        <button type="button" id="sidebarCollapse" class="btn"></button>
      </div>
      
      <!-- Perfil de usuario -->
      <div class="user-profile">
        <div class="user-avatar">
          <form action="#" method="post" enctype="multipart/form-data">
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' fill='%23667eea' viewBox='0 0 16 16'%3E%3Cpath d='M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z'/%3E%3C/svg%3E" 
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
          <a href="#" onclick="cargar();">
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
    <div id="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card" style="background: rgba(255,255,255,0.9); border: none; border-radius: var(--border-radius); box-shadow: var(--shadow-lg); padding: 2rem;">
              <h2 style="color: var(--text-primary); font-weight: 700; margin-bottom: 1rem;">
                <i class="fas fa-tachometer-alt me-2" style="color: var(--primary-color);"></i>
                Panel de Administración
              </h2>
              <p style="color: var(--text-secondary); margin-bottom: 2rem;">
                Bienvenido al sistema de administración de proyectos SR. Selecciona una opción del menú para comenzar.
              </p>
              
              <div class="row">
                <div class="col-md-3 mb-3">
                  <div class="card h-100" style="border: none; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: var(--border-radius);">
                    <div class="card-body text-center">
                      <i class="fas fa-users fa-2x mb-3"></i>
                      <h5>Clientes</h5>
                      <p class="small">Gestión de clientes</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
                  <div class="card h-100" style="border: none; background: linear-gradient(135deg, #f093fb, #f5576c); color: white; border-radius: var(--border-radius);">
                    <div class="card-body text-center">
                      <i class="fas fa-user-friends fa-2x mb-3"></i>
                      <h5>Empleados</h5>
                      <p class="small">Control de personal</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
                  <div class="card h-100" style="border: none; background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; border-radius: var(--border-radius);">
                    <div class="card-body text-center">
                      <i class="fas fa-project-diagram fa-2x mb-3"></i>
                      <h5>Proyectos</h5>
                      <p class="small">Administrar proyectos</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
                  <div class="card h-100" style="border: none; background: linear-gradient(135deg, #fa709a, #fee140); color: white; border-radius: var(--border-radius);">
                    <div class="card-body text-center">
                      <i class="fas fa-chart-line fa-2x mb-3"></i>
                      <h5>Reportes</h5>
                      <p class="small">Análisis y métricas</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

  <script>
    // Funcionalidad del sidebar
    $('#sidebarCollapse').on('click', function () {
      $('#sidebar').toggleClass('active');
    });

    // Funcionalidad de cambio de imagen
    document.getElementById('icono').addEventListener('click', function() {
      document.getElementById('archivo').click();
    });

    // Verificar soporte de File API
    if (window.File && window.FileReader && window.FileList && window.Blob) {
      document.getElementById('archivo').addEventListener('change', handleFileSelect, false);
    } else {
      alert('The File APIs are not fully supported in this browser.');
    }

    function handleFileSelect(evt) {
      var f = evt.target.files[0];
      var reader = new FileReader();
      
      reader.onload = (function(theFile) {
        return function(e) {
          var binaryData = e.target.result;
          var base64String = window.btoa(binaryData);
          $("#image").attr("src", "data:image/jpeg;base64," + base64String);
        };
      })(f);
      
      reader.readAsBinaryString(f);
      document.getElementById('subir').click();
    }

    // Función de carga con animación mejorada
    function cargar() {
      $('#content').html(`
        <div class="loading">
          <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Cargando...</span>
          </div>
          <p class="mt-3">Un momento, por favor...</p>
        </div>
      `);
    }

    // Animaciones suaves al hacer scroll
    $(document).ready(function() {
      $('.card').hover(
        function() {
          $(this).css('transform', 'translateY(-5px)');
        },
        function() {
          $(this).css('transform', 'translateY(0)');
        }
      );
    });
  </script>
</body>
</html>