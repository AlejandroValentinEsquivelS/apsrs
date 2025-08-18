@include('includes.headerEmpleado')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portal Empleado</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            color: #333;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 3rem;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            animation: slideDown 0.8s ease-out;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        .header-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 5px solid;
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease-out both;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
            transition: left 0.5s;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:nth-child(1) {
            border-left-color: #4CAF50;
            animation-delay: 0.1s;
        }

        .stat-card:nth-child(2) {
            border-left-color: #2196F3;
            animation-delay: 0.2s;
        }

        .stat-card:nth-child(3) {
            border-left-color: #FF9800;
            animation-delay: 0.3s;
        }

        .stat-card:nth-child(4) {
            border-left-color: #9C27B0;
            animation-delay: 0.4s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            animation: pulse 2s ease-in-out infinite;
        }

        .stat-card:nth-child(1) .stat-icon {
            background: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: rgba(33, 150, 243, 0.1);
            color: #2196F3;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: rgba(255, 152, 0, 0.1);
            color: #FF9800;
        }

        .stat-card:nth-child(4) .stat-icon {
            background: rgba(156, 39, 176, 0.1);
            color: #9C27B0;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .stat-change {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #4CAF50;
        }

        /* Action Cards */
        .actions-section {
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            text-align: center;
            color: #333;
            position: relative;
            animation: fadeInUp 1s ease-out both;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .action-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease-out both;
            position: relative;
            overflow: hidden;
        }

        .action-card:nth-child(1) { animation-delay: 0.1s; }
        .action-card:nth-child(2) { animation-delay: 0.2s; }
        .action-card:nth-child(3) { animation-delay: 0.3s; }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .action-card:hover::before {
            transform: scaleX(1);
        }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .action-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            animation: bounceIn 1s ease-out both;
        }

        .action-card:nth-child(2) .action-icon {
            background: linear-gradient(135deg, #4CAF50, #45a049);
        }

        .action-card:nth-child(3) .action-icon {
            background: linear-gradient(135deg, #FF9800, #f57c00);
        }

        .action-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .action-description {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .action-button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .action-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transition: all 0.3s ease;
            transform: translate(-50%, -50%);
        }

        .action-button:hover::before {
            width: 300px;
            height: 300px;
        }

        .action-button:hover {
            transform: scale(1.05);
        }

        /* Recent Activity */
        .activity-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            animation: fadeInUp 1s ease-out 0.5s both;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: #f8f9fa;
            transform: translateX(10px);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            color: #666;
            font-size: 0.9rem;
        }

        /* Animations */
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

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3) rotate(-10deg);
            }
            50% {
                opacity: 1;
                transform: scale(1.1) rotate(5deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Floating elements */
        .floating-element {
            position: fixed;
            pointer-events: none;
            z-index: 1;
        }

        .floating-1 {
            top: 20%;
            right: 10%;
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-radius: 50%;
            animation: float1 6s ease-in-out infinite;
        }

        .floating-2 {
            bottom: 20%;
            left: 5%;
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, rgba(76, 175, 80, 0.1), rgba(69, 160, 73, 0.1));
            border-radius: 50%;
            animation: float2 8s ease-in-out infinite;
        }

        @keyframes float1 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(20px, -20px) rotate(90deg); }
            50% { transform: translate(-10px, -40px) rotate(180deg); }
            75% { transform: translate(-30px, -10px) rotate(270deg); }
        }

        @keyframes float2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.2); }
            66% { transform: translate(-20px, 20px) scale(0.8); }
        }
    </style>
</head>
<body>
    <!-- Floating elements -->
    <div class="floating-element floating-1"></div>
    <div class="floating-element floating-2"></div>

    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                <h1>¡Bienvenido, <?php echo $data['nombreCompleto']; ?>!</h1>
                <p id="current-date">Hoy es un gran día para ser productivo</p>
            </div>
        </header>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-number"><?php echo $data['tareasCompletadas']; ?></div>
                <div class="stat-label">Tareas Completadas</div>
                <div class="stat-change">
                    ↗ Excelente trabajo
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-number"><?php echo $data['tareasPendientes']; ?></div>
                <div class="stat-label">Tareas Pendientes</div>
                <div class="stat-change">
                    → Mantente enfocado
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-number"><?php echo $data['proyectosActivos']; ?></div>
                <div class="stat-label">Proyectos Activos</div>
                <div class="stat-change">
                    ↗ Colaboración activa
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⏰</div>
                <div class="stat-number"><?php echo $data['horasTrabajadas']; ?>h</div>
                <div class="stat-label">Horas Trabajadas</div>
                <div class="stat-change">
                    ↗ Tiempo registrado
                </div>
            </div>
        </div>

        <!-- Actions Section -->
        <section class="actions-section">
            <h2 class="section-title">Acciones Rápidas</h2>
            
            <div class="actions-grid">
                <div class="action-card">
                    <div class="action-icon">📋</div>
                    <h3 class="action-title">Mis Tareas</h3>
                    <p class="action-description">
                        Administra y supervisa todas tus tareas asignadas. Inicia, pausa y completa tus actividades.
                    </p>
                    <button class="action-button" onclick="window.location.href='/cronometro/mostrar/1'">>
                        Ver Tareas
                    </button>
                </div>
                
                <div class="action-card">
                    <div class="action-icon">⏱️</div>
                    <h3 class="action-title">Cronómetro</h3>
                    <p class="action-description">
                        Controla el tiempo de trabajo en tus tareas. Registra el tiempo invertido en cada actividad.
                    </p>
                    <button class="action-button" onclick="startTimer()">
                        Iniciar Cronómetro
                    </button>
                </div>
                
                <div class="action-card">
                    <div class="action-icon">📈</div>
                    <h3 class="action-title">Mi Desempeño</h3>
                    <p class="action-description">
                        Revisa tus estadísticas de productividad y el tiempo invertido en diferentes proyectos.
                    </p>
                    <button class="action-button" onclick="showPerformance()">
                        Ver Reporte
                    </button>
                </div>
            </div>
        </section>

        <!-- Recent Activity -->
        <section class="activity-section">
            <h2 class="section-title">Actividad Reciente</h2>
            
            <div id="activity-list">
                <?php if(!empty($data['actividadReciente'])): ?>
                    <?php foreach(array_slice($data['actividadReciente'], 0, 5) as $index => $actividad): ?>
                        <div class="activity-item">
                            <div class="activity-icon" style="background: <?php 
                                if($actividad->id_estatus == 3 || $actividad->id_estatus == 6) {
                                    echo 'rgba(76, 175, 80, 0.1); color: #4CAF50;">✓';
                                } elseif($actividad->id_estatus == 2) {
                                    echo 'rgba(33, 150, 243, 0.1); color: #2196F3;">▶';
                                } else {
                                    echo 'rgba(255, 152, 0, 0.1); color: #FF9800;">📋';
                                }
                            ?></div>
                            <div class="activity-content">
                                <div class="activity-title">
                                    <?php echo htmlspecialchars($actividad->nombre_tarea ?? 'Tarea'); ?> - 
                                    <?php echo htmlspecialchars($actividad->nombre_proyecto ?? 'Proyecto'); ?>
                                </div>
                                <div class="activity-time">
                                    Estado: <?php 
                                        if($actividad->id_estatus == 1) echo 'Pendiente';
                                        elseif($actividad->id_estatus == 2) echo 'En proceso';
                                        elseif($actividad->id_estatus == 3) echo 'Completada';
                                        elseif($actividad->id_estatus == 6) echo 'Finalizada';
                                        else echo 'Otro estado';
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: rgba(33, 150, 243, 0.1); color: #2196F3;">🎯</div>
                        <div class="activity-content">
                            <div class="activity-title">¡Listo para comenzar!</div>
                            <div class="activity-time">No hay actividad reciente</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <script>
        // Configurar fecha actual
        document.getElementById('current-date').textContent = 
            'Hoy es ' + new Date().toLocaleDateString('es-ES', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });

        function startTimer() {
            // Redirigir al cronómetro del empleado
            window.location.href = '/cronometro/mostrar/1';
        }

        function showPerformance() {
            // Redirigir al reporte del empleado
            const empleadoId = <?php echo $data['idUsuario']; ?>;
            window.location.href = '/reportes/empleados/' + empleadoId;
        }

        // Cargar datos al iniciar
        document.addEventListener('DOMContentLoaded', function() {
            // Los datos ya están cargados desde PHP, solo añadir efectos
            
            // Añadir efecto de hover a las cards
            const cards = document.querySelectorAll('.stat-card, .action-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });

        // Actualizar actividad cada 30 segundos (simulado)
        setInterval(() => {
            const activityList = document.getElementById('activity-list');
            const activities = [
                'Tarea iniciada',
                'Tiempo registrado',
                'Pausa tomada',
                'Tarea completada',
                'Revisión solicitada'
            ];
            
            // Esto sería reemplazado por llamadas AJAX reales a tu API
            console.log('Actualizando actividad...');
        }, 30000);
    </script>
</body>
</html>