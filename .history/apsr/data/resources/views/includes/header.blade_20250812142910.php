<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administración de proyectos SR</title>
  
  <!-- CSS Dependencies -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="icon" href="https://via.placeholder.com/32x32/c7a193/ffffff?text=SR" type="image/png" /> 
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  
  <!-- JavaScript Dependencies -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      --primary: #c7a193;
      --dark: #242424;
      --accent: #756059;
      --light-gray: #8c8c8c;
      --medium-gray: #848484;
      --brown: #4a3832;
      --dark-brown: #3b3c3b;
      --charcoal: #545453;
      --darker-gray: #4c4b4c;
      --rust: #945c54;
      --white: #ffffff;
      --shadow: rgba(36, 36, 36, 0.15);
      --shadow-light: rgba(199, 161, 147, 0.2);
    }

    * {
      transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 50%, #dee2e6 100%);
      position: relative;
      overflow-x: hidden;
      margin: 0;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 80%, rgba(199, 161, 147, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(117, 96, 89, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(148, 92, 84, 0.05) 0%, transparent 50%);
      pointer-events: none;
      z-index: -1;
    }

    /* Navbar Elegante */
    .navbar {
      background: linear-gradient(135deg, var(--dark) 0%, var(--charcoal) 100%) !important;
      backdrop-filter: blur(15px);
      box-shadow: 0 8px 32px var(--shadow);
      border-bottom: 1px solid rgba(199, 161, 147, 0.3);
      padding: 1rem 2rem;
      position: relative;
      z-index: 1000;
    }

    .navbar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c7a193' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: var(--primary) !important;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
      position: relative;
      overflow: hidden;
    }

    .navbar-brand::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(199, 161, 147, 0.3), transparent);
      transition: left 0.8s;
    }

    .navbar-brand:hover::before {
      left: 100%;
    }

    .navbar-nav .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      margin: 0 0.5rem;
      padding: 0.75rem 1.5rem !important;
      border-radius: 25px;
      position: relative;
      overflow: hidden;
    }

    .navbar-nav .nav-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, var(--primary), var(--rust));
      opacity: 0;
      transform: scale(0);
      border-radius: 25px;
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .navbar-nav .nav-link:hover::before {
      opacity: 0.2;
      transform: scale(1);
    }

    .navbar-nav .nav-link:hover {
      color: var(--white) !important;
      transform: translateY(-3px);
      text-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    .form-inline img {
      border-radius: 50%;
      border: 3px solid var(--primary);
      box-shadow: 0 4px 20px var(--shadow);
      transition: all 0.4s ease;
      animation: pulse 2s infinite;
    }

    .form-inline img:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 8px 30px var(--shadow-light);
    }

    @keyframes pulse {
      0% { box-shadow: 0 4px 20px var(--shadow); }
      50% { box-shadow: 0 4px 30px var(--shadow-light); }
      100% { box-shadow: 0 4px 20px var(--shadow); }
    }

    /* Wrapper */
    .wrapper {
      position: relative;
    }

    /* Sidebar Elegante */
    #sidebar {
      min-width: 250px;
      max-width: 250px;
      background: linear-gradient(180deg, var(--dark) 0%, var(--dark-brown) 70%, var(--charcoal) 100%);
      color: var(--white);
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
      position: relative;
      box-shadow: 4px 0 25px var(--shadow);
      overflow: hidden;
    }

    #sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23c7a193' fill-opacity='0.03'%3E%3Cpath d='M20 20c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10zm10 0c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10z'/%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }

    #sidebar.active {
      margin-left: -250px;
    }

    .custom-menu {
      position: absolute;
      top: 20px;
      right: -25px;
      z-index: 1000;
    }

    #sidebarCollapse {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary) 0%, var(--rust) 100%);
      border: none;
      box-shadow: 0 6px 20px var(--shadow);
      color: var(--white);
      font-size: 1.2rem;
      position: relative;
      overflow: hidden;
    }

    #sidebarCollapse::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255,255,255,0.3);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: all 0.4s ease;
    }

    #sidebarCollapse:hover::before {
      width: 100px;
      height: 100px;
    }

    #sidebarCollapse:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 25px var(--shadow-light);
    }

    /* Usuario Profile */
    .img.bg-wrap {
      background: linear-gradient(135deg, var(--accent) 0%, var(--rust) 100%);
      position: relative;
      overflow: hidden;
    }

    .img.bg-wrap::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: repeating-conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(255,255,255,0.1) 2deg, transparent 4deg);
      animation: rotate 20s linear infinite;
      pointer-events: none;
    }

    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .user-logo {
      position: relative;
      z-index: 2;
    }

    .user-logo .img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      border: 4px solid var(--white);
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
      cursor: pointer;
      position: relative;
    }

    .user-logo .img:hover {
      transform: scale(1.1);
      box-shadow: 0 15px 40px rgba(0,0,0,0.4);
      filter: brightness(1.1);
    }

    .user-logo h1 {
      font-size: 1.4rem;
      font-weight: 600;
      color: var(--white) !important;
      text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
      margin-top: 1rem;
      animation: fadeInUp 0.8s ease-out;
    }

    .inputWrapper {
      position: absolute;
      bottom: 5px;
      right: 5px;
      background: linear-gradient(135deg, var(--primary), var(--rust));
      color: var(--white);
      padding: 10px;
      border-radius: 50%;
      font-size: 0.9rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      cursor: pointer;
      transition: all 0.3s ease;
      z-index: 10;
    }

    .inputWrapper:hover {
      transform: scale(1.2) rotate(15deg);
      background: linear-gradient(135deg, var(--rust), var(--primary));
      box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }

    .fileInput {
      position: absolute;
      opacity: 0;
      z-index: -1;
      height: 0%;
      top: 0;
      right: 0;
      font-size: 0px;
      -moz-opacity: 0;
      filter: progid:DXImageTransform.Microsoft.Alpha(opacity=0);
    }

    /* Menú de navegación */
    .list-unstyled {
      padding: 2rem 0;
    }

    .list-unstyled li {
      margin: 0.8rem 0;
      position: relative;
    }

    .list-unstyled a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      padding: 1rem 2rem;
      display: block;
      border-radius: 0 30px 30px 0;
      margin-right: 1rem;
      font-weight: 500;
      position: relative;
      overflow: hidden;
    }

    .list-unstyled a::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 5px;
      background: linear-gradient(180deg, var(--primary), var(--rust));
      transform: scaleY(0);
      transition: transform 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .list-unstyled a::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, rgba(199, 161, 147, 0.1), transparent);
      opacity: 0;
      transition: opacity 0.4s ease;
    }

    .list-unstyled a:hover::before,
    .list-unstyled .active a::before {
      transform: scaleY(1);
    }

    .list-unstyled a:hover::after,
    .list-unstyled .active a::after {
      opacity: 1;
    }

    .list-unstyled a:hover,
    .list-unstyled .active a {
      color: var(--white);
      transform: translateX(10px);
      text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }

    .list-unstyled a span {
      margin-right: 1rem;
      width: 20px;
      text-align: center;
      color: var(--primary);
      transition: all 0.3s ease;
    }

    .list-unstyled a:hover span {
      color: var(--white);
      transform: scale(1.2);
    }

    /* Contenido principal */
    #content {
      width: 100%;
      padding: 2rem;
      min-height: 100vh;
      position: relative;
    }

    #content::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c7a193' fill-opacity='0.03'%3E%3Ccircle cx='40' cy='40' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }

    /* Formularios mejorados */
    .form-control {
      background: rgba(255, 255, 255, 0.9) !important;
      border: 2px solid transparent;
      border-radius: 15px;
      padding: 1rem 1.5rem;
      font-size: 0.95rem;
      box-shadow: 0 4px 15px rgba(199, 161, 147, 0.1);
      backdrop-filter: blur(10px);
    }

    .form-control:focus {
      background: var(--white) !important;
      border-color: var(--primary);
      box-shadow: 0 6px 25px rgba(199, 161, 147, 0.3);
      transform: translateY(-2px);
    }

    /* Efectos de carga elegantes */
    .loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 60vh;
      color: var(--accent);
      font-size: 1.2rem;
      font-weight: 500;
      position: relative;
      background: transparent;
    }

    .loading::before {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: conic-gradient(var(--primary), var(--rust), var(--accent), var(--primary));
      border-radius: 50%;
      animation: spinGradient 2s linear infinite;
      opacity: 0.1;
    }

    @keyframes spinGradient {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .loading img {
      max-width: 80px;
      margin-bottom: 2rem;
      border-radius: 15px;
      box-shadow: 0 8px 25px var(--shadow);
      animation: bounce 1.5s ease-in-out infinite;
      position: relative;
      z-index: 2;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }

    /* Animaciones de entrada */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .fade-in-up {
      animation: fadeInUp 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .slide-in-left {
      animation: slideInLeft 0.8s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    /* Botones elegantes */
    .btn-primary {
      background: linear-gradient(135deg, var(--primary) 0%, var(--rust) 100%) !important;
      border: none !important;
      border-radius: 30px;
      padding: 0.75rem 2rem;
      font-weight: 600;
      box-shadow: 0 6px 20px rgba(199, 161, 147, 0.3);
      position: relative;
      overflow: hidden;
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.6s;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(199, 161, 147, 0.4);
    }

    /* Botones de contenido */
    #buttonContainer .button {
      display: inline-block;
      border-radius: 15px 15px 0 0;
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.1), rgba(117, 96, 89, 0.1));
      padding: 0.8rem 1.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(199, 161, 147, 0.2);
    }

    #buttonContainer .button:hover {
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.2), rgba(117, 96, 89, 0.2));
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(199, 161, 147, 0.2);
    }

    /* Responsive */
    @media (max-width: 768px) {
      #sidebar {
        margin-left: -250px;
      }
      
      #sidebar.active {
        margin-left: 0;
      }
      
      .navbar {
        padding: 1rem;
      }
      
      #content {
        padding: 1rem;
      }

      .user-logo .img {
        width: 80px;
        height: 80px;
      }

      .user-logo h1 {
        font-size: 1.2rem;
      }
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(255,255,255,0.1);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, var(--primary), var(--rust));
      border-radius: 10px;
      border: 2px solid transparent;
      background-clip: padding-box;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(180deg, var(--rust), var(--primary));
    }

    /* Cards elegantes para contenido */
    .elegant-card {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(199, 161, 147, 0.2);
      border: 1px solid rgba(255,255,255,0.3);
      padding: 2rem;
      margin-bottom: 2rem;
      transition: all 0.4s cubic-bezier(0.4, 0.0, 0.2, 1);
    }

    .elegant-card:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 15px 50px rgba(199, 161, 147, 0.3);
    }

    .elegant-card h2 {
      color: var(--dark);
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .elegant-card p {
      color: var(--accent);
      font-size: 1.1rem;
      line-height: 1.7;
    }

    /* Efectos de entrada suaves */
    .content-fade-in {
      animation: contentFadeIn 0.8s ease-out;
    }

    @keyframes contentFadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

  </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Administración de proyectos SR</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="#" onclick="cargar(); loadReporteClientes();">Reporte Clientes</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" onclick="cargar(); loadReporteEmpleados();">Reporte Empleados</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" onclick="cargar(); loadProyectosTareas();">Proyecto y Tareas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" onclick="cargar(); loadProyectosPrincipales();">Proyectos Principales</a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:66px; height:66px" src="https://via.placeholder.com/66x66/c7a193/ffffff?text=SR" />
    </div>
  </div>
</nav>

<div class="wrapper d-flex align-items-stretch">
  <nav id="sidebar" class="slide-in-left">
    <div class="custom-menu">
      <button type="button" id="sidebarCollapse" class="btn btn-primary">
        <i class="fa fa-bars"></i>
      </button>
    </div>
    <div class="img bg-wrap text-center py-4">
      <div class="user-logo">
        <form action="#" method="post" enctype="multipart/form-data">
          <div style="position: relative; display: inline-block;">
            <img class="img" src="https://via.placeholder.com/100x100/756059/ffffff?text=Admin" id="image">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="avatar.png">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
            <button type="submit" id="subir" style="display: none;"></button>
          </div>
        </form>
        <h1>Usuario Administrador</h1>
      </div>
    </div>
    <ul class="list-unstyled components mb-5">
      <li class="active">
        <a href="#" onclick="cargar(); loadHome();"><span class="fa fa-home mr-3"></span> Home</a>
      </li>
      <li>
        <a href="#" onclick="cargar(); loadClientes();"><span class="fa fa-suitcase mr-3"></span>Clientes</a>
      </li>
      <li>
        <a href="#" onclick="cargar(); loadEmpleados();"><span class="fa fa-user-circle mr-3"></span>Empleados</a>
      </li>
      <li>
        <a href="#" onclick="cargar(); loadProyectos();"><span class="fa fa-gears mr-3"></span>Proyectos</a>
      </li>
      <li>
        <a href="#" onclick="cargar(); logout();"><span class="fa fa-sign-out mr-3"></span> Cerrar Sesión</a>
      </li>
    </ul>
  </nav>

  <!-- Page Content -->
  <div id="content" class="p-4 p-md-5 pt-5 fade-in-up">
    <div class="container-fluid content-fade-in">
      <div class="row">
        <div class="col-12 mb-4">
          <div class="elegant-card">
            <h2>
              <i class="fa fa-dashboard" style="color: var(--primary); margin-right: 10px;"></i>
              Dashboard Principal
            </h2>
            <p>
              Bienvenido al sistema de administración de proyectos SR. Utiliza la navegación para acceder a las diferentes secciones del sistema.
            </p>
          </div>
        </div>
      </div>
      
      <!-- Contenido dinámico se cargará aquí -->
      <div class="row">
        <div class="col-md-6 mb-4">
          <div class="elegant-card">
            <h4 style="color: var(--dark); margin-bottom: 1rem;">
              <i class="fa fa-chart-bar" style="color: var(--primary); margin-right: 10px;"></i>
              Estadísticas Rápidas
            </h4>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div style="text-align: center;">
                <h3 style="color: var(--primary); margin: 0;">24</h3>
                <p style="color: var(--accent); margin: 0;">Proyectos Activos</p>
              </div>
              <div style="text-align: center;">
                <h3 style="color: var(--rust); margin: 0;">156</h3>
                <p style="color: var(--accent); margin: 0;">Total Clientes</p>
              </div>
              <div style="text-align: center;">
                <h3 style="color: var(--brown); margin: 0;">89</h3>
                <p style="color: var(--accent); margin: 0;">Empleados</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="elegant-card">
            <h4 style="color: var(--dark); margin-bottom: 1rem;">
              <i class="fa fa-tasks" style="color: var(--primary); margin-right: 10px;"></i>
              Tareas Pendientes
            </h4>
            <div style="background: linear-gradient(135deg, var(--primary), var(--rust)); height: 8px; border-radius: 4px; margin-bottom: 1rem;"></div>
            <p style="color: var(--accent); margin: 0;">Progreso general del sistema: <strong>78%</strong></p>
          </div>
        </div>
      </div>
      
      <!-- Sección de accesos rápidos -->
      <div class="row">
        <div class="col-12 mb-4">
          <div class="elegant-card">
            <h4 style="color: var(--dark); margin-bottom: 1.5rem;">
              <i class="fa fa-bolt" style="color: var(--primary); margin-right: 10px;"></i>
              Accesos Rápidos
            </h4>
            <div class="row">
              <div class="col-md-3 mb-3">
                <div style="background: linear-gradient(135deg, rgba(199, 161, 147, 0.1), rgba(117, 96, 89, 0.1)); padding: 1.5rem; border-radius: 15px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="cargar(); loadClientes();" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(199, 161, 147, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                  <i class="fa fa-users" style="font-size: 2rem; color: var(--primary); margin-bottom: 1rem;"></i>
                  <h5 style="color: var(--dark); margin: 0;">Gestión de Clientes</h5>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div style="background: linear-gradient(135deg, rgba(148, 92, 84, 0.1), rgba(117, 96, 89, 0.1)); padding: 1.5rem; border-radius: 15px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="cargar(); loadEmpleados();" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(148, 92, 84, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                  <i class="fa fa-user-circle" style="font-size: 2rem; color: var(--rust); margin-bottom: 1rem;"></i>
                  <h5 style="color: var(--dark); margin: 0;">Empleados</h5>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div style="background: linear-gradient(135deg, rgba(117, 96, 89, 0.1), rgba(74, 56, 50, 0.1)); padding: 1.5rem; border-radius: 15px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="cargar(); loadProyectos();" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(117, 96, 89, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                  <i class="fa fa-gears" style="font-size: 2rem; color: var(--accent); margin-bottom: 1rem;"></i>
                  <h5 style="color: var(--dark); margin: 0;">Proyectos</h5>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div style="background: linear-gradient(135deg, rgba(74, 56, 50, 0.1), rgba(36, 36, 36, 0.1)); padding: 1.5rem; border-radius: 15px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="cargar(); loadReportes();" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(74, 56, 50, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                  <i class="fa fa-chart-line" style="font-size: 2rem; color: var(--brown); margin-bottom: 1rem;"></i>
                  <h5 style="color: var(--dark); margin: 0;">Reportes</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script type="text/javascript">
  // Sidebar Toggle
  $(document).ready(function () {
    $('#sidebarCollapse').on('click', function () {
      $('#sidebar').toggleClass('active');
    });
    
    // Inicializar animaciones
    initializeAnimations();
  });

  // Funcionalidad de imagen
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
        $("#image").attr("src", "data:image/jpeg;base64," + base64String);
        // Agregar efecto de animación al cambiar imagen
        $("#image").addClass('fade-in-up');
        setTimeout(() => {
          $("#image").removeClass('fade-in-up');
        }, 800);
      };
    })(f);
    // Read in the image file as a data URL.
    reader.readAsBinaryString(f);
    document.getElementById('subir').click();
  }

  // Función de carga con diseño elegante
  function cargar() {
    $('#content').html(`
      <div class="loading">
        <div style="position: relative; z-index: 2;">
          <img src="https://via.placeholder.com/80x80/c7a193/ffffff?text=Loading" alt="loading" />
          <br/>
          <div style="margin-top: 1rem; font-size: 1.1rem; color: var(--accent);">
            Un momento, por favor...
          </div>
        </div>
      </div>
    `);
  }

  // Funciones de navegación (adapta estas URLs a tu Laravel)
  function loadHome() {
    // window.location.href = "/homeAdmin";
    setTimeout(() => {
      location.reload();
    }, 1000);
  }

  function loadClientes() {
    // window.location.href = "/";
    setTimeout(() => {
      $('#content').html(getClientesContent());
    }, 1000);
  }

  function loadEmpleados() {
    // window.location.href = "/empleados";
    setTimeout(() => {
      $('#content').html(getEmpleadosContent());
    }, 1000);
  }

  function loadProyectos() {
    // window.location.href = "/proyectos";
    setTimeout(() => {
      $('#content').html(getProyectosContent());
    }, 1000);
  }

  function loadReporteClientes() {
    // window.location.href = "/reporteClientes";
    setTimeout(() => {
      $('#content').html(getReporteClientesContent());
    }, 1000);
  }

  function loadReporteEmpleados() {
    // window.location.href = "/reporteEmpleados/0";
    setTimeout(() => {
      $('#content').html(getReporteEmpleadosContent());
    }, 1000);
  }

  function loadProyectosTareas() {
    // window.location.href = "/reporteProyectosTareas";
    setTimeout(() => {
      $('#content').html(getProyectosTareasContent());
    }, 1000);
  }

  function loadProyectosPrincipales() {
    // window.location.href = "/proyectoEstrella";
    setTimeout(() => {
      $('#content').html(getProyectosPrincipalesContent());
    }, 1000);
  }

  function loadReportes() {
    setTimeout(() => {
      $('#content').html(getReportesContent());
    }, 1000);
  }

  function logout() {
    swal({
      title: "¿Está seguro?",
      text: "¿Desea cerrar la sesión actual?",
      icon: "warning",
      buttons: ["Cancelar", "Sí, cerrar sesión"],
      dangerMode: true,
    })
    .then((willLogout) => {
      if (willLogout) {
        // window.location.href = "/loginOut"; // Adapta esta ruta
        swal("Sesión cerrada correctamente", "", "success");
      }
    });
  }

  // Funciones que devuelven contenido HTML para cada sección
  function getClientesContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-users" style="color: var(--primary); margin-right: 10px;"></i>
                Gestión de Clientes
              </h2>
              <p>Administra y gestiona toda la información de tus clientes desde esta sección.</p>
              <div class="row mt-4">
                <div class="col-md-4">
                  <button class="btn btn-primary btn-block mb-3">
                    <i class="fa fa-plus mr-2"></i>Nuevo Cliente
                  </button>
                </div>
                <div class="col-md-8">
                  <input type="text" class="form-control" placeholder="Buscar cliente...">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function getEmpleadosContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-user-circle" style="color: var(--rust); margin-right: 10px;"></i>
                Gestión de Empleados
              </h2>
              <p>Administra el personal y sus roles dentro de la organización.</p>
              <div class="row mt-4">
                <div class="col-md-4">
                  <button class="btn btn-primary btn-block mb-3">
                    <i class="fa fa-plus mr-2"></i>Nuevo Empleado
                  </button>
                </div>
                <div class="col-md-8">
                  <input type="text" class="form-control" placeholder="Buscar empleado...">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function getProyectosContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-gears" style="color: var(--accent); margin-right: 10px;"></i>
                Gestión de Proyectos
              </h2>
              <p>Controla y supervisa todos tus proyectos en un solo lugar.</p>
              <div class="row mt-4">
                <div class="col-md-4">
                  <button class="btn btn-primary btn-block mb-3">
                    <i class="fa fa-plus mr-2"></i>Nuevo Proyecto
                  </button>
                </div>
                <div class="col-md-8">
                  <input type="text" class="form-control" placeholder="Buscar proyecto...">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function getReporteClientesContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-chart-bar" style="color: var(--primary); margin-right: 10px;"></i>
                Reporte de Clientes
              </h2>
              <p>Análisis detallado y estadísticas de la base de clientes.</p>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function getReporteEmpleadosContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-chart-line" style="color: var(--rust); margin-right: 10px;"></i>
                Reporte de Empleados
              </h2>
              <p>Estadísticas y análisis del desempeño del personal.</p>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function getProyectosTareasContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-tasks" style="color: var(--accent); margin-right: 10px;"></i>
                Proyectos y Tareas
              </h2>
              <p>Vista detallada de proyectos con sus tareas asociadas.</p>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function getProyectosPrincipalesContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-star" style="color: var(--brown); margin-right: 10px;"></i>
                Proyectos Principales
              </h2>
              <p>Los proyectos más importantes y estratégicos de la empresa.</p>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function getReportesContent() {
    return `
      <div class="container-fluid content-fade-in">
        <div class="row">
          <div class="col-12 mb-4">
            <div class="elegant-card">
              <h2>
                <i class="fa fa-chart-pie" style="color: var(--brown); margin-right: 10px;"></i>
                Centro de Reportes
              </h2>
              <p>Accede a todos los reportes y análisis del sistema.</p>
              <div class="row mt-4">
                <div class="col-md-6 mb-3">
                  <div style="background: rgba(199, 161, 147, 0.1); padding: 1rem; border-radius: 10px; cursor: pointer;" onclick="loadReporteClientes();">
                    <h5><i class="fa fa-users mr-2"></i>Reporte de Clientes</h5>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div style="background: rgba(148, 92, 84, 0.1); padding: 1rem; border-radius: 10px; cursor: pointer;" onclick="loadReporteEmpleados();">
                    <h5><i class="fa fa-user-circle mr-2"></i>Reporte de Empleados</h5>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div style="background: rgba(117, 96, 89, 0.1); padding: 1rem; border-radius: 10px; cursor: pointer;" onclick="loadProyectosTareas();">
                    <h5><i class="fa fa-tasks mr-2"></i>Proyectos y Tareas</h5>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div style="background: rgba(74, 56, 50, 0.1); padding: 1rem; border-radius: 10px; cursor: pointer;" onclick="loadProyectosPrincipales();">
                    <h5><i class="fa fa-star mr-2"></i>Proyectos Principales</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  // Inicializar animaciones y efectos
  function initializeAnimations() {
    // Efectos de parallax suaves
    window.addEventListener('scroll', function() {
      const scrolled = window.pageYOffset;
      const parallax = document.querySelector('.img.bg-wrap');
      if (parallax) {
        const speed = scrolled * 0.5;
        parallax.style.transform = `translateY(${speed}px)`;
      }
    });

    // Animación de entrada para elementos
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, observerOptions);

    // Observar elementos para animaciones
    document.querySelectorAll('.elegant-card').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(30px)';
      el.style.transition = 'all 0.8s cubic-bezier(0.4, 0.0, 0.2, 1)';
      observer.observe(el);
    });

    // Efecto de ripple en botones
    const buttons = document.querySelectorAll('.btn, .nav-link');
    buttons.forEach(button => {
      button.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.style.position = 'absolute';
        ripple.style.borderRadius = '50%';
        ripple.style.background = 'rgba(255,255,255,0.6)';
        ripple.style.transform = 'scale(0)';
        ripple.style.animation = 'ripple 0.6s linear';
        ripple.style.pointerEvents = 'none';
        
        this.style.position = 'relative';
        this.style.overflow = 'hidden';
        this.appendChild(ripple);
        
        setTimeout(() => {
          ripple.remove();
        }, 600);
      });
    });

    // Agregar el CSS del ripple
    const style = document.createElement('style');
    style.textContent = `
      @keyframes ripple {
        to {
          transform: scale(4);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);
  }

  // Funciones para actualizar el menú activo
  function setActiveMenu(menuItem) {
    // Remover clase active de todos los elementos
    document.querySelectorAll('#sidebar .list-unstyled li').forEach(li => {
      li.classList.remove('active');
    });
    
    // Agregar clase active al elemento seleccionado
    if (menuItem) {
      menuItem.parentElement.classList.add('active');
    }
  }

  // Agregar event listeners a los links del menú
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('#sidebar .list-unstyled a').forEach(link => {
      link.addEventListener('click', function() {
        setActiveMenu(this);
      });
    });
  });
</script>

</body>
</html>