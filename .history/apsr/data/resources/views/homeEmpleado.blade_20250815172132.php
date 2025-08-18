@include('includes.headerEmpleado')

@include('includes.headerEmpleado')

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Panel de Empleado</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.8s ease-out;
        }

        .welcome-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        .welcome-text h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .welcome-text p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .employee-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .info-item {
            background: rgba(255, 255, 255, 0.7);
            padding: 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .info-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #2980b9);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .stat-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            position: relative;
        }

        .stat-icon.tasks {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        .stat-icon.completed {
            background: linear-gradient(135deg, #27ae60, #229954);
        }

        .stat-icon.pending {
            background: linear-gradient(135deg, #f39c12, #d68910);
        }

        .stat-icon.hours {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            display: block;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .recent-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 1s ease-out;
        }

        .section-title {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-title i {
            color: #667eea;
        }

        .task-list {
            display: grid;
            gap: 15px;
        }

        .task-item {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            padding: 20px;
            border-left: 4px solid;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-item.pending {
            border-left-color: #f39c12;
        }

        .task-item.in-progress {
            border-left-color: #3498db;
        }

        .task-item.completed {
            border-left-color: #27ae60;
        }

        .task-item.paused {
            border-left-color: #e67e22;
        }

        .task-item.returned {
            border-left-color: #e74c3c;
        }

        .task-item.reviewed {
            border-left-color: #2ecc71;
        }

        .task-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .task-info h4 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .task-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .task-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef5e7;
            color: #d68910;
        }

        .status-in-progress {
            background: #ebf3fd;
            color: #2980b9;
        }

        .status-completed {
            background: #eafaf1;
            color: #229954;
        }

        .status-paused {
            background: #fdf2e9;
            color: #d35400;
        }

        .status-returned {
            background: #fadbd8;
            color: #c0392b;
        }

        .status-reviewed {
            background: #d5f4e6;
            color: #27ae60;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .action-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .action-btn i {
            font-size: 1.5rem;
        }

        .progress-ring {
            width: 60px;
            height: 60px;
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .progress-ring circle {
            fill: none;
            stroke: rgba(255, 255, 255, 0.3);
            stroke-width: 3;
        }

        .progress-ring .progress {
            stroke: white;
            stroke-linecap: round;
            transition: stroke-dasharray 0.5s ease;
        }

        .no-tasks {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }

        .no-tasks i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #bdc3c7;
        }

        .update-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .update-indicator.show {
            opacity: 1;
        }

        /* Animaciones */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .welcome-section {
                flex-direction: column;
                text-align: center;
            }

            .welcome-text h1 {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .employee-info {
                grid-template-columns: 1fr;
            }

            .task-item {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="update-indicator" id="updateIndicator">
        <i class="fas fa-sync-alt"></i> Datos actualizados
    </div>

    <div class="container">
        <!-- Header con información del empleado -->
        <div class="header">
            <div class="welcome-section">
                <div class="avatar">
                    {{ strtoupper(substr($empleado->nombre, 0, 1) . substr($empleado->apPaterno, 0, 1)) }}
                </div>
                <div class="welcome-text">
                    <h1>¡Bienvenido, {{ $empleado->nombre }} {{ $empleado->apPaterno }}!</h1>
                    <p>Esperamos que tengas un día productivo</p>
                </div>
            </div>
            
            <div class="employee-info">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <strong>Email:</strong> {{ $empleado->correo }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <strong>Teléfono:</strong> {{ $empleado->telefono }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div>
                        <strong>Puesto:</strong> {{ $puesto }}
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <strong>Área:</strong> {{ $area }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon tasks">
                    <i class="fas fa-tasks"></i>
                    <svg class="progress-ring" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="16"></circle>
                        <circle cx="18" cy="18" r="16" class="progress" 
                                stroke-dasharray="{{ $estadisticas['total'] > 0 ? 100 : 0 }}, 100" 
                                transform="rotate(-90 18 18)"></circle>
                    </svg>
                </div>
                <span class="stat-number" data-target="{{ $estadisticas['total'] }}">0</span>
                <div class="stat-label">Total de Tareas</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon completed">
                    <i class="fas fa-check-circle"></i>
                    <svg class="progress-ring" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="16"></circle>
                        <circle cx="18" cy="18" r="16" class="progress" 
                                stroke-dasharray="{{ $estadisticas['porcentaje_completadas'] }}, 100" 
                                transform="rotate(-90 18 18)"></circle>
                    </svg>
                </div>
                <span class="stat-number" data-target="{{ $estadisticas['completadas'] }}">0</span>
                <div class="stat-label">Tareas Completadas ({{ $estadisticas['porcentaje_completadas'] }}%)</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                    <svg class="progress-ring" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="16"></circle>
                        <circle cx="18" cy="18" r="16" class="progress" 
                                stroke-dasharray="{{ $estadisticas['porcentaje_pendientes'] }}, 100" 
                                transform="rotate(-90 18 18)"></circle>
                    </svg>
                </div>
                <span class="stat-number" data-target="{{ $estadisticas['pendientes'] + $estadisticas['en_proceso'] + $estadisticas['pausadas'] }}">0</span>
                <div class="stat-label">Tareas Pendientes</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon hours">
                    <i class="fas fa-business-time"></i>
                    <svg class="progress-ring" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="16"></circle>
                        <circle cx="18" cy="18" r="16" class="progress" 
                                stroke-dasharray="{{ min(($horasTrabajadas['total_decimal'] / 200) * 100, 100) }}, 100" 
                                transform="rotate(-90 18 18)"></circle>
                    </svg>
                </div>
                <span class="stat-number" data-target="{{ $horasTrabajadas['horas'] }}">0</span>
                <div class="stat-label">Horas Trabajadas</div>
            </div>
        </div>

        <!-- Tareas recientes -->
        <div class="recent-section">
            <h2 class="section-title">
                <i class="fas fa-list-check"></i>
                Tareas Recientes
            </h2>
            
            @if(count($tareasRecientes) > 0)
                <div class="task-list">
                    @foreach($tareasRecientes as $tarea)
                        @php
                            $claseEstatus = '';
                            $nombreEstatus = '';
                            $claseStatus = '';
                            
                            switch($tarea->id_estatus) {
                                case 0:
                                    $claseEstatus = 'pending';
                                    $nombreEstatus = 'Pendiente';
                                    $claseStatus = 'status-pending';
                                    break;
                                case 1:
                                    $claseEstatus = 'in-progress';
                                    $nombreEstatus = 'En Proceso';
                                    $claseStatus = 'status-in-progress';
                                    break;
                                case 2:
                                    $claseEstatus = 'paused';
                                    $nombreEstatus = 'Pausada';
                                    $claseStatus = 'status-paused';
                                    break;
                                case 3:
                                    $claseEstatus = 'completed';
                                    $nombreEstatus = 'Finalizada';
                                    $claseStatus = 'status-completed';
                                    break;
                                case 5:
                                    $claseEstatus = 'returned';
                                    $nombreEstatus = 'Regresada';
                                    $claseStatus = 'status-returned';
                                    break;
                                case 6:
                                    $claseEstatus = 'reviewed';
                                    $nombreEstatus = 'Revisada';
                                    $claseStatus = 'status-reviewed';
                                    break;
                                default:
                                    $claseEstatus = 'pending';
                                    $nombreEstatus = 'Sin estado';
                                    $claseStatus = 'status-pending';
                            }
                        @endphp
                        
                        <div class="task-item {{ $claseEstatus }}">
                            <div class="task-info">
                                <h4>{{ $tarea->nombre }}</h4>
                                <p>{{ $tarea->descripcion }} - Proyecto: {{ $tarea->nombreProyecto ?? 'Sin proyecto' }}</p>
                            </div>
                            <span class="task-status {{ $claseStatus }}">{{ $nombreEstatus }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-tasks">
                    <i class="fas fa-tasks"></i>
                    <h3>No tienes tareas asignadas</h3>
                    <p>Contacta a tu supervisor para que te asigne nuevas tareas</p>
                </div>
            @endif

            <!-- Acciones rápidas -->
            <div class="quick-actions">
                <a href="{{ url('/cronometro/mostrar/0') }}" class="action-btn">
                    <i class="fas fa-clock"></i>
                    <span>Cronómetro</span>
                </a>
                <a href="{{ url('/tareas/inicio/0') }}" class="action-btn">
                    <i class="fas fa-list"></i>
                    <span>Mis Tareas