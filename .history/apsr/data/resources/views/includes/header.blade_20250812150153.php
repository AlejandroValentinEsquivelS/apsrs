<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      --primary-color: #c7a193;
      --dark-color: #242424;
      --accent-color: #756059;
      --light-gray: #8c8c8c;
      --medium-gray: #848484;
      --brown-dark: #4a3832;
      --charcoal: #3b3c3b;
      --slate: #545453;
      --dark-slate: #4c4b4c;
      --terracotta: #945c54;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--dark-color) 0%, var(--charcoal) 100%);
      color: var(--light-gray);
      overflow-x: hidden;
    }

    /* Navbar Styles */
    .navbar {
      background: linear-gradient(135deg, var(--dark-color) 0%, var(--brown-dark) 100%) !important;
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(199, 161, 147, 0.2);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      transition: all 0.3s ease;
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
      background: linear-gradient(90deg, transparent, rgba(199, 161, 147, 0.1), transparent);
      animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
      0%, 100% { transform: translateX(-100%); }
      50% { transform: translateX(100%); }
    }

    .navbar-brand {
      color: var(--primary-color) !important;
      font-weight: 700;
      font-size: 1.5rem;
      text-shadow: 0 0 20px rgba(199, 161, 147, 0.5);
      transition: all 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.05);
      color: #fff !important;
    }

    .nav-link {
      color: var(--light-gray) !important;
      font-weight: 500;
      position: relative;
      transition: all 0.3s ease;
      margin: 0 10px;
    }

    .nav-link::before {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--primary-color), var(--terracotta));
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-link:hover {
      color: var(--primary-color) !important;
      transform: translateY(-2px);
    }

    .nav-link:hover::before {
      width: 100%;
    }

    /* Sidebar Styles */
    #sidebar {
      background: linear-gradient(180deg, var(--dark-color) 0%, var(--brown-dark) 100%);
      backdrop-filter: blur(20px);
      border-right: 1px solid rgba(199, 161, 147, 0.2);
      box-shadow: 8px 0 32px rgba(0, 0, 0, 0.3);
      transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      position: relative;
    }

    #sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 50% 0%, rgba(199, 161, 147, 0.1) 0%, transparent 50%);
    }

    .custom-menu .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      border: none;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(199, 161, 147, 0.3);
    }

    .custom-menu .btn-primary:hover {
      transform: scale(1.1) rotate(90deg);
      box-shadow: 0 6px 20px rgba(199, 161, 147, 0.5);
    }

    .img.bg-wrap {
      position: relative;
      overflow: hidden;
      border-radius: 0 0 30px 30px;
      margin-bottom: 30px;
    }

    .img.bg-wrap::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(180deg, rgba(36, 36, 36, 0.3) 0%, rgba(74, 56, 50, 0.8) 100%);
    }

    .user-logo {
      position: relative;
      z-index: 2;
    }

    .user-logo img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      border: 4px solid var(--primary-color);
      box-shadow: 0 0 30px rgba(199, 161, 147, 0.5);
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .user-logo img:hover {
      transform: scale(1.1);
      box-shadow: 0 0 40px rgba(199, 161, 147, 0.7);
    }

    .user-logo h1 {
      color: var(--primary-color) !important;
      font-weight: 600;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
      margin-top: 15px;
      animation: glow 2s ease-in-out infinite alternate;
    }

    @keyframes glow {
      from { text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5), 0 0 20px rgba(199, 161, 147, 0.3); }
      to { text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5), 0 0 30px rgba(199, 161, 147, 0.6); }
    }

    .fa-camera-retro {
      position: absolute;
      bottom: 10px;
      right: 10px;
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      color: white;
      padding: 8px;
      border-radius: 50%;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(199, 161, 147, 0.3);
    }

    .fa-camera-retro:hover {
      transform: scale(1.2) rotate(15deg);
      box-shadow: 0 4px 15px rgba(199, 161, 147, 0.5);
    }

    /* Sidebar Navigation */
    .components li {
      margin: 10px 0;
    }

    .components li a {
      color: var(--light-gray);
      text-decoration: none;
      padding: 15px 25px;
      border-radius: 15px;
      margin: 5px 15px;
      display: flex;
      align-items: center;
      transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      position: relative;
      overflow: hidden;
    }

    .components li a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(199, 161, 147, 0.1), transparent);
      transition: all 0.3s ease;
    }

    .components li a:hover::before {
      left: 100%;
    }

    .components li a:hover {
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.2), rgba(148, 92, 84, 0.2));
      color: var(--primary-color);
      transform: translateX(10px);
      box-shadow: 0 5px 15px rgba(199, 161, 147, 0.2);
    }

    .components li.active a {
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      color: white;
      box-shadow: 0 8px 25px rgba(199, 161, 147, 0.4);
    }

    .components li a span {
      margin-right: 15px;
      font-size: 18px;
      transition: all 0.3s ease;
    }

    .components li a:hover span {
      transform: scale(1.2);
    }

    /* Content Area */
    #content {
      background: linear-gradient(135deg, var(--charcoal) 0%, var(--dark-slate) 100%);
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
      background: 
        radial-gradient(circle at 20% 20%, rgba(199, 161, 147, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(148, 92, 84, 0.1) 0%, transparent 50%);
      pointer-events: none;
    }

    /* Form Controls */
    .form-control {
      background: rgba(199, 161, 147, 0.1);
      border: 1px solid rgba(199, 161, 147, 0.3);
      color: var(--light-gray);
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      background: rgba(199, 161, 147, 0.15);
      border-color: var(--primary-color);
      box-shadow: 0 0 20px rgba(199, 161, 147, 0.3);
      color: white;
    }

    /* File Input Styling */
    .fileInput {
      height: 0%;
      position: absolute;
      top: 0;
      right: 0;
      z-index: 99;
      font-size: 0px;
      opacity: 0;
      -moz-opacity: 0;
      filter: progid:DXImageTransform.Microsoft.Alpha(opacity=0)
    }

    /* Button Container */
    #buttonContainer .button {
      display: inline-block;
      border-radius: 10px 10px 0 0;
      background: linear-gradient(135deg, rgba(199, 161, 147, 0.2), rgba(148, 92, 84, 0.2));
      padding: 10px 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      border: 1px solid rgba(199, 161, 147, 0.3);
    }

    #buttonContainer .button:hover {
      background: linear-gradient(135deg, var(--primary-color), var(--terracotta));
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(199, 161, 147, 0.3);
    }

    /* Loading Animation */
    .loading {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(36, 36, 36, 0.9);
      backdrop-filter: blur(10px);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      color: var(--primary-color);
      font-size: 18px;
    }

    .loading img {
      animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    /* Logo Animation */
    .navbar img {
      transition: all 0.3s ease;
      filter: drop-shadow(0 0 10px rgba(199, 161, 147, 0.3));
    }

    .navbar img:hover {
      transform: rotate(360deg) scale(1.1);
      filter: drop-shadow(0 0 20px rgba(199, 161, 147, 0.6));
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.2rem;
      }
      
      #sidebar {
        margin-left: -250px;
      }
      
      #sidebar.active {
        margin-left: 0;
      }
      
      .user-logo img {
        width: 80px;
        height: 80px;
      }
      
      .components li a {
        padding: 12px 20px;
        margin: 3px 10px;
      }
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--dark-color);
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, var(--primary-color), var(--terracotta));
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(180deg, var(--terracotta), var(--primary-color));
    }

    /* Floating Elements Animation */
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    .navbar, #sidebar {
      animation: float 6s ease-in-out infinite;
    }

    /* Entrance Animations */
    .navbar {
      animation: slideDown 0.8s ease-out, float 6s ease-in-out infinite 0.8s;
    }

    #sidebar {
      animation: slideLeft 0.8s ease-out, float 6s ease-in-out infinite 1s;
    }

    #content {
      animation: fadeIn 1s ease-out 0.5s both;
    }

    @keyframes slideDown {
      from { transform: translateY(-100%); }
      to { transform: translateY(0); }
    }

    @keyframes slideLeft {
      from { transform: translateX(-100%); }
      to { transform: translateX(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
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
        <a class="nav-link" href="#" onclick="cargar();">
          <i class="fas fa-chart-bar mr-2"></i>Reporte Clientes
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" onclick="cargar();">
          <i class="fas fa-users mr-2"></i>Reporte Empleados
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" onclick="cargar();">
          <i class="fas fa-tasks mr-2"></i>Proyecto y Tareas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" onclick="cargar();">
          <i class="fas fa-star mr-2"></i>Proyectos Principales
        </a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:66px; height:66px; border-radius: 50%;" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='66' height='66' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23c7a193'/%3E%3Ctext x='50' y='55' font-family='Arial' font-size='24' fill='white' text-anchor='middle'%3ESR%3C/text%3E%3C/svg%3E" />
    </div>
  </div>
</nav>

<div class="wrapper d-flex align-items-stretch">
  <nav id="sidebar">
    <div class="custom-menu">
      <button type="button" id="sidebarCollapse" class="btn btn-primary">
        <i class="fas fa-bars"></i>
      </button>
    </div>
    <div class="img bg-wrap text-center py-4" style="background: linear-gradient(135deg, #756059 0%, #4a3832 100%);">
      <div class="user-logo">
        <form action="#" method="post" enctype="multipart/form-data">
          <div style="position: relative; display: inline-block;">
            <img class="img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%23c7a193'/%3E%3Ccircle cx='50' cy='40' r='15' fill='white'/%3E%3Cpath d='M25 75 Q25 60 50 60 Q75 60 75 75 Z' fill='white'/%3E%3C/svg%3E" id="image">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="avatar.png">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fas fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          </div>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1 style="color:white;">Usuario Demo</h1>
      </div>
    </div>
    <ul class="list-unstyled components mb-5">
      <li class="active">
        <a href="#" onclick="cargar();">
          <span class="fas fa-home mr-3"></span> Home
        </a>
      </li>
      <li>
        <a href="#" onclick="cargar();">
          <span class="fas fa-briefcase mr-3"></span>Clientes
        </a>
      </li>
      <li>
        <a href="#" onclick="cargar();">
          <span class="fas fa-user-circle mr-3"></span>Empleados
        </a>
      </li>
      <li>
        <a href="#" onclick="cargar();">
          <span class="fas fa-cogs mr-3"></span>Proyectos
        </a>
      </li>
      <li>
        <a href="#" onclick="cargar();">
          <span class="fas fa-sign-out-alt mr-3"></span> Cerrar Sesión
        </a>
      </li>
    </ul>
  </nav>

  <!-- Page Content  -->
  <div id="content" class="p-4 p-md-5 pt-5">
    <div style="position: relative; z-index: 1;">
      <h2 style="color: #c7a193; margin-bottom: 30px;">
        <i class="fas fa-tachometer-alt mr-3"></i>
        Panel de Administración
      </h2>
      
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="card" style="background: linear-gradient(135deg, rgba(199, 161, 147, 0.1), rgba(148, 92, 84, 0.1)); border: 1px solid rgba(199, 161, 147, 0.3); border-radius: 15px;">
            <div class="card-body text-center">
              <i class="fas fa-users fa-3x mb-3" style="color: #c7a193;"></i>
              <h5 style="color: #c7a193;">Clientes</h5>
              <p style="color: #8c8c8c;">Gestiona todos tus clientes</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card" style="background: linear-gradient(135deg, rgba(199, 161, 147, 0.1), rgba(148, 92, 84, 0.1)); border: 1px solid rgba(199, 161, 147, 0.3); border-radius: 15px;">
            <div class="card-body text-center">
              <i class="fas fa-project-diagram fa-3x mb-3" style="color: #c7a193;"></i>
              <h5 style="color: #c7a193;">Proyectos</h5>
              <p style="color: #8c8c8c;">Administra tus proyectos</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card" style="background: linear-gradient(135deg, rgba(199, 161, 147, 0.1), rgba(148, 92, 84, 0.1)); border: 1px solid rgba(199, 161, 147, 0.3); border-radius: 15px;">
            <div class="card-body text-center">
              <i class="fas fa-chart-line fa-3x mb-3" style="color: #c7a193;"></i>
              <h5 style="color: #c7a193;">Reportes</h5>
              <p style="color: #8c8c8c;">Visualiza estadísticas</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>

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
        $("#image").attr("src", "data:image/jpeg;base64," + base64String);
      };
    })(f);
    // Read in the image file as a data URL.
    reader.readAsBinaryString(f);
    document.getElementById('subir').click();
  }

  function cargar() {
    $('#content').html('<div class="loading"><div><i class="fas fa-spinner fa-spin fa-3x mb-3" style="color: #c7a193;"></i><br/>Un momento, por favor...</div></div>');
  }

  // Sidebar toggle functionality
  $('#sidebarCollapse').on('click', function () {
    $('#sidebar').toggleClass('active');
  });

  // Add smooth scrolling
  $('a[href^="#"]').on('click', function(event) {
    var target = $(this.getAttribute('href'));
    if( target.length ) {
      event.preventDefault();
      $('html, body').stop().animate({
        scrollTop: target.offset().top
      }, 1000);
    }
  });

  // Add hover effects to cards
  $('.card').hover(
    function() {
      $(this).css('transform', 'translateY(-10px)');
      $(this).css('box-shadow', '0 15px 35px rgba(199, 161, 147, 0.3)');
    },
    function() {
      $(this).css('transform', 'translateY(0)');
      $(this).css('box-shadow', 'none');
    }
  );

  // Add transition to cards
  $('.card').css('transition', 'all 0.3s ease');
</script>

</body>
</html>