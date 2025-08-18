<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style>
    :root {
      --primary-cream: #c7a193;
      --dark-charcoal: #242424;
      --warm-brown: #756059;
      --medium-gray: #8c8c8c;
      --light-gray: #848484;
      --deep-brown: #4a3832;
      --dark-gray: #3b3c3b;
      --neutral-gray: #545453;
      --cool-gray: #4c4b4c;
      --accent-red: #945c54;
      --white: #ffffff;
      --cream-light: #f5f2f0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, var(--cream-light) 0%, #f8f6f4 100%);
      color: var(--dark-charcoal);
      overflow-x: hidden;
    }

    /* Header moderno con glassmorphism */
    .modern-header {
      background: rgba(36, 36, 36, 0.9);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(199, 161, 147, 0.2);
      padding: 1rem 0;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      animation: slideDown 0.8s ease-out;
    }

    @keyframes slideDown {
      from { transform: translateY(-100%); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 2rem;
    }

    .logo-section {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .logo-section img {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      transition: all 0.3s ease;
    }

    .logo-section img:hover {
      transform: scale(1.1) rotate(5deg);
    }

    .brand-title {
      color: var(--primary-cream);
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: -0.5px;
    }

    .header-nav {
      display: flex;
      gap: 1rem;
      align-items: center;
    }

    .nav-pill {
      padding: 0.5rem 1.2rem;
      background: rgba(199, 161, 147, 0.1);
      border: 1px solid rgba(199, 161, 147, 0.2);
      border-radius: 25px;
      color: var(--white);
      text-decoration: none;
      font-weight: 500;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }

    .nav-pill:hover {
      background: var(--primary-cream);
      color: var(--dark-charcoal);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(199, 161, 147, 0.3);
      text-decoration: none;
    }

    .mobile-toggle {
      display: none;
      background: none;
      border: none;
      color: var(--white);
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* Sidebar moderno */
    .modern-sidebar {
      position: fixed;
      left: 0;
      top: 80px;
      width: 280px;
      height: calc(100vh - 80px);
      background: rgba(36, 36, 36, 0.95);
      backdrop-filter: blur(20px);
      border-right: 1px solid rgba(199, 161, 147, 0.2);
      transform: translateX(0);
      transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      z-index: 900;
      overflow-y: auto;
      animation: slideInLeft 0.8s ease-out 0.2s both;
    }

    @keyframes slideInLeft {
      from { transform: translateX(-100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .modern-sidebar.collapsed {
      transform: translateX(-100%);
    }

    /* Perfil de usuario */
    .user-profile {
      padding: 2rem;
      text-align: center;
      border-bottom: 1px solid rgba(199, 161, 147, 0.1);
      animation: fadeInUp 1s ease-out 0.5s both;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .user-avatar-container {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }

    .user-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 3px solid var(--primary-cream);
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .user-avatar:hover {
      transform: scale(1.05);
      border-color: var(--accent-red);
      box-shadow: 0 12px 35px rgba(148, 92, 84, 0.4);
    }

    .upload-btn {
      position: absolute;
      bottom: -5px;
      right: -5px;
      width: 35px;
      height: 35px;
      background: var(--primary-cream);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .upload-btn:hover {
      background: var(--accent-red);
      transform: scale(1.1) rotate(15deg);
    }

    .upload-btn i {
      color: var(--white);
      font-size: 14px;
    }

    .fileInput {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    .user-name {
      color: var(--primary-cream);
      font-size: 1.2rem;
      font-weight: 600;
      margin: 0;
    }

    /* Navegación del sidebar */
    .sidebar-nav {
      padding: 1rem 0;
    }

    .nav-item {
      margin: 0.25rem 1rem;
      animation: slideInLeft 0.6s ease-out both;
    }

    .nav-item:nth-child(1) { animation-delay: 0.6s; }
    .nav-item:nth-child(2) { animation-delay: 0.7s; }
    .nav-item:nth-child(3) { animation-delay: 0.8s; }
    .nav-item:nth-child(4) { animation-delay: 0.9s; }
    .nav-item:nth-child(5) { animation-delay: 1s; }

    .nav-link-modern {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      border-radius: 12px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      margin-bottom: 0.5rem;
    }

    .nav-link-modern::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 4px;
      background: var(--primary-cream);
      transform: scaleY(0);
      transition: transform 0.3s ease;
    }

    .nav-link-modern:hover,
    .nav-link-modern.active {
      background: rgba(199, 161, 147, 0.15);
      color: var(--white);
      transform: translateX(8px);
      text-decoration: none;
    }

    .nav-link-modern:hover::before,
    .nav-link-modern.active::before {
      transform: scaleY(1);
    }

    .nav-icon {
      width: 20px;
      margin-right: 1rem;
      font-size: 1.1rem;
      text-align: center;
      transition: all 0.3s ease;
    }

    .nav-link-modern:hover .nav-icon {
      color: var(--primary-cream);
      transform: scale(1.2);
    }

    /* Contenido principal */
    .main-content {
      margin-left: 280px;
      margin-top: 80px;
      padding: 2rem;
      min-height: calc(100vh - 80px);
      transition: all 0.4s ease;
      animation: fadeInRight 0.8s ease-out 0.4s both;
    }

    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .main-content.expanded {
      margin-left: 0;
    }

    /* Loading mejorado */
    .loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 400px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(199, 161, 147, 0.2);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.02); opacity: 0.9; }
    }

    .loading img {
      width: 80px;
      height: 80px;
      margin-bottom: 1.5rem;
      animation: spin 2s linear infinite;
    }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .loading-text {
      color: var(--warm-brown);
      font-size: 1.1rem;
      font-weight: 500;
    }

    /* Formularios */
    .form-control {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid rgba(199, 161, 147, 0.2);
      border-radius: 12px;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .form-control:focus {
      background: var(--white);
      border-color: var(--primary-cream);
      box-shadow: 0 0 0 0.2rem rgba(199, 161, 147, 0.25);
      transform: translateY(-1px);
    }

    /* Botones */
    .btn-primary {
      background: linear-gradient(135deg, var(--primary-cream), var(--accent-red));
      border: none;
      border-radius: 12px;
      padding: 0.75rem 2rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(199, 161, 147, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(199, 161, 147, 0.4);
    }

    /* Toggle sidebar button */
    .sidebar-toggle {
      position: fixed;
      top: 95px;
      left: 295px;
      z-index: 1001;
      background: var(--primary-cream);
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      color: var(--white);
      font-size: 1.2rem;
    }

    .sidebar-toggle:hover {
      background: var(--accent-red);
      transform: scale(1.1);
    }

    .sidebar-toggle.moved {
      left: 15px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .mobile-toggle {
        display: block;
      }

      .header-nav {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--dark-charcoal);
        flex-direction: column;
        padding: 1rem;
        border-top: 1px solid rgba(199, 161, 147, 0.2);
      }

      .header-nav.active {
        display: flex;
      }

      .modern-sidebar {
        transform: translateX(-100%);
      }

      .modern-sidebar.active {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
      }

      .sidebar-toggle {
        left: 15px;
        top: 95px;
      }

      .brand-title {
        font-size: 1.2rem;
      }
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(199, 161, 147, 0.1);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary-cream);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--accent-red);
    }

    /* Efectos de partículas de fondo */
    .main-content::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="0.5" fill="%23c7a193" opacity="0.05"/><circle cx="80" cy="40" r="0.3" fill="%23756059" opacity="0.03"/><circle cx="40" cy="80" r="0.4" fill="%23945c54" opacity="0.04"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
      pointer-events: none;
      z-index: -1;
    }
  </style>
</head>

<body>
  <!-- Header moderno -->
  <header class="modern-header">
    <div class="header-content">
      <div class="logo-section">
        <img src="{{asset('/images/sr-negras.png')}}" alt="SR Logo">
        <h1 class="brand-title">SR Admin</h1>
      </div>
      
      <nav class="header-nav" id="headerNav">
        <a href="{{ url('/reporteClientes') }}" class="nav-pill" onclick="cargar();">
          <i class="fas fa-chart-line"></i> Reporte Clientes
        </a>
        <a href="{{ url('/reporteEmpleados/0') }}" class="nav-pill" onclick="cargar();">
          <i class="fas fa-users"></i> Reporte Empleados
        </a>
        <a href="{{ url('/reporteProyectosTareas') }}" class="nav-pill" onclick="cargar();">
          <i class="fas fa-tasks"></i> Proyectos y Tareas
        </a>
        <a href="{{ url('/proyectoEstrella') }}" class="nav-pill" onclick="cargar();">
          <i class="fas fa-star"></i> Proyectos Principales
        </a>
      </nav>

      <button class="mobile-toggle" onclick="toggleMobileNav()">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </header>

  <!-- Sidebar moderno -->
  <aside class="modern-sidebar" id="sidebar">
    <div class="user-profile">
      <div class="user-avatar-container">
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
          <img class="user-avatar" src="{{$url}}" id="image" alt="Avatar">
          <input type="hidden" id="nombreImagen" name="nombreImagen" value="{{$imagen}}">
          <div class="upload-btn">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required>
            <i class="fas fa-camera"></i>
          </div>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
      </div>
      <h3 class="user-name">{{$usuario->usuario}}</h3>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-item">
        <a href="{{ url('/homeAdmin') }}" class="nav-link-modern active" onclick="cargar();">
          <i class="fas fa-home nav-icon"></i>
          Dashboard
        </a>
      </div>
      <div class="nav-item">
        <a href="{{ url('/') }}" class="nav-link-modern" onclick="cargar();">
          <i class="fas fa-briefcase nav-icon"></i>
          Clientes
        </a>
      </div>
      <div class="nav-item">
        <a href="{{ url('/empleados') }}" class="nav-link-modern" onclick="cargar();">
          <i class="fas fa-user-friends nav-icon"></i>
          Empleados
        </a>
      </div>
      <div class="nav-item">
        <a href="{{ url('/proyectos') }}" class="nav-link-modern" onclick="cargar();">
          <i class="fas fa-project-diagram nav-icon"></i>
          Proyectos
        </a>
      </div>
      <div class="nav-item">
        <a href="{{ route('loginOut') }}" class="nav-link-modern" onclick="cargar();">
          <i class="fas fa-sign-out-alt nav-icon"></i>
          Cerrar Sesión
        </a>
      </div>
    </nav>
  </aside>

  <!-- Toggle button -->
  <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
    <i class="fas fa-chevron-left"></i>
  </button>

  <!-- Contenido principal -->
  <main class="main-content" id="content">
    <!-- Tu contenido se carga aquí -->
  </main>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="{{asset('/js/popper.js')}}"></script>
  <script src="{{asset('/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('/js/main.js')}}"></script>

  <script>
    // Toggle sidebar
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const content = document.getElementById('content');
      const toggle = document.getElementById('sidebarToggle');
      const icon = toggle.querySelector('i');
      
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('expanded');
      toggle.classList.toggle('moved');
      
      if (sidebar.classList.contains('collapsed')) {
        icon.className = 'fas fa-chevron-right';
      } else {
        icon.className = 'fas fa-chevron-left';
      }
    }

    // Toggle mobile navigation
    function toggleMobileNav() {
      const nav = document.getElementById('headerNav');
      nav.classList.toggle('active');
    }

    // File upload functionality
    document.getElementById('arquivo').addEventListener('change', handleFileSelect, false);

    function handleFileSelect(evt) {
      const f = evt.target.files[0];
      if (!f) return;

      const reader = new FileReader();
      reader.onload = function(e) {
        const binaryData = e.target.result;
        const base64String = window.btoa(binaryData);
        $("#image").attr("src", "data:image/jpeg;base64," + base64String);
        document.getElementById('subir').click();
      };
      reader.readAsBinaryString(f);
    }

    // Loading function
    function cargar() {
      $('#content').html(`
        <div class="loading">
          <img src="{{asset('/images/cargar.gif')}}" alt="Loading">
          <div class="loading-text">Cargando información...</div>
        </div>
      `);
    }

    // Active navigation
    $(document).ready(function() {
      const currentPath = window.location.pathname;
      $('.nav-link-modern').removeClass('active');
      $('.nav-link-modern').each(function() {
        const href = $(this).attr('href');
        if (href && currentPath.includes(href.split('/').pop())) {
          $(this).addClass('active');
        }
      });

      // Close mobile nav on link click
      $('.nav-pill').click(function() {
        $('#headerNav').removeClass('active');
      });
    });

    // Responsive sidebar
    $(window).resize(function() {
      if ($(window).width() > 768) {
        $('#headerNav').removeClass('active');
      }
    });
  </script>
</body>
</html>