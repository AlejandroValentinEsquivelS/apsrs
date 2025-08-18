@include('includes.headerEmpleado')

<style type="text/css">
  
  @media (max-width: 600px) {
  .imagen {
    width: 300px;
    height: 210px;
    margin-top: 5%;
    margin-left: 5%;
  }

  #cacarrusel_b{
   width: 300px;
    height: 210px;
    margin-top: 5%;
    margin-left: 3%; 
  }

}
</style>
<center>
 
<div id="carrusel_b"  onload="principal()">
    <ul class="photos_b">
        <li><img class="imagen" id="foto1" src="{{asset('/images/motivacion.jpg')}}"  width="793" height="593"/></li>
        <li><img class="imagen" id="foto2" src="{{asset('/images/motivacion2.jpg')}}" width="793" height="593"/></li>
        <li><img class="imagen" id="foto3" src="{{asset('/images/motivacion3.jpg')}}" width="793" height="593"/></li>
    </ul>
    <ul class="links_b">
        <li><a href="#foto1">-</a></li>
        <li><a href="#foto2">-</a></li>
        <li><a href="#foto3">-</a></li>
    </ul>
</div>
</center>


        <link rel="stylesheet" href="{{asset('/css/carrusel_b.css')}}">
        <script src="{{asset('/js/carrusel.js')}}"></script>



        <script>
  function principal() { // onload body
    new CarruselB({
      id: "carrusel_b",
      waiting: 7000, // milliseconds (false per desactivar)
    });
  }
</script>

<script> principal(); </script>

</div><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Panel de Control</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .dashboard-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .welcome-text {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 1.1rem;
            opacity: 0.8;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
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
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.6s ease;
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 20px;
        }

        .stat-icon.tasks { background: linear-gradient(45deg, #667eea, #764ba2); }
        .stat-icon.completed { background: linear-gradient(45deg, #56ab2f, #a8e6cf); }
        .stat-icon.hours { background: linear-gradient(45deg, #f093fb, #f5576c); }
        .stat-icon.projects { background: linear-gradient(45deg, #4facfe, #00f2fe); }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
            line-height: 1;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .main-content {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: #667eea;
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        .progress-bar {
            background: #f0f0f0;
            border-radius: 50px;
            height: 8px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 50px;
            transition: width 1.5s ease;
            animation: progressLoad 2s ease-in-out;
        }

        @keyframes progressLoad {
            0% { width: 0%; }
        }

        .task-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .task-item:hover {
            background: rgba(102, 126, 234, 0.05);
            border-radius: 10px;
            padding-left: 15px;
            margin-left: -15px;
            margin-right: -15px;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-status {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .status-pending { background: #ffc107; }
        .status-progress { background: #17a2b8; }
        .status-completed { background: #28a745; }

        .task-info {
            flex: 1;
        }

        .task-name {
            font-weight: 500;
            color: #333;
            margin-bottom: 3px;
        }

        .task-project {
            font-size: 0.85rem;
            color: #666;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: white;
            flex-shrink: 0;
        }

        .activity-icon.inicio { background: #28a745; }
        .activity-icon.pausa { background: #ffc107; }
        .activity-icon.completado { background: #17a2b8; }

        .activity-content {
            flex: 1;
        }

        .activity-action {
            font-weight: 500;
            color: #333;
            margin-bottom: 3px;
        }

        .activity-description {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 5px;
        }

        .activity-time {
            font-size: 0.75rem;
            color: #999;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .action-btn {
            padding: 15px 20px;
            border: none;
            border-radius: 12px;
            font-weight: 500;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .btn-secondary {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .floating-element {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .fade-in {
            animation: fadeIn 0.8s ease-out forwards;
            opacity: 0;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-up {
            animation: slideUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .productivity-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, #667eea 0deg, #764ba2 180deg, #f0f0f0 180deg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            position: relative;
        }

        .productivity-circle::before {
            content: '';
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            position: absolute;
        }

        .productivity-value {
            position: relative;
            z-index: 1;
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
            
            .welcome-text {
                font-size: 2rem;
            }
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(102, 126, 234, 0.3);
            border-radius: 50%;
            border-top-color: #667eea;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="header animate__animated animate__fadeInDown">
            <h1 class="welcome-text">¡Bienvenido de vuelta!</h1>
            <p class="subtitle">
                <i class="fas fa-clock"></i>
                {{ date('l, d F Y') }} • Aquí tienes un resumen de tu actividad
            </p>
        </div>

        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card floating-element animate__animated animate__fadeInUp animate__delay-1s">
                <div class="stat-icon tasks">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-number" id="totalTasks">{{ $estadisticas['total_tareas'] ?? 0 }}</div>
                <div class="stat-label">Tareas Totales</div>
            </div>

            <div class="stat-card floating-element animate__animated animate__fadeInUp animate__delay-2s">
                <div class="stat-icon completed">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number" id="completedTasks">{{ $estadisticas['tareas_completadas'] ?? 0 }}</div>
                <div class="stat-label">Completadas</div>
            </div>

            <div class="stat-card floating-element animate__animated animate__fadeInUp animate__delay-3s">
                <div class="stat-icon hours">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number" id="totalHours">{{ number_format($estadisticas['horas_trabajadas'] ?? 0, 1) }}</div>
                <div class="stat-label">Horas Trabajadas</div>
            </div>

            <div class="stat-card floating-element animate__animated animate__fadeInUp animate__delay-4s">
                <div class="stat-icon projects">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div class="stat-number" id="activeProjects">{{ $estadisticas['proyectos_activos'] ?? 0 }}</div>
                <div class="stat-label">Proyectos Activos</div>
            </div>
        </div>

        <!-- Contenido Principal -->
        <div class="content-grid">
            <!-- Columna Principal -->
            <div class="main-content">
                <!-- Gráfico de Productividad -->
                <div class="card slide-up">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line"></i>
                        Productividad Semanal
                    </h3>
                    <div class="chart-container">
                        <canvas id="productivityChart"></canvas>
                    </div>
                </div>

                <!-- Tareas Recientes -->
                <div class="card slide-up">
                    <h3 class="card-title">
                        <i class="fas fa-list-ul"></i>
                        Tareas Recientes
                    </h3>
                    <div id="recentTasks">
                        @if(isset($tareasRecientes) && count($tareasRecientes) > 0)
                            @foreach($tareasRecientes as $index => $tarea)
                            <div class="task-item animate__animated animate__fadeInLeft" style="animation-delay: {{ $index * 0.1 }}s">
                                <div class="task-status {{ $tarea->id_estatus == 3 ? 'status-completed' : ($tarea->id_estatus == 1 ? 'status-progress' : 'status-pending') }}"></div>
                                <div class="task-info">
                                    <div class="task-name">{{ $tarea->nombre ?? 'Tarea sin nombre' }}</div>
                                    <div class="task-project">Proyecto: {{ $tarea->nombre_proyecto ?? 'N/A' }}</div>
                                </div>
                            </div>
                            @endforeach
                        @else
                        <div class="task-item">
                            <div class="task-info">
                                <div class="task-name">No hay tareas recientes</div>
                                <div class="task-project">Comienza a trabajar en tus proyectos</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Productividad -->
                <div class="card slide-up">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt"></i>
                        Productividad
                    </h3>
                    <div class="productivity-circle">
                        <div class="productivity-value">{{ $estadisticas['productividad'] ?? 0 }}%</div>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $estadisticas['productividad'] ?? 0 }}%"></div>
                    </div>
                    <p style="text-align: center; color: #666; margin-top: 15px;">
                        Tareas completadas vs. totales
                    </p>
                </div>

                <!-- Actividad Reciente -->
                <div class="card slide-up">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i>
                        Actividad Reciente
                    </h3>
                    <div id="recentActivity">
                        @if(isset($actividadReciente) && count($actividadReciente) > 0)
                            @foreach($actividadReciente as $index => $actividad)
                            <div class="activity-item animate__animated animate__fadeInRight" style="animation-delay: {{ $index * 0.2 }}s">
                                <div class="activity-icon {{ $actividad['tipo'] }}">
                                    <i class="fas fa-{{ $actividad['tipo'] == 'inicio' ? 'play' : ($actividad['tipo'] == 'pausa' ? 'pause' : 'check') }}"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-action">{{ $actividad['accion'] }}</div>
                                    <div class="activity-description">{{ $actividad['descripcion'] }}</div>
                                    <div class="activity-time">{{ \Carbon\Carbon::parse($actividad['tiempo'])->diffForHumans() }}</div>
                                </div>
                            </div>
                            @endforeach
                        @else
                        <div class="activity-item">
                            <div class="activity-icon inicio">
                                <i class="fas fa-info"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-action">Sin actividad reciente</div>
                                <div class="activity-description">Comienza a trabajar para ver tu actividad</div>
                                <div class="activity-time">Ahora</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Acciones Rápidas -->
                <div class="card slide-up">
                    <h3 class="card-title">
                        <i class="fas fa-bolt"></i>
                        Acciones Rápidas
                    </h3>
                    <div class="quick-actions">
                        <a href="{{ route('cronometro.mostrar', ['id_filtro' => 0]) }}" class="action-btn btn-primary">
                            <i class="fas fa-play"></i>
                            Cronómetro
                        </a>
                        <a href="{{ route('tareas.inicioTarea', ['id_proyecto' => 1]) }}" class="action-btn btn-secondary">
                            <i class="fas fa-tasks"></i>
                            Mis Tareas
                        </a>
                        <a href="{{ route('reportes.empleados', ['id_empleado' => $empleado->id_empleado ?? 1]) }}" class="action-btn btn-secondary">
                            <i class="fas fa-chart-bar"></i>
                            Reportes
                        </a>
                        <a href="{{ route('proyectos.consultar.lider') }}" class="action-btn btn-primary">
                            <i class="fas fa-project-diagram"></i>
                            Proyectos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        // Animaciones de carga
        document.addEventListener('DOMContentLoaded', function() {
            // Animar números
            animateNumbers();
            
            // Inicializar gráficos
            initCharts();
            
            // Efectos de scroll
            initScrollEffects();
            
            // Actualizar datos cada 30 segundos
            setInterval(updateDashboard, 30000);
        });

        function animateNumbers() {
            const numbers = document.querySelectorAll('.stat-number');
            
            numbers.forEach(number => {
                const target = parseInt(number.textContent) || parseFloat(number.textContent) || 0;
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    
                    if (Number.isInteger(target)) {
                        number.textContent = Math.floor(current);
                    } else {
                        number.textContent = current.toFixed(1);
                    }
                }, 20);
            });
        }

        function initCharts() {
            const ctx = document.getElementById('productivityChart');
            if (!ctx) return;

            // Datos de ejemplo - en producción vendrían del backend
            const data = {
                labels: ['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'],
                datasets: [{
                    label: 'Horas Trabajadas',
                    data: [8, 7.5, 8, 6, 8, 4, 2],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            };

            const config = {
                type: 'line',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: '#667eea',
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 10,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#666',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#666',
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    elements: {
                        point: {
                            hoverBackgroundColor: '#764ba2'
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            };

            new Chart(ctx, config);
        }

        function initScrollEffects() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            document.querySelectorAll('.slide-up').forEach(el => {
                observer.observe(el);
            });
        }

        function updateDashboard() {
            // Aquí harías una llamada AJAX para actualizar los datos
            fetch('/dashboard/data')
                .then(response => response.json())
                .then(data => {
                    // Actualizar estadísticas
                    updateStats(data);
                    
                    // Actualizar actividad reciente
                    updateRecentActivity(data);
                    
                    // Mostrar indicador de actualización
                    showUpdateIndicator();
                })
                .catch(error => {
                    console.log('Error actualizando dashboard:', error);
                });
        }

        function updateStats(data) {
            // Animar cambios en las estadísticas
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    card.style.transform = 'scale(1)';
                }, 200);
            });
        }

        function updateRecentActivity(data) {
            // Actualizar lista de actividad reciente
            const activityContainer = document.getElementById('recentActivity');
            if (activityContainer) {
                // Efecto de fade out/in
                activityContainer.style.opacity = '0.5';
                setTimeout(() => {
                    activityContainer.style.opacity = '1';
                }, 300);
            }
        }

        function showUpdateIndicator() {
            // Crear y mostrar indicador de actualización
            const indicator = document.createElement('div');
            indicator.innerHTML = '<i class="fas fa-sync-alt"></i> Actualizado';
            indicator.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(45deg, #28a745, #20c997);
                color: white;
                padding: 10px 20px;
                border-radius: 25px;
                font-size: 0.9rem;
                font-weight: 500;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
                z-index: 1000;
                opacity: 0;
                transform: translateX(100px);
                transition: all 0.3s ease;
            `;
            
            document.body.appendChild(indicator);
            
            setTimeout(() => {
                indicator.style.opacity = '1';
                indicator.style.transform = 'translateX(0)';
            }, 100);
            
            setTimeout(() => {
                indicator.style.opacity = '0';
                indicator.style.transform = 'translateX(100px)';
                setTimeout(() => {
                    document.body.removeChild(indicator);
                }, 300);
            }, 3000);
        }

        // Efectos de hover mejorados
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Animación de pulso para tareas en progreso
        document.querySelectorAll('.status-progress').forEach(status => {
            setInterval(() => {
                status.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    status.style.transform = 'scale(1)';
                }, 300);
            }, 2000);
        });

        // Efecto de partículas de fondo (opcional)
        function createParticles() {
            const particlesContainer = document.createElement('div');
            particlesContainer.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: -1;
                overflow: hidden;
            `;
            
            document.body.appendChild(particlesContainer);
            
            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.style.cssText = `
                    position: absolute;
                    width: 4px;
                    height: 4px;
                    background: rgba(102, 126, 234, 0.3);
                    border-radius: 50%;
                    animation: float ${Math.random() * 3 + 2}s ease-in-out infinite;
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    animation-delay: ${Math.random() * 2}s;
                `;
                
                particlesContainer.appendChild(particle);
            }
        }

        // Inicializar partículas después de cargar la página
        setTimeout(createParticles, 1000);

        // Actualización de tiempo real
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-ES', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            
            // Si hay un elemento para mostrar la hora
            const timeElement = document.querySelector('.current-time');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }

        setInterval(updateTime, 1000);

        // Notificaciones de tareas
        function checkTaskDeadlines() {
            // Aquí verificarías deadlines de tareas y mostrarías notificaciones
            // Esta es una función de ejemplo
        }

        setInterval(checkTaskDeadlines, 60000); // Cada minuto
    </script>
</body>
</html>