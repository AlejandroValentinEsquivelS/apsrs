<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Empleado</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            /* Colores que combinan con el header */
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --bg-gradient-light: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            
            --text-primary: #334155;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --text-white: #ffffff;
            
            --primary-color: #3b82f6;
            --primary-light: #60a5fa;
            --accent-teal: #14b8a6;
            --accent-emerald: #10b981;
            --accent-purple: #8b5cf6;
            --accent-pink: #ec4899;
            
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.1);
            
            --radius: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            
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
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Fondo animado sutil */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(59, 130, 246, 0.05) 0%, transparent 50%);
            z-index: -1;
            animation: backgroundFloat 20s ease-in-out infinite;
        }

        @keyframes backgroundFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(-30px, -30px) rotate(1deg); }
            66% { transform: translate(30px, -20px) rotate(-1deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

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

        /* Header de bienvenida */
        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            animation: slideInFromTop 1s ease-out 0.2s both;
        }

        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--bg-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .welcome-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            font-weight: 400;
        }

        /* Tarjeta principal del perfil */
        .profile-card {
            background: var(--bg-card);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
            animation: scaleIn 0.8s ease-out 0.4s both;
            position: relative;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--bg-gradient);
            animation: shimmer 3s infinite;
            background-size: 200% 100%;
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        .profile-header {
            background: var(--bg-gradient-light);
            padding: 2.5rem;
            text-align: center;
            position: relative;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            border: 4px solid white;
            box-shadow: var(--shadow-lg);
            background: var(--bg-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            font-weight: 600;
            animation: bounceIn 1s ease-out 0.6s both;
            position: relative;
            overflow: hidden;
        }

        .profile-avatar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: rotate(45deg);
            animation: avatarShine 3s ease-in-out infinite;
        }

        @keyframes avatarShine {
            0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }
            50% {
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .profile-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            animation: fadeInUp 0.8s ease-out 0.8s both;
        }

        .profile-role {
            font-size: 1rem;
            color: var(--text-secondary);
            font-weight: 500;
            background: var(--bg-card);
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            display: inline-block;
            animation: fadeInUp 0.8s ease-out 1s both;
        }

        /* Información de contacto */
        .contact-info {
            padding: 2rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 1.5rem;
            background: var(--bg-primary);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            animation: slideInFromBottom 0.6s ease-out both;
            position: relative;
            overflow: hidden;
        }

        .info-item:nth-child(1) { animation-delay: 1.2s; }
        .info-item:nth-child(2) { animation-delay: 1.4s; }
        .info-item:nth-child(3) { animation-delay: 1.6s; }

        .info-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--bg-gradient);
            transition: var(--transition);
        }

        .info-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-light);
        }

        .info-item:hover::before {
            width: 100%;
            opacity: 0.05;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-right: 1rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .info-icon.email {
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-emerald));
        }

        .info-icon.phone {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
        }

        .info-icon.user {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        }

        .info-icon::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transition: all 0.3s ease;
            transform: translate(-50%, -50%);
        }

        .info-item:hover .info-icon::before {
            width: 100px;
            height: 100px;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--text-primary);
            font-weight: 600;
        }

        /* Estadísticas rápidas */
        .stats-section {
            margin-top: 2rem;
            animation: fadeInUp 0.8s ease-out 1.8s both;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            background: var(--bg-card);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--bg-gradient);
            transform: scaleX(0);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            background: var(--bg-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.9rem;
        }

        /* Animaciones adicionales */
        @keyframes slideInFromTop {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .welcome-title {
                font-size: 2rem;
            }

            .profile-header {
                padding: 2rem 1rem;
            }

            .contact-info {
                padding: 1rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Efectos de partículas flotantes */
        .floating-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: var(--primary-color);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .particle:nth-child(1) {
            width: 8px;
            height: 8px;
            top: 20%;
            left: 20%;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            width: 6px;
            height: 6px;
            top: 60%;
            left: 80%;
            animation-delay: 2s;
        }

        .particle:nth-child(3) {
            width: 10px;
            height: 10px;
            top: 80%;
            left: 30%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            33% {
                transform: translateY(-20px) rotate(120deg);
            }
            66% {
                transform: translateY(10px) rotate(240deg);
            }
        }
    </style>
</head>
<body>
    <!-- Partículas flotantes de fondo -->
    <div class="floating-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="container">
        <!-- Sección de bienvenida -->
        <div class="welcome-section">
            <h1 class="welcome-title">¡Bienvenido de vuelta!</h1>
            <p class="welcome-subtitle">Tu espacio personal de trabajo</p>
        </div>

        <!-- Tarjeta principal del perfil -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <!-- Las iniciales se generarán dinámicamente -->
                    JD
                </div>
                <h2 class="profile-name">Juan Pérez Martínez</h2>
                <span class="profile-role">Empleado</span>
            </div>

            <div class="contact-info">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icon user">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Nombre Completo</div>
                            <div class="info-value">Juan Pérez Martínez</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon email">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Correo Electrónico</div>
                            <div class="info-value">juan.perez@empresa.com</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon phone">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Teléfono</div>
                            <div class="info-value">+52 55 1234 5678</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas rápidas -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">15</div>
                    <div class="stat-label">Tareas Completadas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">3</div>
                    <div class="stat-label">Proyectos Activos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Eficiencia</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">42h</div>
                    <div class="stat-label">Horas Trabajadas</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Función para generar iniciales a partir del nombre completo
        function generateInitials(fullName) {
            return fullName
                .split(' ')
                .map(name => name.charAt(0))
                .join('')
                .toUpperCase()
                .slice(0, 2);
        }

        // Función para animar números
        function animateNumbers() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(element => {
                const finalValue = element.textContent;
                const isPercentage = finalValue.includes('%');
                const isTime = finalValue.includes('h');
                const numericValue = parseInt(finalValue.replace(/[^\d]/g, ''));
                
                let currentValue = 0;
                const increment = numericValue / 50; // Duración de la animación
                
                const timer = setInterval(() => {
                    currentValue += increment;
                    
                    if (currentValue >= numericValue) {
                        currentValue = numericValue;
                        clearInterval(timer);
                    }
                    
                    let displayValue = Math.floor(currentValue);
                    if (isPercentage) displayValue += '%';
                    if (isTime) displayValue += 'h';
                    
                    element.textContent = displayValue;
                }, 30);
            });
        }

        // Función para crear efectos de partículas adicionales al hacer hover
        function createHoverEffect(element) {
            element.addEventListener('mouseenter', function() {
                // Crear partículas temporales
                for (let i = 0; i < 5; i++) {
                    const particle = document.createElement('div');
                    particle.style.cssText = `
                        position: absolute;
                        width: 4px;
                        height: 4px;
                        background: var(--primary-color);
                        border-radius: 50%;
                        pointer-events: none;
                        z-index: 1000;
                        opacity: 0.7;
                    `;
                    
                    const rect = element.getBoundingClientRect();
                    particle.style.left = (rect.left + Math.random() * rect.width) + 'px';
                    particle.style.top = (rect.top + Math.random() * rect.height) + 'px';
                    
                    document.body.appendChild(particle);
                    
                    // Animar la partícula
                    particle.animate([
                        { transform: 'translateY(0) scale(1)', opacity: 0.7 },
                        { transform: 'translateY(-20px) scale(0)', opacity: 0 }
                    ], {
                        duration: 800,
                        easing: 'ease-out'
                    }).addEventListener('finish', () => {
                        particle.remove();
                    });
                }
            });
        }

        // Inicializar cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            // Animar números con retraso
            setTimeout(animateNumbers, 2000);
            
            // Agregar efectos hover a las tarjetas
            const infoItems = document.querySelectorAll('.info-item');
            const statCards = document.querySelectorAll('.stat-card');
            
            [...infoItems, ...statCards].forEach(createHoverEffect);
            
            // Actualizar iniciales (esto se reemplazaría con datos reales de PHP)
            const fullName = document.querySelector('.profile-name').textContent;
            const initials = generateInitials(fullName);
            document.querySelector('.profile-avatar').textContent = initials;
        });
    </script>
</body>
</html>