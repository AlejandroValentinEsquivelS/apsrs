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

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(45deg, #f8f6f4, #f2ede8);
      color: var(--dark);
      height: 100vh;
      overflow: hidden;
    }

    /* Layout principal - sin headers fijos */
    .main-layout {
      display: flex;
      height: 100vh;
    }

    /* Sidebar simple y elegante */
    .sidebar {
      width: 280px;
      background: linear-gradient(180deg, var(--dark), var(--deep-brown));
      color: white;
      display: flex;
      flex-direction: column;
      position: relative;
      box-shadow: 4px 0 20px rgba(0,0,0,0.1);
    }

    .sidebar-header {
      padding: 2rem 1.5rem 1rem 1.5rem;
      border-bottom: 1px solid rgba(199, 161, 147, 0.2);
      text-align: center;
    }

    .logo-container {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .logo-container img {
      width: 40px;
      height: 40px;
      border-radius: 8px;
    }

    .brand-name {
      font-size: 1.3rem;
      font-weight: 600;
      color: var(--cream);
      margin: 0;
    }

    /* Perfil usuario */
    .user-section {
      text-align: center;
      position: relative;
    }

    .avatar-container {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }

    .user-avatar {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      border: 2px solid var(--cream);
      transition: all 0.3s ease;
    }

    .user-avatar:hover {
      transform: scale(1.05);
    }

    .camera-icon {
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
    }

    .camera-icon:hover {
      background: var(--accent);
      transform: scale(1.1);
    }

    .camera-icon i {
      color: white;
      font-size: 12px;
    }

    .fileInput {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }

    .user-name {
      color: var(--cream);
      font-size: 1rem;
      font-weight: 500;
      margin: 0;
    }

    /* Navegación */
    .nav-menu {
      flex: 1;
      padding: 2rem 0;
    }

    .nav-item {
      margin: 0.5rem 1rem;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      border-radius: 10px;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-link:hover,
    .nav-link.active {
      background: rgba(199, 161, 147, 0.15);
      color: white;
      text-decoration: none;
      transform: translateX(5px);
    }

    .nav-link i {
      width: 20px;
      margin-right: 1rem;
      text-align: center;
    }

    /* Área de contenido principal */
    .content-area {
      flex: 1;
      display: flex;
      flex-direction: column;
      background: white;
      position: relative;
    }

    /* Top bar simple */
    .top-bar {
      background: white;
      padding: 1rem 2rem;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .page-title {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--dark);
      margin: 0;
    }

    .top-nav {
      display: flex;
      gap: 1rem;
    }

    .nav-btn {
      padding: 0.5rem 1rem;
      background: var(--cream);
      color: white;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .nav-btn:hover {
      background: var(--accent);
      color: white;
      text-decoration: none;
      transform: translateY(-1px);
    }

    /* Contenido principal */
    .main-content {
      flex: 1;
      padding: 2rem;
      overflow-y: auto;
      background: #fafafa;
    }

    /* Loading */
    .loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 300px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .loading img {
      width: 60px;
      height: 60px;
      margin-bottom: 1rem;
    }

    .loading-text {
      color: var(--brown);
      font-weight: 500;
    }

    /* Form controls */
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
      .sidebar {
        width: 250px;
        transform: translateX(-100%);
        position: fixed;
        z-index: 1000;
        transition: transform 0.3s ease;
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .content-area {
        width: 100%;
      }

      .top-nav {
        flex-direction: column;
        gap: 0.5rem;
      }

      .main-content {
        padding: 1rem;
      }
    }

    /* Animaciones suaves */
    .nav-link,
    .nav-btn,
    .user-avatar,
    .camera-icon {
      transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    /* Scroll personalizado */
    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--cream);
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--accent);
    }
  </style>

</head>

<body>
  <div class="main-layout">
    
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="sidebar-header">
        <div class="logo-container">
          <img src="{{asset('/images/sr-negras.png')}}" alt="Logo">
          <h2 class="brand-name">SR Admin</h2>
        </div>
        
        <div class="user-section">
          <div class="avatar-container">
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
              <div class="camera-icon">
                <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required>
                <i class="fa fa-camera"></i>
              </div>
              <button type="submit" id="subir" style="display: none;"></button>
            </form>
          </div>
          <h4 class="user-name">{{$usuario->usuario}}</h4>
        </div>
      </div>

      <nav class="nav-menu">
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
    </div>

    <!-- Área de contenido -->
    <div class="content-area">
      <div class="top-bar">
        <h1 class="page-title">Administración de Proyectos</h1>
        <div class="top-nav">
          <a href="{{ url('/reporteClientes') }}" class="nav-btn" onclick="cargar();">Reporte Clientes</a>
          <a href="{{ url('/reporteEmpleados/0') }}" class="nav-btn" onclick="cargar();">Reporte Empleados</a>
          <a href="{{ url('/reporteProyectosTareas') }}" class="nav-btn" onclick="cargar();">Proyectos y Tareas</a>
          <a href="{{ url('/proyectoEstrella') }}" class="nav-btn" onclick="cargar();">Proyectos Principales</a>
        </div>
      </div>

      <div class="main-content" id="content">
        <!-- Tu contenido aparecerá aquí inmediatamente visible -->
      </div>
    </div>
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