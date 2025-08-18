<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración de proyectos SR</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

    <style>
        :root {
            /* Paleta de colores del logo */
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
            
            /* Colores adicionales */
            --white: #ffffff;
            --light-bg: #f8f9fa;
            --shadow: rgba(36, 36, 36, 0.1);
            --shadow-dark: rgba(36, 36, 36, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--dark);
            line-height: 1.6;
        }

        /* Navbar elegante */
        .navbar {
            background: linear-gradient(135deg, var(--dark) 0%, var(--charcoal) 100%) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px var(--shadow-dark);
            border-bottom: 1px solid rgba(199, 161, 147, 0.2);
            padding: 1rem 2rem;
        }

        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary) !important;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .navbar-nav .nav-link {
            color: var(--white) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            padding: 0.75rem 1.25rem !important;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(199, 161, 147, 0.2), transparent);
            transition: left 0.5s;
        }

        .navbar-nav .nav-link:hover::before {
            left: 100%;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary) !important;
            background: rgba(199, 161, 147, 0.1);
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border: none;
            background: var(--primary);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-container img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid var(--primary);
            transition: transform 0.3s ease;
        }

        .logo-container img:hover {
            transform: scale(1.1);
        }

        /* Wrapper y layout */
        .wrapper {
            min-height: 100vh;
            position: relative;
        }

        /* Sidebar moderno */
        #sidebar {
            min-width: 280px;
            max-width: 280px;
            background: linear-gradient(180deg, var(--dark) 0%, var(--dark-brown) 100%);
            color: var(--white);
            transition: all 0.3s ease;
            position: relative;
            box-shadow: 4px 0 20px var(--shadow-dark);
            overflow: hidden;
        }

        #sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.02"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        #sidebar.active {
            margin-left: -280px;
        }

        .custom-menu {
            position: absolute;
            top: 20px;
            right: -30px;
            z-index: 1000;
        }

        #sidebarCollapse {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            border: none;
            box-shadow: 0 4px 15px var(--shadow-dark);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        #sidebarCollapse::before {
            content: '\f0c9';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: var(--white);
            font-size: 1.2rem;
        }

        #sidebarCollapse:hover {
            transform: scale(1.1);
            background: var(--rust);
        }

        /* Área del usuario */
        .img.bg-wrap {
            background: linear-gradient(135deg, var(--accent) 0%, var(--rust) 100%);
            position: relative;
            padding: 2rem !important;
        }

        .img.bg-wrap::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><polygon points="0,0 100,0 100,80 0,100" fill="rgba(255,255,255,0.05)"/></svg>');
        }

        .user-logo {
            position: relative;
            z-index: 2;
        }

        .user-logo img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid var(--white);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .user-logo img:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(0,0,0,0.4);
        }

        .user-logo h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--white) !important;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
            margin-top: 1rem;
        }

        .fa-camera-retro {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: var(--primary);
            color: var(--white);
            padding: 8px;
            border-radius: 50%;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .fa-camera-retro:hover {
            background: var(--rust);
            transform: scale(1.1);
        }

        .fileInput {
            position: absolute;
            opacity: 0;
            z-index: -1;
        }

        /* Menú de navegación */
        .list-unstyled {
            padding: 1rem 0;
        }

        .list-unstyled li {
            margin: 0.5rem 0;
        }

        .list-unstyled a {
            color: var(--light-gray);
            text-decoration: none;
            padding: 1rem 1.5rem;
            display: block;
            transition: all 0.3s ease;
            border-radius: 0 25px 25px 0;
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
            width: 4px;
            background: var(--primary);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .list-unstyled a:hover::before,
        .list-unstyled .active a::before {
            transform: scaleY(1);
        }

        .list-unstyled a:hover,
        .list-unstyled .active a {
            color: var(--white);
            background: rgba(199, 161, 147, 0.15);
            transform: translateX(5px);
        }

        .list-unstyled a span {
            margin-right: 1rem;
            width: 20px;
            text-align: center;
            color: var(--primary);
        }

        /* Contenido principal */
        #content {
            width: 100%;
            padding: 2rem;
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
        }

        #content::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="%23c7a193" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
            pointer-events: none;
            z-index: -1;
        }

        /* Efectos de carga */
        .loading {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 60vh;
            color: var(--accent);
            font-size: 1.1rem;
            font-weight: 500;
        }

        .loading img {
            max-width: 100px;
            margin-bottom: 1rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px var(--shadow);
        }

        /* Formularios mejorados */
        .form-control {
            background: var(--white);
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(199, 161, 147, 0.1);
        }

        .form-control:focus {
            background: var(--white);
            border-color: var(--primary);
            box-shadow: 0 4px 20px rgba(199, 161, 147, 0.2);
            transform: translateY(-1px);
        }

        /* Botones elegantes */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--rust) 100%);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(199, 161, 147, 0.3);
            transition: all 0.3s ease;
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(199, 161, 147, 0.4);
            background: linear-gradient(135deg, var(--rust) 0%, var(--primary) 100%);
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            .navbar {
                padding: 0.75rem 1rem;
            }
            
            .navbar-brand {
                font-size: 1.25rem;
            }
            
            #content {
                padding: 1rem;
            }
        }

        /* Animaciones suaves */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Scrollbar personalizado */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--rust);
        }
    </style>
</head>

<body>
    <!-- Navbar elegante -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-project-diagram me-2"></i>
                Administración de proyectos SR
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="cargar();">
                            <i class="fas fa-chart-bar me-2"></i>Reporte Clientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="cargar();">
                            <i class="fas fa-users me-2"></i>Reporte Empleados
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="cargar();">
                            <i class="fas fa-tasks me-2"></i>Proyecto y Tareas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="cargar();">
                            <i class="fas fa-star me-2"></i>Proyectos Principales
                        </a>
                    </li>
                </ul>
                
                <div class="logo-container">
                    <img src="https://via.placeholder.com/50x50/c7a193/ffffff?text=SR" alt="SR Logo"/>
                </div>
            </div>
        </div>
    </nav>

    <div class="wrapper d-flex align-items-stretch">
        <!-- Sidebar elegante -->
        <nav id="sidebar">
            <div class="custom-menu">
                <button type="button" id="sidebarCollapse" class="btn btn-primary"></button>
            </div>
            
            <div class="img bg-wrap text-center py-4">
                <div class="user-logo">
                    <form action="#" method="post" enctype="multipart/form-data">
                        <div style="position: relative; display: inline-block;">
                            <img class="img" src="https://via.placeholder.com/100x100/756059/ffffff?text=User" id="image" alt="Usuario">
                            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="avatar.png">
                            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required>
                            <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
                            <button type="submit" id="subir" style="display: none;"></button>
                        </div>
                    </form>
                    <h1>Usuario Admin</h1>
                </div>
            </div>
            
            <ul class="list-unstyled components mb-5">
                <li class="active">
                    <a href="#" onclick="cargar();">
                        <span class="fa fa-home"></span> Home
                    </a>
                </li>
                <li>
                    <a href="#" onclick="cargar();">
                        <span class="fa fa-briefcase"></span> Clientes
                    </a>
                </li>
                <li>
                    <a href="#" onclick="cargar();">
                        <span class="fa fa-user-circle"></span> Empleados
                    </a>
                </li>
                <li>
                    <a href="#" onclick="cargar();">
                        <span class="fa fa-cogs"></span> Proyectos
                    </a>
                </li>
                <li>
                    <a href="#" onclick="cargar();">
                        <span class="fa fa-sign-out"></span> Cerrar Sesión
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Contenido principal -->
        <div id="content" class="p-4 p-md-5 pt-5 fade-in-up">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card" style="background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); border-radius: 20px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); border: 1px solid rgba(255,255,255,0.2);">
                            <div class="card-body p-5">
                                <h2 class="mb-4" style="color: var(--dark); font-weight: 700;">
                                    <i class="fas fa-tachometer-alt me-3" style="color: var(--primary);"></i>
                                    Dashboard Principal
                                </h2>
                                <p style="color: var(--accent); font-size: 1.1rem; line-height: 1.7;">
                                    Bienvenido al sistema de administración de proyectos SR. 
                                    Utiliza el menú lateral para navegar entre las diferentes secciones 
                                    y gestionar eficientemente todos los aspectos de tu empresa.
                                </p>
                                
                                <div class="row mt-4">
                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center" style="background: linear-gradient(135deg, var(--primary), var(--rust)); color: white; border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                            <div class="card-body">
                                                <i class="fas fa-users fa-2x mb-2"></i>
                                                <h5>Clientes</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center" style="background: linear-gradient(135deg, var(--accent), var(--brown)); color: white; border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                            <div class="card-body">
                                                <i class="fas fa-user-tie fa-2x mb-2"></i>
                                                <h5>Empleados</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center" style="background: linear-gradient(135deg, var(--rust), var(--dark-brown)); color: white; border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                            <div class="card-body">
                                                <i class="fas fa-project-diagram fa-2x mb-2"></i>
                                                <h5>Proyectos</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center" style="background: linear-gradient(135deg, var(--charcoal), var(--dark)); color: white; border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                            <div class="card-body">
                                                <i class="fas fa-chart-line fa-2x mb-2"></i>
                                                <h5>Reportes</h5>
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
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Funcionalidad del sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarCollapse && sidebar) {
                sidebarCollapse.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                });
            }

            // Funcionalidad de carga de imagen
            const icono = document.getElementById('icono');
            const archivo = document.getElementById('archivo');
            
            if (icono && archivo) {
                icono.addEventListener('click', function() {
                    archivo.click();
                });

                // Verificar soporte para File API
                if (window.File && window.FileReader && window.FileList && window.Blob) {
                    archivo.addEventListener('change', handleFileSelect, false);
                } else {
                    console.log('Las APIs de archivos no son completamente compatibles con este navegador.');
                }
            }

            function handleFileSelect(evt) {
                const f = evt.target.files[0];
                if (!f) return;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    const binaryData = e.target.result;
                    const base64String = window.btoa(binaryData);
                    const image = document.getElementById('image');
                    if (image) {
                        image.src = "data:image/jpeg;base64," + base64String;
                    }
                    
                    // Simular envío del formulario
                    const subirBtn = document.getElementById('subir');
                    if (subirBtn) {
                        subirBtn.click();
                    }
                };
                reader.readAsBinaryString(f);
            }
        });

        // Función de carga
        function cargar() {
            const content = document.getElementById('content');
            if (content) {
                content.innerHTML = `
                    <div class="loading">
                        <div class="spinner-border text-primary mb-3" role="status" style="color: var(--primary) !important;">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p>Un momento, por favor...</p>
                    </div>
                `;
                
                // Simular carga
                setTimeout(function() {
                    // Aquí se cargaría el contenido real
                    console.log('Contenido cargado');
                }, 1500);
            }
        }

        // Efectos de hover suaves
        document.addEventListener('mousemove', function(e) {
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                if (x >= 0 && y >= 0 && x <= rect.width && y <= rect.height) {
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = (y - centerY) / 10;
                    const rotateY = (centerX - x) / 10;
                    
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                } else {
                    card.style.transform = '';
                }
            });
        });
    </script>
</body>
</html>