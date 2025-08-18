<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      --cream: #c7a193;
      --dark: #242424;
      --brown: #756059;
      --gray: #8c8c8c;
      --light-gray: #848484;
      --deep-brown: #4a3832;
      --dark-gray: #3b3c3b;
      --neutral: #545453;
      --cool-gray: #4c4b4c;
      --accent: #945c54;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    /* Header simple */
    .header {
      background: linear-gradient(135deg, var(--dark), var(--deep-brown));
      color: white;
      padding: 1rem 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .header-content {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 2rem;
    }

    .logo-section {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .logo-section img {
      width: 40px;
      height: 40px;
      border-radius: 8px;
    }

    .brand-title {
      font-size: 1.4rem;
      font-weight: 600;
      color: var(--cream);
      margin: 0;
    }

    .header-links {
      display: flex;
      gap: 1rem;
    }

    .header-link {
      color: rgba(255,255,255,0.9);
      text-decoration: none;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      transition: all 0.3s ease;
      font-size: 0.9rem;
    }

    .header-link:hover {
      background: rgba(199, 161, 147, 0.2);
      color: var(--cream);
      text-decoration: none;
    }

    /* Contenedor principal */
    .main-container {
      display: flex;
      min-height: calc(100vh - 80px);
    }

    /* Sidebar rediseñado */
    .sidebar {
      width: 260px;
      background: white;
      border-right: 1px solid #e0e0e0;
      box-shadow: 2px 0 10px rgba(0,0,0,0.05);
    }

    .user-profile {
      padding: 2rem 1.5rem;
      text-align: center;
      border-bottom: 1px solid #f0f0f0;
      background: linear-gradient(135deg, #fafafa, #f5f5f5);
    }

    .avatar-wrapper {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }

    .user-avatar {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      border: 3px solid var(--cream);
      transition: all 0.3s ease;
    }

    .user-avatar:hover {
      transform: scale(1.05);
      border-color: var(--accent);
    }

    .upload-icon {
      position: absolute;
      bottom: 0;
      right: 0;
      background: var(--cream);
      border-radius: 50%;
      width: 25px;
      height: 25px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      border: 2px solid white;
    }

    .upload-icon:hover {
      background: var(--accent);
      transform: scale(1.1);
    }

    .upload-icon i {
      color: white;
      font-size: 11px;
    }

    .fileInput {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    .username {
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--dark);
      margin: 0;
    }

    /* Navegación sidebar */
    .sidebar-nav {
      padding: 1rem 0;
    }

    .nav-item {
      margin: 0.25rem 1rem;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 0.75rem 1rem;
      color: var(--dark);
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .nav-link:hover,
    .nav-link.active {
      background: var(--cream);
      color: white;
      text-decoration: none;
      transform: translateX(5px);
    }

    .nav-link i {
      width: 20px;
      margin-right: 0.75rem;
      text-align: center;
    }

    /* Área de contenido */
    .content-wrapper {
      flex: 1;
      background: white;
      margin: 1rem;
      margin-left: 0;
      border-radius: 10px;
      box-shadow: 0 2px 15px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    .content-header {
      background: linear-gradient(135deg, #fafafa, #f0f0f0);
      padding: 1.5rem 2rem;
      border-bottom: 1px solid #e0e0e0;
    }

    .content-title {
      font-size: 1.3rem;
      font-weight: 600;
      color: var(--dark);
      margin: 0;
    }

    .content-body {
      padding: 2rem;
    }

    /* Loading mejorado */
    .loading {
      text-align: center;
      padding: 3rem;
      background: #fafafa;
      border-radius: 10px;
      margin: 2rem 0;
    }

    .loading img {
      width: 60px;
      height: 60px;
      margin-bottom: 1rem;
    }

    .loading-text {
      color: var(--brown);
      font-weight: 500;
      font-size: 1rem;
    }

    /* Formularios */
    .form-control {
      background: #F9F9F9;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 0.75rem;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--cream);
      box-shadow: 0 0 0 0.2rem rgba(199, 161, 147, 0.25);
      background: white;
    }

    .btn-primary {
      background: var(--cream);
      border: none;
      border-radius: 6px;
      padding: 0.75rem 1.5rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: var(--accent);
      transform: translateY(-1px);
    }

    #buttonContainer .button {
      display: inline-block;
      border-radius: 10px 10px 0 0;
      background-color: #eef;
      padding: 5px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    #buttonContainer .button:hover {
      background: var(--cream);
      color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
      }

      .header-links {
        flex-wrap: wrap;
        justify-content: center;
      }

      .main-container {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        order: 2;
      }

      .content-wrapper {
        order: 1;
        margin: 1rem;
      }

      .user-profile {
        display: flex;
        align-items: center;
        text-align: left;
        gap: 1rem;
      }

      .avatar-wrapper {
        margin-bottom: 0;
      }

      .user-avatar {
        width: 50px;
        height: 50px;
      }

      .upload-icon {
        width: 20px;
        height: 20px;
      }

      .sidebar-nav {
        display: flex;
        overflow-x: auto;
        padding: 1rem;
      }

      .nav-item {
        margin: 0 0.5rem;
        min-width: max-content;
      }
    }

    /* Animaciones sutiles */
    .nav-link,
    .header-link,
    .user-avatar,
    .upload-icon {
      transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    /* Scroll suave */
    html {
      scroll-behavior: smooth;
    }

    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--cream);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--accent);
    }
  </style>

</head>

<body>
  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <div class="logo-section">
        <img src="{{asset('/images/sr-negras.png')}}" alt="Logo">
        <h1 class="brand-title">Administración de Proyectos SR</h1>
      </div>
      <nav class="header-links">
        <a href="{{ url('/reporteClientes') }}" class="header-link" onclick="cargar();">Reporte Clientes</a>
        <a href="{{ url('/reporteEmpleados/0') }}" class="header-link" onclick="cargar();">Reporte Empleados</a>
        <a href="{{ url('/reporteProyectosTareas') }}" class="header-link" onclick="cargar();">Proyectos y Tareas</a>
        <a href="{{ url('/proyectoEstrella') }}" class="header-link" onclick="cargar();">Proyectos Principales</a>
      </nav>
    </div>
  </header>

  <!-- Contenedor principal -->
  <div class="main-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="user-profile">
        <div class="avatar-wrapper">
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
            <div class="upload-icon">
              <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required>
              <i class="fa fa-camera"></i>
            </div>
            <button type="submit" id="subir" style="display: none;"></button>
          </form>
        </div>
        <h3 class="username">{{$usuario->usuario}}</h3>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-item">
          <a href="{{ url('/homeAdmin') }}" class="nav-link active" onclick="cargar();">
            <i class="fa fa-home"></i>
            Home
          </a>
        </div>
        <div class="nav-item">
          <a href="{{ url('/') }}" class="nav-link" onclick="cargar();">
            <i class="fa fa-suitcase"></i>
            Clientes
          </a>
        </div>
        <div class="nav-item">
          <a href="{{ url('/empleados') }}" class="nav-link" onclick="cargar();">
            <i class="fa fa-user-circle"></i>
            Empleados
          </a>
        </div>
        <div class="nav-item">
          <a href="{{ url('/proyectos') }}" class="nav-link" onclick="cargar();">
            <i class="fa fa-gears"></i>
            Proyectos
          </a>
        </div>
        <div class="nav-item">
          <a href="{{ route('loginOut') }}" class="nav-link" onclick="cargar();">
            <i class="fa fa-sign-out"></i>
            Cerrar Sesión
          </a>
        </div>
      </nav>
    </aside>

    <!-- Área de contenido -->
    <main class="content-wrapper">
      <div class="content-header">
        <h2 class="content-title">Panel de Control</h2>
      </div>
      <div class="content-body" id="content">
        <!-- Tu contenido se carga aquí -->
      </div>
    </main>
  </div>

  <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
  <script src="{{asset('/js/popper.js')}}"></script>
  <script src="{{asset('/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('/js/main.js')}}"></script>

  <script type="text/javascript">
    // File upload functionality
    document.getElementById('arquivo').addEventListener('change', handleFileSelect, false);

    function handleFileSelect(evt) {
      var f = evt.target.files[0];
      if (!f) return;
      
      var reader = new FileReader();
      reader.onload = function(e) {
        var binaryData = e.target.result;
        var base64String = window.btoa(binaryData);
        $("#image").attr("src", "data:image/jpeg;base64," + base64String);
        document.getElementById('subir').click();
      };
      reader.readAsBinaryString(f);
    }

    function cargar() {
      $('#content').html('<div class="loading"><img src="{{asset('/images/cargar.gif')}}" alt="loading"><div class="loading-text">Un momento, por favor...</div></div>');
    }

    // Active navigation
    $(document).ready(function() {
      var currentPath = window.location.pathname;
      $('.nav-link').removeClass('active');
      $('.nav-link').each(function() {
        var href = $(this).attr('href');
        if (href && currentPath.includes(href.split('/').pop())) {
          $(this).addClass('active');
        }
      });
    });
  </script>

</body>
</html>