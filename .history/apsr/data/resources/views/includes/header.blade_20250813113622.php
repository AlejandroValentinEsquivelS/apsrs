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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" href="{{asset('/images/logo_cac.png')}}" type="image/png" /> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="{{asset('/css/style.css')}}">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      /* Modern Financial Theme Colors */
      --bg-primary: #f8fafc;
      --bg-secondary: #ffffff;
      --bg-tertiary: #f1f5f9;
      --bg-card: #ffffff;
      --bg-elevated: #f8fafc;
      --bg-hover: #e2e8f0;
      --bg-accent: #dbeafe;
      --bg-sidebar: #1e293b;
      --bg-sidebar-hover: #334155;
      
      /* Text Colors */
      --text-primary: #0f172a;
      --text-secondary: #475569;
      --text-muted: #94a3b8;
      --text-white: #ffffff;
      --text-sidebar: #cbd5e1;
      
      /* Brand Colors */
      --primary-color: #3b82f6;
      --primary-light: #60a5fa;
      --primary-dark: #2563eb;
      --accent-blue: #0ea5e9;
      --accent-teal: #14b8a6;
      --accent-green: #10b981;
      --accent-amber: #f59e0b;
      --accent-red: #ef4444;
      
      /* Borders & Shadows */
      --border-color: #e2e8f0;
      --border-light: #f1f5f9;
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
      --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
      --shadow-xl: 0 25px 50px rgba(0, 0, 0, 0.12);
      
      /* Border Radius */
      --radius: 8px;
      --radius-lg: 12px;
      --radius-xl: 16px;
      
      /* Transitions */
      --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      --transition-fast: all 0.15s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--bg-primary);
      color: var(--text-primary);
      line-height: 1.5;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      font-size: 14px;
    }

    /* =================================
       NAVBAR ESTILO FINANCIERO MODERNO
    ================================= */

    .navbar {
      background: var(--bg-secondary) !important;
      border: none !important;
      border-bottom: 1px solid var(--border-color) !important;
      box-shadow: var(--shadow-sm);
      padding: 0.75rem 2rem !important;
      position: sticky;
      top: 0;
      z-index: 1030;
      min-height: 64px;
    }

    .navbar-brand {
      font-weight: 700 !important;
      font-size: 1.125rem !important;
      color: var(--text-primary) !important;
      display: flex;
      align-items: center;
      letter-spacing: -0.025em;
      margin-right: 2rem !important;
    }

    .navbar-brand i {
      color: var(--primary-color);
      margin-right: 0.5rem;
      font-size: 1.25rem;
    }

    .navbar-nav {
      align-items: center;
    }

    .navbar-nav .nav-link {
      font-weight: 500 !important;
      color: var(--text-secondary) !important;
      padding: 0.5rem 1rem !important;
      border-radius: var(--radius) !important;
      margin: 0 0.125rem !important;
      transition: var(--transition) !important;
      font-size: 0.875rem !important;
      display: flex !important;
      align-items: center !important;
    }

    .navbar-nav .nav-link:hover {
      color: var(--text-primary) !important;
      background: var(--bg-hover) !important;
    }

    .navbar-nav .nav-link.active {
      color: var(--primary-color) !important;
      background: var(--bg-accent) !important;
    }

    .navbar-nav .nav-link i {
      margin-right: 0.375rem;
      font-size: 0.875rem;
    }

    .form-inline {
      margin-left: auto;
    }

    .form-inline img {
      border-radius: var(--radius) !important;
      border: 2px solid var(--border-color) !important;
      transition: var(--transition) !important;
    }

    .form-inline img:hover {
      border-color: var(--primary-color) !important;
      transform: scale(1.05);
    }

    /* =================================
       SIDEBAR MODERNO
    ================================= */

    #sidebar {
      min-width: 260px;
      max-width: 260px;
      background: var(--bg-sidebar);
      color: var(--text-sidebar);
      transition: var(--transition);
      box-shadow: none;
      position: relative;
      border-right: none;
    }

    #sidebar.active {
      min-width: 70px;
      max-width: 70px;
    }

    #sidebar.active .components span {
      display: none;
    }

    #sidebar.active .user-logo h1 {
      display: none;
    }

    .custom-menu {
      position: absolute;
      top: 1rem;
      right: 1rem;
      z-index: 999;
    }

    .custom-menu button {
      background: var(--primary-color) !important;
      border: none !important;
      border-radius: var(--radius) !important;
      width: 36px !important;
      height: 36px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      transition: var(--transition) !important;
      box-shadow: var(--shadow-sm) !important;
    }

    .custom-menu button:hover {
      background: var(--primary-light) !important;
      transform: scale(1.05) !important;
    }

    .custom-menu button i {
      font-size: 0.875rem;
    }

    /* =================================
       PERFIL DE USUARIO
    ================================= */

    .img.bg-wrap {
      background: var(--bg-sidebar) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
      padding: 1.5rem !important;
      position: relative;
    }

    .user-logo {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .user-logo img {
      border: 3px solid var(--primary-color) !important;
      box-shadow: var(--shadow-md) !important;
      transition: var(--transition) !important;
    }

    .user-logo img:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
    }

    .user-logo h1 {
      color: var(--text-white) !important;
      font-weight: 600 !important;
      margin-top: 0.75rem !important;
      font-size: 1rem !important;
      letter-spacing: -0.025em !important;
    }

    .fa-camera-retro {
      color: white !important;
      background: var(--primary-color) !important;
      padding: 6px !important;
      border-radius: 50% !important;
      box-shadow: var(--shadow-sm) !important;
      cursor: pointer !important;
      transition: var(--transition) !important;
      position: absolute !important;
      bottom: 2px !important;
      right: 2px !important;
      width: 24px !important;
      height: 24px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 0.75rem !important;
    }

    .fa-camera-retro:hover {
      background: var(--primary-light) !important;
      transform: scale(1.1) !important;
    }

    /* =================================
       MENÚ DE NAVEGACIÓN
    ================================= */

    #sidebar ul.components {
      padding: 0.5rem 0;
    }

    #sidebar ul.components li {
      margin: 0.125rem 0.75rem;
    }

    #sidebar ul.components li a {
      color: var(--text-sidebar) !important;
      padding: 0.75rem !important;
      font-weight: 500 !important;
      display: flex !important;
      align-items: center !important;
      border-radius: var(--radius) !important;
      transition: var(--transition) !important;
      text-decoration: none !important;
      font-size: 0.875rem !important;
    }

    #sidebar ul.components li a:hover {
      background: var(--bg-sidebar-hover) !important;
      color: var(--text-white) !important;
    }

    #sidebar ul.components li.active a {
      background: var(--primary-color) !important;
      color: var(--text-white) !important;
    }

    #sidebar ul.components li a span {
      margin-right: 0.75rem !important;
      width: 16px !important;
      text-align: center !important;
      font-size: 0.875rem !important;
    }

    /* =================================
       CONTENIDO PRINCIPAL
    ================================= */

    #content {
      width: 100%;
      padding: 2rem !important;
      background: var(--bg-primary);
      transition: var(--transition);
      min-height: calc(100vh - 64px);
    }

    /* =================================
       CONTENEDOR DE DASHBOARD
    ================================= */

    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }

    .dashboard-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text-primary);
      margin: 0;
    }

    .dashboard-subtitle {
      color: var(--text-secondary);
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }

    .dashboard-controls {
      display: flex;
      gap: 0.75rem;
      align-items: center;
    }

    .control-button {
      background: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: var(--radius);
      padding: 0.5rem 0.75rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--text-secondary);
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .control-button:hover {
      background: var(--bg-hover);
      color: var(--text-primary);
    }

    .control-button.active {
      background: var(--primary-color);
      color: white;
      border-color: var(--primary-color);
    }

    /* =================================
       CONTENEDOR DE MÉTRICAS
    ================================= */

    .metrics-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .metric-card {
      background: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-lg);
      padding: 1.5rem;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .metric-card:hover {
      box-shadow: var(--shadow-md);
      transform: translateY(-2px);
    }

    .metric-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-blue));
    }

    .metric-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.75rem;
    }

    .metric-title {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--text-secondary);
      margin: 0;
    }

    .metric-icon {
      width: 32px;
      height: 32px;
      background: var(--bg-accent);
      border-radius: var(--radius);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary-color);
      font-size: 0.875rem;
    }

    .metric-value {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-primary);
      margin: 0.5rem 0;
      line-height: 1.2;
    }

    .metric-change {
      display: flex;
      align-items: center;
      gap: 0.375rem;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .metric-change.positive {
      color: var(--accent-green);
    }

    .metric-change.negative {
      color: var(--accent-red);
    }

    .metric-change.neutral {
      color: var(--text-muted);
    }

    /* =================================
       CONTENEDOR DE GRÁFICOS
    ================================= */

    .chart-container {
      background: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-lg);
      padding: 1.5rem;
      margin-bottom: 2rem;
    }

    .chart-header {
      display: flex;
      justify-content: between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid var(--border-light);
    }

    .chart-title {
      font-size: 1.125rem;
      font-weight: 600;
      color: var(--text-primary);
      margin: 0;
    }

    .chart-subtitle {
      color: var(--text-secondary);
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }

    .chart-controls {
      display: flex;
      gap: 0.5rem;
    }

    .chart-period {
      padding: 0.375rem 0.75rem;
      font-size: 0.75rem;
      font-weight: 500;
      background: var(--bg-tertiary);
      border: 1px solid var(--border-color);
      border-radius: var(--radius);
      color: var(--text-secondary);
      cursor: pointer;
      transition: var(--transition);
    }

    .chart-period:hover,
    .chart-period.active {
      background: var(--primary-color);
      color: white;
      border-color: var(--primary-color);
    }

    /* =================================
       TABLAS MODERNAS
    ================================= */

    .table-container {
      background: var(--bg-secondary);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-lg);
      overflow: hidden;
      margin-bottom: 2rem;
    }

    .table-header {
      padding: 1.25rem 1.5rem;
      background: var(--bg-tertiary);
      border-bottom: 1px solid var(--border-color);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .table-title {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text-primary);
      margin: 0;
    }

    .table {
      color: var(--text-primary) !important;
      margin: 0;
      font-size: 0.875rem;
    }

    .table th {
      background: var(--bg-secondary) !important;
      border-color: var(--border-light) !important;
      padding: 0.75rem 1.5rem !important;
      font-weight: 600 !important;
      text-transform: none !important;
      font-size: 0.75rem !important;
      color: var(--text-muted) !important;
      border-top: none !important;
    }

    .table td {
      border-color: var(--border-light) !important;
      padding: 1rem 1.5rem !important;
      vertical-align: middle !important;
    }

    .table tbody tr {
      transition: var(--transition);
    }

    .table tbody tr:hover {
      background: var(--bg-tertiary) !important;
    }

    /* =================================
       ELEMENTOS DE FORMULARIO
    ================================= */

    .form-control {
      background: var(--bg-secondary) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius) !important;
      padding: 0.625rem 0.875rem !important;
      font-weight: 500 !important;
      transition: var(--transition) !important;
      color: var(--text-primary) !important;
      font-size: 0.875rem !important;
    }

    .form-control:focus {
      background: var(--bg-secondary) !important;
      border-color: var(--primary-color) !important;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
      color: var(--text-primary) !important;
    }

    .form-control::placeholder {
      color: var(--text-muted) !important;
    }

    /* =================================
       BOTONES MODERNOS
    ================================= */

    .btn {
      font-weight: 500 !important;
      padding: 0.625rem 1.25rem !important;
      border-radius: var(--radius) !important;
      border: none !important;
      transition: var(--transition) !important;
      font-size: 0.875rem !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 0.5rem !important;
    }

    .btn-primary {
      background: var(--primary-color) !important;
      color: white !important;
      box-shadow: var(--shadow-sm) !important;
    }

    .btn-primary:hover {
      background: var(--primary-dark) !important;
      transform: translateY(-1px) !important;
      box-shadow: var(--shadow-md) !important;
    }

    .btn-secondary {
      background: var(--bg-secondary) !important;
      color: var(--text-secondary) !important;
      border: 1px solid var(--border-color) !important;
    }

    .btn-secondary:hover {
      background: var(--bg-hover) !important;
      color: var(--text-primary) !important;
    }

    .btn-success {
      background: var(--accent-green) !important;
      color: white !important;
    }

    .btn-success:hover {
      background: #059669 !important;
      transform: translateY(-1px) !important;
    }

    /* =================================
       CARDS ELEGANTES
    ================================= */

    .card {
      background: var(--bg-secondary) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-lg) !important;
      box-shadow: none !important;
      overflow: hidden !important;
      transition: var(--transition) !important;
    }

    .card:hover {
      box-shadow: var(--shadow-md);
      transform: translateY(-2px);
    }

    .card-header {
      background: var(--bg-tertiary) !important;
      border-bottom: 1px solid var(--border-color) !important;
      font-weight: 600 !important;
      padding: 1.25rem 1.5rem !important;
      font-size: 0.875rem !important;
    }

    .card-body {
      padding: 1.5rem !important;
    }

    /* =================================
       LOADING MODERNIZADO
    ================================= */

    .loading {
      color: var(--text-primary) !important;
      background: var(--bg-secondary) !important;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      justify-content: center !important;
      min-height: 300px !important;
      border-radius: var(--radius-lg) !important;
      border: 1px solid var(--border-color) !important;
    }

    .loading-spinner {
      width: 40px;
      height: 40px;
      border: 3px solid var(--border-color);
      border-top: 3px solid var(--primary-color);
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-bottom: 1rem;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .loading span {
      font-weight: 500 !important;
      color: var(--text-secondary) !important;
      font-size: 0.875rem !important;
    }

    /* =================================
       SCROLLBAR MINIMALISTA
    ================================= */

    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-primary);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border-color);
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--text-muted);
    }

    /* =================================
       DATATABLES MODERNO
    ================================= */

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: var(--text-secondary) !important;
      font-size: 0.875rem !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      background: var(--bg-secondary) !important;
      border: 1px solid var(--border-color) !important;
      color: var(--text-primary) !important;
      border-radius: var(--radius) !important;
      font-size: 0.875rem !important;
      padding: 0.375rem 0.5rem !important;
    }

    .page-link {
      background: var(--bg-secondary) !important;
      border-color: var(--border-color) !important;
      color: var(--text-secondary) !important;
      font-size: 0.875rem !important;
      border-radius: var(--radius) !important;
      margin: 0 2px !important;
    }

    .page-link:hover {
      background: var(--bg-hover) !important;
      border-color: var(--border-color) !important;
      color: var(--text-primary) !important;
    }

    .page-item.active .page-link {
      background: var(--primary-color) !important;
      border-color: var(--primary-color) !important;
    }

    /* =================================
       RESPONSIVE MEJORADO
    ================================= */

    @media (max-width: 768px) {
      .navbar {
        padding: 0.75rem 1rem !important;
      }

      .navbar-brand {
        font-size: 1rem !important;
        margin-right: 1rem !important;
      }
      
      #sidebar {
        min-width: 70px !important;
        max-width: 70px !important;
      }

      #sidebar ul.components li a span {
        display: none !important;
      }
      
      #content {
        padding: 1rem !important;
      }

      .user-logo h1 {
        display: none !important;
      }

      .img.bg-wrap {
        padding: 1rem 0.5rem !important;
      }

      .metrics-container {
        grid-template-columns: 1fr;
      }

      .dashboard-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
      }

      .dashboard-controls {
        align-self: stretch;
        justify-content: flex-start;
      }
    }

    /* =================================
       UTILIDADES ADICIONALES
    ================================= */

    .text-primary { color: var(--text-primary) !important; }
    .text-secondary { color: var(--text-secondary) !important; }
    .text-muted { color: var(--text-muted) !important; }
    .text-success { color: var(--accent-green) !important; }
    .text-danger { color: var(--accent-red) !important; }
    .text-warning { color: var(--accent-amber) !important; }
    .text-info { color: var(--accent-blue) !important; }

    .bg-primary { background: var(--bg-primary) !important; }
    .bg-secondary { background: var(--bg-secondary) !important; }
    .bg-tertiary { background: var(--bg-tertiary) !important; }

    .border-light { border-color: var(--border-light) !important; }
    .border-primary { border-color: var(--primary-color) !important; }

    /* Archivo input oculto */
    .fileInput {
      position: absolute !important;
      opacity: 0 !important;
      width: 100% !important;
      height: 100% !important;
      cursor: pointer !important;
      z-index: 10 !important;
    }

    /* Container de botones */
    #buttonContainer .button {
      display: inline-block !important;
      border-radius: var(--radius) var(--radius) 0 0 !important;
      background: var(--bg-secondary) !important;
      color: var(--text-primary) !important;
      padding: 0.75rem 1rem !important;
      cursor: pointer !important;
      border: 1px solid var(--border-color) !important;
      font-weight: 500 !important;
      transition: var(--transition) !important;
      font-size: 0.875rem !important;
    }

    #buttonContainer .button:hover {
      background: var(--bg-hover) !important;
    }

    #buttonContainer .button.active {
      background: var(--primary-color) !important;
      color: white !important;
      border-color: var(--primary-color) !important;
    }
  </style>

</head>

<nav class="navbar navbar-expand-lg navbar-light">
  <a class="navbar-brand" href="#">
    <i class="fas fa-chart-line"></i>
    Administración SR
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteClientes') }}" onclick="cargar();">
          <i class="fas fa-chart-bar"></i>Reportes
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">
          <i class="fas fa-users"></i>Empleados
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">
          <i class="fas fa-tasks"></i>Proyectos
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">
          <i class="fas fa-star"></i>Destacados
        </a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <div class="dashboard-controls">
        <div class="control-button">
          <i class="fas fa-calendar-alt"></i>
          2025
        </div>
        <div class="control-button active">
          <i class="fas fa-chart-area"></i>
          Vista consolidada
        </div>
        <div class="control-button">
          <i class="fas fa-cog"></i>
        </div>
      </div>
      <img style="width:40px; height:40px;" src="{{asset('/images/logo_cac.png')}}" />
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
    <div class="img bg-wrap text-center">
      <div class="user-logo">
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
          <div style="position: relative; display: inline-block;">
            <img class="img" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;" src="{{$url}}" id="image">
            <input type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
            <input class="fileInput" accept="image/*" type="file" name="archivo" id="archivo" required style="color: transparent">
            <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
          </div>
          <button type="submit" id="subir" style="display: none;"></button>
        </form>
        <h1>{{$usuario->usuario}}</h1>
      </div>
    </div>
    <ul class="list-unstyled components mb-5">
      <li>
        <a href="{{ url('/homeAdmin') }}" onclick="cargar();">
          <span class="fas fa-chart-pie"></span>
          Plan de tesorería
        </a>
      </li>
      <li>
        <a href="{{ url('/') }}" onclick="cargar();">
          <span class="fas fa-wallet"></span>
          Posición de caja
        </a>
      </li>
      <li>
        <a href="{{ url('/empleados') }}" onclick="cargar();">
          <span class="fas fa-calendar-week"></span>
          Previsiones 13 semanas
        </a>
      </li>
      <li class="active">
        <a href="{{ url('/proyectos') }}" onclick="cargar();">
          <span class="fas fa-chart-bar"></span>
          Real y previsiones
        </a>
      </li>
      <li>
        <a href="{{ route('loginOut') }}" onclick="cargar();">
          <span class="fas fa-sign-out-alt"></span>
          Cerrar Sesión
        </a>
      </li>
    </ul>
  </nav>

  <!-- Page Content -->
  <div id="content" class="p-4 p-md-5 pt-5">
    
    <!-- Dashboard Header -->
    <div class="dashboard-header">
      <div>
        <h1 class="dashboard-title">Real y previsiones</h1>
        <p class="dashboard-subtitle">Compara lo real vs tus previsiones</p>
      </div>
      <div class="dashboard-controls">
        <div class="control-button">
          <i class="fas fa-download"></i>
          Exportar
        </div>
        <div class="control-button">
          <i class="fas fa-filter"></i>
          Filtros
        </div>
        <div class="control-button active">
          <i class="fas fa-sync-alt"></i>
          Actualizar
        </div>
      </div>
    </div>

    <!-- Metrics Overview -->
    <div class="metrics-container">
      <div class="metric-card">
        <div class="metric-header">
          <h3 class="metric-title">Efectivo a principios de semana</h3>
          <div class="metric-icon">
            <i class="fas fa-chart-line"></i>
          </div>
        </div>
        <div class="metric-value">$46.200.133</div>
        <div class="metric-change positive">
          <i class="fas fa-arrow-up"></i>
          <span>+12.5% vs semana anterior</span>
        </div>
      </div>

      <div class="metric-card">
        <div class="metric-header">
          <h3 class="metric-title">Cobros estimaciones</h3>
          <div class="metric-icon">
            <i class="fas fa-coins"></i>
          </div>
        </div>
        <div class="metric-value">$134.145.555</div>
        <div class="metric-change neutral">
          <i class="fas fa-minus"></i>
          <span>Sin cambios</span>
        </div>
      </div>

      <div class="metric-card">
        <div class="metric-header">
          <h3 class="metric-title">Cobros corporativos</h3>
          <div class="metric-icon">
            <i class="fas fa-building"></i>
          </div>
        </div>
        <div class="metric-value">$90.842</div>
        <div class="metric-change negative">
          <i class="fas fa-arrow-down"></i>
          <span>-5.2% vs previsto</span>
        </div>
      </div>

      <div class="metric-card">
        <div class="metric-header">
          <h3 class="metric-title">Préstamos proyectos</h3>
          <div class="metric-icon">
            <i class="fas fa-hand-holding-usd"></i>
          </div>
        </div>
        <div class="metric-value">$0</div>
        <div class="metric-change neutral">
          <span>No hay movimientos</span>
        </div>
      </div>
    </div>

    <!-- Chart Container -->
    <div class="chart-container">
      <div class="chart-header">
        <div>
          <h3 class="chart-title">Seguimiento de la tesorería semana a semana</h3>
          <p class="chart-subtitle">En función de los flujos pendientes</p>
        </div>
        <div class="chart-controls">
          <div class="chart-period">S31</div>
          <div class="chart-period active">S33</div>
          <div class="chart-period">S34</div>
          <div class="chart-period">S35</div>
          <div class="chart-period">S36</div>
          <div class="chart-period">S37</div>
          <div class="chart-period">S38</div>
          <div class="chart-period">S39</div>
          <div class="chart-period">S40</div>
          <div class="chart-period">S41</div>
        </div>
      </div>
      
      <!-- Placeholder for chart -->
      <div style="height: 300px; display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary); border-radius: var(--radius); border: 2px dashed var(--border-color);">
        <div style="text-align: center; color: var(--text-muted);">
          <i class="fas fa-chart-area" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
          <p style="margin: 0; font-weight: 500;">Gráfico de líneas - Flujo de efectivo semanal</p>
          <p style="font-size: 0.875rem; margin-top: 0.5rem;">Integra aquí tu gráfico de Chart.js o Google Charts</p>
        </div>
      </div>
    </div>

    <!-- Data Table -->
    <div class="table-container">
      <div class="table-header">
        <h3 class="table-title">Detalle por período</h3>
        <div class="dashboard-controls">
          <div class="control-button">
            <i class="fas fa-eye"></i>
            Ver todo
          </div>
          <div class="control-button">
            <i class="fas fa-filter"></i>
            Filtrar
          </div>
        </div>
      </div>
      
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Período</th>
              <th>Efectivo inicial</th>
              <th>Cobros estimaciones</th>
              <th>Cobros corporativos</th>
              <th>Créditos bancarios</th>
              <th>Préstamos proyectos</th>
              <th>Efectivo final</th>
              <th>Variación</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>S31 - 28/07</strong></td>
              <td>$46.200.133</td>
              <td>$0</td>
              <td>$90.842</td>
              <td>$0</td>
              <td>$0</td>
              <td>$46.290.975</td>
              <td class="text-success">+0.20%</td>
            </tr>
            <tr>
              <td><strong>S32 - 04/08</strong></td>
              <td>$570.039.526</td>
              <td>$0</td>
              <td>$3.987</td>
              <td>$0</td>
              <td>$0</td>
              <td>$570.043.513</td>
              <td class="text-success">+0.01%</td>
            </tr>
            <tr class="table-active">
              <td><strong>S33 - 11/08</strong></td>
              <td>$585.667.931</td>
              <td>$134.145.555</td>
              <td>$0</td>
              <td>$0</td>
              <td>$0</td>
              <td>$719.813.486</td>
              <td class="text-success">+22.90%</td>
            </tr>
            <tr>
              <td><strong>S34 - 18/08</strong></td>
              <td>$482.656.515</td>
              <td>$0</td>
              <td>$0</td>
              <td>$0</td>
              <td>$0</td>
              <td>$482.656.515</td>
              <td class="text-muted">0.00%</td>
            </tr>
            <tr>
              <td><strong>S35 - 25/08</strong></td>
              <td>$464.948.746</td>
              <td>$0</td>
              <td>$0</td>
              <td>$0</td>
              <td>$0</td>
              <td>$464.948.746</td>
              <td class="text-muted">0.00%</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script src="{{asset('/js/popper.js')}}"></script>
    <script src="{{asset('/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/js/main.js')}}"></script>

    <script type="text/javascript">
      // Funcionalidad del sidebar
      $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
      });

      // Función de cambio de imagen
      document.getElementById('icono').addEventListener('click', function() {
        document.getElementById('archivo').click();
      });
      
      // File API support
      if (window.File && window.FileReader && window.FileList && window.Blob) {
        document.getElementById('archivo').addEventListener('change', handleFileSelect, false);
      } else {
        alert('The File APIs are not fully supported in this browser.');
      }

      function handleFileSelect(evt) {
        var f = evt.target.files[0];
        var reader = new FileReader();
        reader.onload = (function(theFile) {
          return function(e) {
            var binaryData = e.target.result;
            var base64String = window.btoa(binaryData);
            $("#image").attr("src", "data:image/jpeg;base64," + base64String);
          };
        })(f);
        reader.readAsBinaryString(f);
        document.getElementById('subir').click();
      }

      // Función de carga con spinner moderno
      function cargar() {
        $('#content').html(`
          <div class="loading" style="text-align:center; padding: 2rem;">
            <div class="loading-spinner"></div>
            <span>Cargando datos...</span>
          </div>
        `);
      }

      // Funcionalidad de controles del dashboard
      $(document).ready(function() {
        // Control buttons functionality
        $('.control-button').click(function() {
          $(this).siblings('.control-button').removeClass('active');
          $(this).addClass('active');
        });

        // Chart period functionality
        $('.chart-period').click(function() {
          $(this).siblings('.chart-period').removeClass('active');
          $(this).addClass('active');
        });

        // Navbar responsive
        $('.navbar-toggler').click(function() {
          $('#navbarSupportedContent').toggleClass('show');
        });

        // Close navbar on mobile when clicking a link
        $('.navbar-nav .nav-link').click(function() {
          $('.navbar-collapse').removeClass('show');
        });

        // Active menu item
        $('.navbar-nav .nav-link').click(function(e) {
          $('.navbar-nav .nav-link').removeClass('active');
          $(this).addClass('active');
        });

        $('#sidebar ul.components li a').click(function(e) {
          $('#sidebar ul.components li').removeClass('active');
          $(this).closest('li').addClass('active');
        });

        // Hover effects for metric cards
        $('.metric-card').hover(
          function() {
            $(this).css('transform', 'translateY(-4px)');
          },
          function() {
            $(this).css('transform', 'translateY(0)');
          }
        );

        // Table row hover effects
        $('.table tbody tr').hover(
          function() {
            $(this).css('background', 'var(--bg-tertiary)');
          },
          function() {
            if (!$(this).hasClass('table-active')) {
              $(this).css('background', '');
            }
          }
        );

        // Notification system
        window.showNotification = function(message, type = 'info') {
          const colors = {
            'info': 'var(--primary-color)',
            'success': 'var(--accent-green)',
            'warning': 'var(--accent-amber)',
            'error': 'var(--accent-red)'
          };
          
          const notification = $(`
            <div class="notification" style="
              position: fixed;
              top: 20px;
              right: 20px;
              background: var(--bg-secondary);
              color: var(--text-primary);
              padding: 1rem 1.5rem;
              border-radius: var(--radius-lg);
              box-shadow: var(--shadow-lg);
              border-left: 4px solid ${colors[type] || colors.info};
              z-index: 9999;
              font-size: 0.875rem;
              font-weight: 500;
              max-width: 350px;
              opacity: 0;
              transform: translateX(100%);
              transition: all 0.3s ease;
            ">
              ${message}
            </div>
          `);
          
          $('body').append(notification);
          
          setTimeout(() => {
            notification.css({
              'opacity': '1',
              'transform': 'translateX(0)'
            });
          }, 100);
          
          setTimeout(() => {
            notification.css({
              'opacity': '0',
              'transform': 'translateX(100%)'
            });
            setTimeout(() => notification.remove(), 300);
          }, 4000);
        };

        // Accessibility improvements
        $(document).keydown(function(e) {
          if (e.keyCode === 27) { // ESC key
            $('.navbar-collapse').removeClass('show');
          }
        });
      });
    </script>

  </div>
</div>

</body>
</html>