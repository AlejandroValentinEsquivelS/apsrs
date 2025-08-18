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

    /* Tabla de datos */
    .table-dark {
      background: var(--bg-elevated);
      color: var(--text-primary);
    }

    .table-dark th {
      background: var(--bg-secondary);
      border-color: var(--border-color);
    }

    .table-dark td {
      border-color: var(--border-color);
    }

    .btn-success {
      background: var(--success-color);
      border: none;
    }

    .btn-info {
      background: var(--accent-color);
      border: none;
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
            <a class="nav-link" href="#" onclick="loadContent('clientes');">
              <i class="fas fa-chart-bar"></i>Reporte Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadContent('empleados');">
              <i class="fas fa-users"></i>Reporte Empleados
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadContent('proyectos');">
              <i class="fas fa-tasks"></i>Proyecto y Tareas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" onclick="loadContent('principales');">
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
          <a href="#" onclick="loadContent('clientes');">
            <i class="fas fa-handshake"></i>
            <span>Clientes</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="loadContent('empleados');">
            <i class="fas fa-user-friends"></i>
            <span>Empleados</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="loadContent('proyectos');">
            <i class="fas fa-project-diagram"></i>
            <span>Proyectos</span>
          </a>
        </li>
        <li>
          <a href="#" onclick="cerrarSesion();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
          </a>
        </li>
      </ul>
    </nav>

    <!-- Contenido principal -->
    <div id="content">
      <!-- El contenido se carga aquí dinámicamente -->
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

  <script>
    // Función mejorada para cargar contenido
    function loadContent(section) {
      // Mostrar loading
      showLoading();
      
      // Simular carga de contenido
      setTimeout(function() {
        let content = '';
        
        switch(section) {
          case 'clientes':
            content = getClientesContent();
            setActiveMenuItem(1);
            break;
          case 'empleados':
            content = getEmpleadosContent();
            setActiveMenuItem(2);
            break;
          case 'proyectos':
            content = getProyectosContent();
            setActiveMenuItem(3);
            break;
          case 'principales':
            content = getPrincipalesContent();
            break;
        }
        
        // Reemplazar completamente el contenido
        $('#content').html(content);
      }, 800);
    }

    // Función para mostrar loading
    function showLoading() {
      $('#content').html(`
        <div class="loading">
          <div class="spinner-border" role="status" style="width: 3rem; height: 3rem;">
            <span class="sr-only">Cargando...</span>
          </div>
          <p>Un momento, por favor...</p>
        </div>
      `);
    }

    // Contenido de clientes
    function getClientesContent() {
      return `
        <div class="dashboard-welcome">
          <h2 class="dashboard-title">
            <i class="fas fa-handshake"></i>
            Gestión de Clientes
          </h2>
          <p class="dashboard-subtitle">
            Administra y consulta la información de todos los clientes registrados en el sistema.
          </p>
          
          <div class="mb-3">
            <button class="btn btn-primary me-2">
              <i class="fas fa-plus"></i> Nuevo Cliente
            </button>
            <button class="btn btn-success">
              <i class="fas fa-download"></i> Exportar Excel
            </button>
          </div>
          
          <div class="table-responsive">
            <table class="table table-dark table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nombre</th>
                  <th>Empresa</th>
                  <th>Email</th>
                  <th>Teléfono</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Juan Pérez</td>
                  <td>Empresa ABC</td>
                  <td>juan@abc.com</td>
                  <td>+52 555 123 4567</td>
                  <td><span class="badge badge-success">Activo</span></td>
                  <td>
                    <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>María González</td>
                  <td>Tech Solutions</td>
                  <td>maria@tech.com</td>
                  <td>+52 555 987 6543</td>
                  <td><span class="badge badge-success">Activo</span></td>
                  <td>
                    <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button>
                  </td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Carlos Rodríguez</td>
                  <td>Innovate Corp</td>
                  <td>carlos@innovate.com</td>
                  <td>+52 555 456 7890</td>
                  <td><span class="badge badge-warning">Pendiente</span></td>
                  <td>
                    <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      `;
    }

    // Contenido de empleados
    function getEmpleadosContent() {
      return `
        <div class="dashboard-welcome">
          <h2 class="dashboard-title">
            <i class="fas fa-user-friends"></i>
            Gestión de Empleados
          </h2>
          <p class="dashboard-subtitle">
            Controla la información del personal de la empresa y sus asignaciones.
          </p>
          
          <div class="mb-3">
            <button class="btn btn-primary me-2">
              <i class="fas fa-plus"></i> Nuevo Empleado
            </button>
            <button class="btn btn-success">
              <i class="fas fa-download"></i> Exportar Excel
            </button>
          </div>
          
          <div class="table-responsive">
            <table class="table table-dark table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nombre</th>
                  <th>Ap. Paterno</th>
                  <th>Ap. Materno</th>
                  <th>Costo x Hora</th>
                  <th>Acciones</th>
                  <th>H/D Empleado</th>
                  <th>Detalles</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Empleado1</td>
                  <td>Paterno</td>
                  <td>Materno</td>
                  <td>100</td>
                  <td><button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button></td>
                  <td><span class="badge badge-success">Sí</span></td>
                  <td><button class="btn btn-sm btn-primary"><i class="fas fa-list"></i></button></td>
                </tr>
                <tr>
                  <td>4</td>
                  <td>Wendi Omeli</td>
                  <td>carrera</td>
                  <td>Yañes</td>
                  <td>287</td>
                  <td><button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button></td>
                  <td><span class="badge badge-success">Sí</span></td>
                  <td><button class="btn btn-sm btn-primary"><i class="fas fa-list"></i></button></td>
                </tr>
                <tr>
                  <td>5</td>
                  <td>norma</td>
                  <td>sanchez</td>
                  <td>sanchez</td>
                  <td>123</td>
                  <td><button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button></td>
                  <td><span class="badge badge-success">Sí</span></td>
                  <td><button class="btn btn-sm btn-primary"><i class="fas fa-list"></i></button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      `;
    }

    // Contenido de proyectos
    function getProyectosContent() {
      return `
        <div class="dashboard-welcome">
          <h2 class="dashboard-title">
            <i class="fas fa-project-diagram"></i>
            Gestión de Proyectos
          </h2>
          <p class="dashboard-subtitle">
            Administra todos los proyectos de la empresa y sus estados.
          </p>
          
          <div class="mb-3">
            <button class="btn btn-primary me-2">
              <i class="fas fa-plus"></i> Nuevo Proyecto
            </button>
            <button class="btn btn-success me-2">
              <i class="fas fa-download"></i> Exportar Excel
            </button>
            <button class="btn btn-warning">
              <i class="fas fa-chart-pie"></i> Estadísticas
            </button>
          </div>
          
          <div class="row mb-4">
            <div class="col-md-3">
              <div class="stat-card">
                <i class="fas fa-play text-primary"></i>
                <h5>En Progreso</h5>
                <p class="h3 text-primary">8</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="stat-card">
                <i class="fas fa-check text-success"></i>
                <h5>Completados</h5>
                <p class="h3 text-success">15</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="stat-card">
                <i class="fas fa-pause text-warning"></i>
                <h5>Pausados</h5>
                <p class="h3 text-warning">3</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="stat-card">
                <i class="fas fa-times text-danger"></i>
                <h5>Cancelados</h5>
                <p class="h3 text-danger">2</p>
              </div>
            </div>
          </div>
          
          <div class="table-responsive">
            <table class="table table-dark table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nombre del Proyecto</th>
                  <th>Cliente</th>
                  <th>Fecha Inicio</th>
                  <th>Fecha Fin</th>
                  <th>Estado</th>
                  <th>Progreso</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Sistema de Inventario</td>
                  <td>Empresa ABC</td>
                  <td>2024-01-15</td>
                  <td>2024-06-15</td>
                  <td><span class="badge badge-primary">En Progreso</span></td>
                  <td>
                    <div class="progress" style="height: 20px;">
                      <div class="progress-bar" role="progressbar" style="width: 75%">75%</div>
                    </div>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>App Móvil E-commerce</td>
                  <td>Tech Solutions</td>
                  <td>2024-02-01</td>
                  <td>2024-08-01</td>
                  <td><span class="badge badge-primary">En Progreso</span></td>
                  <td>
                    <div class="progress" style="height: 20px;">
                      <div class="progress-bar" role="progressbar" style="width: 45%">45%</div>
                    </div>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button>
                  </td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Sitio Web Corporativo</td>
                  <td>Innovate Corp</td>
                  <td>2024-01-01</td>
                  <td>2024-03-15</td>
                  <td><span class="badge badge-success">Completado</span></td>
                  <td>
                    <div class="progress" style="height: 20px;">
                      <div class="progress-bar bg-success" role="progressbar" style="width: 100%">100%</div>
                    </div>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      `;
    }

    // Contenido de proyectos principales
    function getPrincipalesContent() {
      return `
        <div class="dashboard-welcome">
          <h2 class="dashboard-title">
            <i class="fas fa-star"></i>
            Proyectos Principales
          </h2>
          <p class="dashboard-subtitle">
            Vista detallada de los proyectos más importantes y estratégicos de la empresa.
          </p>
          
          <div class="row">
            <div class="col-md-6 mb-4">
              <div class="stat-card" style="text-align: left;">
                <div class="d-flex align-items-center mb-3">
                  <i class="fas fa-crown text-warning me-3" style="font-size: 2rem;"></i>
                  <div>
                    <h5 class="mb-1">Proyecto Estrella 2024</h5>
                    <small class="text-muted">Sistema ERP Empresarial</small>
                  </div>
                </div>
                <div class="mb-2">
                  <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 85%">85% Completado</div>
                  </div>
                </div>
                <div class="row text-center">
                  <div class="col-4">
                    <small class="text-muted">Presupuesto</small>
                    <div class="h6 text-success">$150,000</div>
                  </div>
                  <div class="col-4">
                    <small class="text-muted">Empleados</small>
                    <div class="h6 text-primary">12</div>
                  </div>
                  <div class="col-4">
                    <small class="text-muted">Días Rest.</small>
                    <div class="h6 text-warning">45</div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-md-6 mb-4">
              <div class="stat-card" style="text-align: left;">
                <div class="d-flex align-items-center mb-3">
                  <i class="fas fa-rocket text-primary me-3" style="font-size: 2rem;"></i>
                  <div>
                    <h5 class="mb-1">Innovación Digital</h5>
                    <small class="text-muted">Plataforma IA</small>
                  </div>
                </div>
                <div class="mb-2">
                  <div class="progress" style="height: 25px;">
                    <div class="progress-bar" role="progressbar" style="width: 65%">65% Completado</div>
                  </div>
                </div>
                <div class="row text-center">
                  <div class="col-4">
                    <small class="text-muted">Presupuesto</small>
                    <div class="h6 text-success">$200,000</div>
                  </div>
                  <div class="col-4">
                    <small class="text-muted">Empleados</small>
                    <div class="h6 text-primary">8</div>
                  </div>
                  <div class="col-4">
                    <small class="text-muted">Días Rest.</small>
                    <div class="h6 text-warning">90</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="stat-card">
                <i class="fas fa-trophy text-warning"></i>
                <h5>Proyectos Principales</h5>
                <p class="h2 text-warning">5</p>
                <small class="text-muted">Total activos</small>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="stat-card">
                <i class="fas fa-dollar-sign text-success"></i>
                <h5>Inversión Total</h5>
                <p class="h2 text-success">$850K</p>
                <small class="text-muted">En proyectos principales</small>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="stat-card">
                <i class="fas fa-users text-info"></i>
                <h5>Personal Asignado</h5>
                <p class="h2 text-info">32</p>
                <small class="text-muted">Empleados dedicados</small>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    // Función para cargar el dashboard inicial
    function loadHome() {
      $('#content').html(`
        <div class="dashboard-welcome">
          <h2 class="dashboard-title">
            <i class="fas fa-tachometer-alt"></i>
            Panel de Administración
          </h2>
          <p class="dashboard-subtitle">
            Bienvenido al sistema de administración de proyectos SR. Selecciona una opción del menú para comenzar.
          </p>
          
          <div class="row">
            <div class="col-md-3 mb-4">
              <div class="stat-card card-clients" onclick="loadContent('clientes')" style="cursor: pointer;">
                <i class="fas fa-handshake"></i>
                <h5>Clientes</h5>
                <p>Gestión completa de clientes</p>
              </div>
            </div>
            <div class="col-md-3 mb-4">
              <div class="stat-card card-employees" onclick="loadContent('empleados')" style="cursor: pointer;">
                <i class="fas fa-user-friends"></i>
                <h5>Empleados</h5>
                <p>Control del personal</p>
              </div>
            </div>
            <div class="col-md-3 mb-4">
              <div class="stat-card card-projects" onclick="loadContent('proyectos')" style="cursor: pointer;">
                <i class="fas fa-project-diagram"></i>
                <h5>Proyectos</h5>
                <p>Administración de proyectos</p>
              </div>
            </div>
            <div class="col-md-3 mb-4">
              <div class="stat-card card-reports" onclick="loadContent('principales')" style="cursor: pointer;">
                <i class="fas fa-chart-line"></i>
                <h5>Reportes</h5>
                <p>Análisis y métricas</p>
              </div>
            </div>
          </div>

          <div class="row mt-4">
            <div class="col-md-8">
              <div class="stat-card" style="text-align: left; padding: 2rem;">
                <h5 style="margin-bottom: 1rem;">
                  <i class="fas fa-info-circle me-2" style="color: var(--accent-color);"></i>
                  Estado del Sistema
                </h5>
                <div class="row">
                  <div class="col-md-4">
                    <div class="mb-3">
                      <small class="text-muted">Proyectos Activos</small>
                      <div class="h4 text-success">12</div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-3">
                      <small class="text-muted">Total Empleados</small>
                      <div class="h4" style="color: var(--primary-color);">45</div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="mb-3">
                      <small class="text-muted">Clientes Activos</small>
                      <div class="h4" style="color: var(--warning-color);">28</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="stat-card">
                <i class="fas fa-clock" style="color: var(--primary-color);"></i>
                <h5>Última Actualización</h5>
                <p id="last-update">Hace unos momentos</p>
              </div>
            </div>
          </div>
        </div>
      `);
      
      // Actualizar estado activo del menú
      setActiveMenuItem(0);
    }

    // Función para actualizar el estado activo del menú
    function setActiveMenuItem(index) {
      $('.components li').removeClass('active');
      $('.components li').eq(index).addClass('active');
    }

    // Función para cerrar sesión
    function cerrarSesion() {
      if(confirm('¿Estás seguro de que deseas cerrar sesión?')) {
        alert('Sesión cerrada correctamente');
        // Aquí podrías redirigir a la página de login
      }
    }

    // Inicializar la aplicación
    $(document).ready(function() {
      // Cargar el dashboard inicial
      loadHome();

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

      // Navbar responsive toggle fix para Bootstrap 4
      $('.navbar-toggler').click(function() {
        $('#navbarContent').toggleClass('show');
      });

      // Cerrar navbar en móviles al hacer click en un enlace
      $('.navbar-nav .nav-link').click(function() {
        $('.navbar-collapse').removeClass('show');
      });

      // Actualizar timestamp cada minuto
      setInterval(function() {
        $('#last-update').text('Hace ' + Math.floor(Math.random() * 5 + 1) + ' minutos');
      }, 60000);
    });

    // Función para manejar la selección de archivos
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
  </script>
</body>
</html>="fas fa-list"></i></button></td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>valentin</td>
                  <td>esquivel</td>
                  <td>sanchez</td>
                  <td>250</td>
                  <td><button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button></td>
                  <td><span class="badge badge-success">Sí</span></td>
                  <td><button class="btn btn-sm btn-primary"><i class="fas fa-list"></i></button></td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Nayeli</td>
                  <td>Rosas</td>
                  <td>Yañes</td>
                  <td>321</td>
                  <td><button class="btn btn-sm btn-info"><i class="fas fa-edit"></i></button></td>
                  <td><span class="badge badge-success">Sí</span></td>
                  <td><button class="btn btn-sm btn-primary"><i class