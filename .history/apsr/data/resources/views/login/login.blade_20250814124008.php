<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - APSR</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" href="{{asset('/images/logo_cac.png')}}" type="image/png" />
    
    <style>
        :root {
            /* Colores inspirados en la tesorería */
            --bg-primary: #f8fafc;
            --bg-secondary: #34495e;
            --bg-tertiary: #3a5169;
            --bg-card: #ffffff;
            --bg-elevated: #ffffff;
            --bg-hover: #e2e8f0;
            
            /* Colores de texto actualizados */
            --text-primary: #334155;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --text-white: #ffffff;
            
            /* Colores de acento similares a la tesorería */
            --primary-color: #3b82f6;
            --primary-light: #60a5fa;
            --primary-dark: #1e40af;
            --accent-teal: #14b8a6;
            --accent-emerald: #10b981;
            --accent-orange: #f97316;
            --accent-red: #ef4444;
            --accent-blue: #0ea5e9;
            
            /* Bordes y sombras más suaves */
            --border-color: #e2e8f0;
            --border-light: #cbd5e1;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.1);
            
            /* Border radius más sutil */
            --radius: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            
            /* Transiciones */
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-fast: all 0.15s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%);
            color: var(--text-primary);
            line-height: 1.6;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            height: 100vh;
            position: relative;
        }

        /* Contenedor de partículas */
        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
            pointer-events: none;
        }

        /* Contenedor principal */
        .contener {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .row {
            width: 100%;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .col-12 {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }

        /* Card del login */
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: var(--radius-xl);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.05);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            position: relative;
            overflow: hidden;
            animation: slideInFromBottom 0.8s ease-out;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-teal));
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
        }

        /* Header del login */
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
            animation: slideInFromTop 0.8s ease-out 0.2s both;
        }

        .login-header h3 {
            color: var(--text-primary);
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .login-header p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            font-weight: 400;
        }

        /* Formulario */
        .login-form {
            animation: slideInFromBottom 0.8s ease-out 0.4s both;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            color: var(--text-muted);
            z-index: 5;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 0.875rem 1rem 0.875rem 3rem;
            font-weight: 400;
            transition: var(--transition);
            color: var(--text-primary);
            width: 100%;
            font-size: 0.95rem;
        }

        .form-control:focus {
            background: var(--bg-card);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            color: var(--text-primary);
            outline: none;
        }

        .form-control:focus + .input-icon,
        .form-control:not(:placeholder-shown) + .input-icon {
            color: var(--primary-color);
            transform: scale(1.1);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        /* Password field específico */
        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            z-index: 10;
            transition: var(--transition);
            padding: 0.5rem;
            border-radius: var(--radius);
        }

        .password-toggle:hover {
            color: var(--primary-color);
            background: var(--bg-hover);
        }

        .password-toggle:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* Validación */
        .valid-feedback,
        .invalid-feedback {
            display: none !important;
        }

        .form-control.is-valid {
            border-color: var(--accent-emerald);
        }

        .form-control.is-invalid {
            border-color: var(--accent-red);
        }

        /* Botón principal */
        .btn-login {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: var(--radius);
            color: white;
            font-weight: 600;
            padding: 1rem 2rem;
            width: 100%;
            font-size: 1rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            margin-top: 1rem;
            cursor: pointer;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transition: all 0.6s ease;
            transform: translate(-50%, -50%);
        }

        .btn-login:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            background: linear-gradient(135deg, var(--primary-dark), #1e3a8a);
        }

        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-login:active {
            transform: translateY(-1px) scale(1.01);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-login:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            outline: none;
        }

        /* Animación de ripple para el click */
        @keyframes ripple {
            0% {
                transform: translate(-50%, -50%) scale(0);
                opacity: 1;
            }
            100% {
                transform: translate(-50%, -50%) scale(4);
                opacity: 0;
            }
        }

        .btn-login.clicked::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: ripple 0.6s ease-out;
            pointer-events: none;
        }

        /* Link de recuperar contraseña */
        .forgot-password {
            text-align: center;
            margin-top: 1.5rem;
            animation: slideInFromBottom 0.8s ease-out 0.6s both;
        }

        .forgot-password a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
            position: relative;
        }

        .forgot-password a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 50%;
            background: var(--primary-color);
            transition: var(--transition);
            transform: translateX(-50%);
        }

        .forgot-password a:hover {
            color: var(--primary-dark);
            text-decoration: none;
        }

        .forgot-password a:hover::after {
            width: 100%;
        }

        /* Alerta de éxito */
        .alert {
            border: none;
            border-radius: var(--radius);
            padding: 1rem 1.25rem;
            margin-top: 1rem;
            font-weight: 500;
            animation: slideInFromBottom 0.5s ease-out;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #047857;
            border-left: 4px solid var(--accent-emerald);
        }

        /* Animaciones */
        @keyframes slideInFromBottom {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInFromTop {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .contener {
                padding: 1rem;
            }
            
            .login-card {
                padding: 2rem;
                max-width: 100%;
            }
            
            .login-header h3 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 1.5rem;
            }
            
            .form-control {
                font-size: 16px; /* Previene zoom en iOS */
            }
        }

        /* Estados de carga */
        .loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .loading .btn-login {
            background: var(--text-muted);
            cursor: not-allowed;
        }

        /* Mejoras de accesibilidad */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Focus visible para navegación por teclado */
        .form-control:focus-visible,
        .btn-login:focus-visible,
        .forgot-password a:focus-visible {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }
    </style>
</head>

<body>
    <!-- Contenedor de partículas -->
    <div id="particles-js"></div>

    <div class="contener">
        <div class="row justify-content-center w-100">
            <div class="col-12">
                <div class="login-card">
                    <div class="login-header">
                        <h3>Iniciar Sesión</h3>
                        <p>Administración de proyectos SR</p>
                    </div>
                    
                    <div class="login-form">
                        <form action="{{URL::to('/login')}}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf
                            
                            <div class="form-group">
                                <label for="usuario">Usuario</label>
                                <div class="input-wrapper">
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="usuario" 
                                        name="usuario" 
                                        autocomplete="username" 
                                        placeholder="Ingresa tu usuario"
                                        required
                                    >
                                    <i class="fas fa-user input-icon" aria-hidden="true"></i>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Contraseña</label>
                                <div class="input-wrapper password-wrapper">
                                    <input 
                                        type="password" 
                                        class="form-control" 
                                        id="password" 
                                        name="password" 
                                        autocomplete="current-password" 
                                        placeholder="Ingresa tu contraseña"
                                        required
                                    >
                                    <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                                    <button 
                                        type="button" 
                                        class="password-toggle" 
                                        onclick="togglePassword()"
                                        aria-label="Mostrar/ocultar contraseña"
                                    >
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-login" id="inicioSesion">
                                <span class="btn-text">Iniciar Sesión</span>
                            </button>
                            
                            <div class="forgot-password">
                                <a href="{{ url('/recuperarPassword') }}">¿Olvidaste tu contraseña?</a>
                            </div>
                        </form>
                    </div>
                    
                    @if(session('mensaje'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('mensaje') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/particles.js/2.0.0/particles.min.js"></script>

    <script>
        // Inicializar partículas
        document.addEventListener('DOMContentLoaded', function() {
            particlesJS('particles-js', {
                "particles": {
                    "number": { 
                        "value": 150, 
                        "density": { "enable": true, "value_area": 800 } 
                    },
                    "color": { "value": "#3b82f6" },
                    "shape": { 
                        "type": "circle",
                        "stroke": {
                            "width": 0,
                            "color": "#000000"
                        }
                    },
                    "opacity": { 
                        "value": 0.4,
                        "random": false,
                        "anim": {
                            "enable": false,
                            "speed": 1,
                            "opacity_min": 0.1,
                            "sync": false
                        }
                    },
                    "size": { 
                        "value": 3,
                        "random": true,
                        "anim": {
                            "enable": false,
                            "speed": 40,
                            "size_min": 0.1,
                            "sync": false
                        }
                    },
                    "line_linked": { 
                        "enable": true, 
                        "distance": 150, 
                        "color": "#60a5fa", 
                        "opacity": 0.3, 
                        "width": 1 
                    },
                    "move": { 
                        "enable": true, 
                        "speed": 2,
                        "direction": "none",
                        "random": false,
                        "straight": false,
                        "out_mode": "out",
                        "bounce": false,
                        "attract": {
                            "enable": false,
                            "rotateX": 600,
                            "rotateY": 1200
                        }
                    }
                },
                "interactivity": {
                    "detect_on": "canvas",
                    "events": {
                        "onhover": { "enable": true, "mode": "repulse" },
                        "onclick": { "enable": true, "mode": "push" }
                    },
                    "modes": {
                        "grab": {
                            "distance": 140,
                            "line_linked": {
                                "opacity": 1
                            }
                        },
                        "bubble": {
                            "distance": 400,
                            "size": 40,
                            "duration": 2,
                            "opacity": 8,
                            "speed": 3
                        },
                        "repulse": { "distance": 120, "duration": 0.4 },
                        "push": { "particles_nb": 4 },
                        "remove": { "particles_nb": 2 }
                    }
                },
                "retina_detect": true
            });
        });

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Form validation
        (function() {
            'use strict';
            
            const forms = document.querySelectorAll('.needs-validation');
            
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    const submitBtn = form.querySelector('.btn-login');
                    const btnText = submitBtn.querySelector('.btn-text');
                    
                    // Agregar efecto de ripple al hacer click
                    submitBtn.classList.add('clicked');
                    setTimeout(() => submitBtn.classList.remove('clicked'), 600);
                    
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        // Mostrar estado de carga
                        form.classList.add('loading');
                        btnText.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Iniciando sesión...';
                    }
                    
                    form.classList.add('was-validated');
                }, false);
            });
            
            // Real-time validation
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.checkValidity()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                });
            });
        })();

        // Mejorar la experiencia de usuario
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-focus en el primer campo
            document.getElementById('usuario').focus();
            
            // Prevenir envío múltiple del formulario
            let isSubmitting = false;
            document.querySelector('form').addEventListener('submit', function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return false;
                }
                isSubmitting = true;
            });
            
            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && e.target.matches('input')) {
                    const form = e.target.closest('form');
                    const inputs = Array.from(form.querySelectorAll('input[required]'));
                    const currentIndex = inputs.indexOf(e.target);
                    
                    if (currentIndex < inputs.length - 1) {
                        e.preventDefault();
                        inputs[currentIndex + 1].focus();
                    }
                }
            });
        });
    </script>
</body>
</html>