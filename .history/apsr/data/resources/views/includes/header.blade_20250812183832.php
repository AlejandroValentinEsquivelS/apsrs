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
  <link rel="icon" href="{{asset('/images/sr-negras.png')}}" type="image/png" /> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="{{asset('/css/style.css')}}">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>

  <style type="text/css">
    :root {
      /* Dark Theme Colors */
      --bg-primary: #0f0f23;
      --bg-secondary: #16213e;
      --bg-tertiary: #1e293b;
      --bg-card: #1e2a3a;
      --bg-elevated: #2a3441;
      --bg-hover: #334155;
      
      /* Text Colors */
      --text-primary: #f8fafc;
      --text-secondary: #cbd5e1;
      --text-muted: #64748b;
      
      /* Accent Colors */
      --primary-color: #6366f1;
      --primary-light: #818cf8;
      --primary-dark: #4338ca;
      --accent-cyan: #06b6d4;
      --accent-emerald: #10b981;
      --accent-amber: #f59e0b;
      --accent-rose: #f43f5e;
      
      /* Borders & Shadows */
      --border-color: #334155;
      --border-light: #475569;
      --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.3);
      --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.4);
      --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.5);
      --shadow-xl: 0 25px 50px rgba(0, 0, 0, 0.6);
      
      /* Border Radius */
      --radius: 12px;
      --radius-lg: 16px;
      --radius-xl: 20px;
      
      /* Transitions */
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
      background: var(--bg-primary);
      color: var(--text-primary);
      line-height: 1.6;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      animation: bodyFadeIn 0.8s ease-out;
    }

    /* =================================
       ANIMACIONES PRINCIPALES
    ================================= */

    /* Animación de entrada del body */
    @keyframes bodyFadeIn {
      from {
        opacity: 0;
        background-position: 0% 50%;
      }
      to {
        opacity: 1;
        background-position: 100% 50%;
      }
    }

    /* Animaciones de entrada escalonada */
    @keyframes slideInFromLeft {
      from {
        opacity: 0;
        transform: translateX(-100px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInFromRight {
      from {
        opacity: 0;
        transform: translateX(100px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInFromTop {
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInFromBottom {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.8);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes rotateIn {
      from {
        opacity: 0;
        transform: rotate(-10deg) scale(0.9);
      }
      to {
        opacity: 1;
        transform: rotate(0deg) scale(1);
      }
    }

    /* Animación de pulso suave */
    @keyframes gentlePulse {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.05);
      }
    }

    /* Animación de brillo */
    @keyframes shimmer {
      0% {
        background-position: -200% center;
      }
      100% {
        background-position: 200% center;
      }
    }

    /* Animación de ondas */
    @keyframes wave {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    /* Efecto de partículas flotantes */
    @keyframes float {
      0%, 100% {
        transform: translateY(0px) rotate(0deg);
      }
      33% {
        transform: translateY(-10px) rotate(1deg);
      }
      66% {
        transform: translateY(5px) rotate(-1deg);
      }
    }

    /* =================================
       NAVBAR CON ANIMACIONES
    ================================= */

    /* Navbar elegante y moderno */
    .navbar {
      background: rgba(30, 41, 59, 0.95) !important;
      backdrop-filter: blur(20px);
      border: none !important;
      border-bottom: 1px solid var(--border-color) !important;
      box-shadow: var(--shadow-md);
      padding: 1rem 0 !important;
      position: sticky;
      top: 0;
      z-index: 1030;
      animation: slideInFromTop 0.6s ease-out;
    }

    .navbar-brand {
      font-weight: 700 !important;
      font-size: 1.4rem !important;
      color: var(--text-primary) !important;
      display: flex;
      align-items: center;
      letter-spacing: -0.025em;
      animation: slideInFromLeft 0.8s ease-out;
    }

    .navbar-brand i {
      color: var(--primary-color);
      margin-right: 0.75rem;
      font-size: 1.5rem;
      animation: rotateIn 1s ease-out 0.5s both;
    }

    .navbar-nav {
      animation: slideInFromRight 0.8s ease-out 0.3s both;
    }

    .navbar-nav .nav-link {
      font-weight: 500 !important;
      color: var(--text-secondary) !important;
      padding: 0.75rem 1.25rem !important;
      border-radius: var(--radius) !important;
      margin: 0 0.25rem !important;
      transition: var(--transition) !important;
      position: relative;
      overflow: hidden;
    }

    .navbar-nav .nav-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, var(--primary-color), var(--accent-cyan));
      opacity: 0;
      border-radius: var(--radius);
      transition: var(--transition);
      z-index: -1;
      transform: translateX(-100%);
    }

    .navbar-nav .nav-link:hover {
      color: var(--text-primary) !important;
      transform: translateY(-2px);
    }

    .navbar-nav .nav-link:hover::before {
      opacity: 0.1;
      transform: translateX(0%);
    }

    .navbar-nav .nav-link i {
      margin-right: 0.5rem;
      opacity: 0.8;
      font-size: 0.9rem;
      transition: var(--transition);
    }

    .navbar-nav .nav-link:hover i {
      animation: wave 0.6s ease-in-out;
    }

    .navbar-toggler {
      border: 1px solid var(--border-color) !important;
      background: var(--bg-elevated);
      border-radius: var(--radius);
      transition: var(--transition);
    }

    .navbar-toggler:hover {
      transform: scale(1.1);
      background: var(--bg-hover);
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28248, 250, 252, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
      transition: var(--transition);
    }

    /* Logo container moderno */
    .form-inline {
      animation: scaleIn 1s ease-out 0.7s both;
    }

    .form-inline img {
      border-radius: var(--radius) !important;
      box-shadow: var(--shadow-sm) !important;
      border: 2px solid var(--border-color) !important;
      transition: var(--transition) !important;
    }

    .form-inline img:hover {
      transform: scale(1.1) rotate(5deg);
      border-color: var(--primary-color) !important;
      box-shadow: var(--shadow-md) !important;
      animation: gentlePulse 2s infinite;
    }

    /* =================================
       SIDEBAR CON ANIMACIONES
    ================================= */

    /* Sidebar moderno y elegante */
    #sidebar {
      min-width: 280px;
      max-width: 280px;
      background: var(--bg-secondary);
      color: var(--text-primary);
      transition: var(--transition);
      box-shadow: var(--shadow-xl);
      position: relative;
      border-right: 1px solid var(--border-color);
      animation: slideInFromLeft 0.8s ease-out;
    }

    #sidebar.active {
      min-width: 80px;
      max-width: 80px;
      animation: slideInFromLeft 0.4s ease-out;
    }

    #sidebar.active .components span {
      display: none;
    }

    #sidebar.active .user-logo h1 {
      display: none;
    }

    #sidebar.active .user-profile {
      padding: 1.5rem 0.5rem;
    }

    .custom-menu {
      position: absolute;
      top: 1.5rem;
      right: 1.5rem;
      z-index: 999;
      animation: scaleIn 1s ease-out 0.5s both;
    }

    .custom-menu button {
      background: var(--primary-color) !important;
      border: none !important;
      border-radius: 50% !important;
      width: 45px !important;
      height: 45px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      transition: var(--transition) !important;
      box-shadow: var(--shadow-md) !important;
      position: relative;
      overflow: hidden;
    }

    .custom-menu button::before {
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

    .custom-menu button:hover {
      background: var(--primary-light) !important;
      transform: scale(1.1) rotate(180deg) !important;
      box-shadow: var(--shadow-lg) !important;
    }

    .custom-menu button:hover::before {
      width: 100px;
      height: 100px;
    }

    .custom-menu button:focus {
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3) !important;
    }

    .custom-menu button i {
      transition: var(--transition);
      z-index: 1;
    }

    /* =================================
       PERFIL DE USUARIO ANIMADO
    ================================= */

    /* Perfil de usuario elegante */
    .img.bg-wrap {
      background: linear-gradient(135deg, var(--bg-tertiary) 0%, var(--bg-elevated) 100%) !important;
      border-bottom: 1px solid var(--border-color) !important;
      padding: 2rem !important;
      position: relative;
      animation: slideInFromTop 0.8s ease-out 0.3s both;
    }

    .img.bg-wrap::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-cyan));
      animation: shimmer 3s infinite;
      background-size: 200% 100%;
    }

    .user-logo {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .user-logo img {
      border: 3px solid var(--primary-color) !important;
      box-shadow: var(--shadow-lg) !important;
      transition: var(--transition) !important;
      position: relative;
      animation: scaleIn 1s ease-out 0.6s both;
    }

    .user-logo img:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
      animation: float 3s ease-in-out infinite;
    }

    .user-logo h1 {
      color: var(--text-primary) !important;
      font-weight: 600 !important;
      margin-top: 1rem !important;
      font-size: 1.3rem !important;
      letter-spacing: -0.025em !important;
      animation: slideInFromBottom 0.8s ease-out 0.8s both;
    }

    .fa-camera-retro {
      color: white !important;
      background: var(--primary-color) !important;
      padding: 8px !important;
      border-radius: 50% !important;
      box-shadow: var(--shadow-md) !important;
      cursor: pointer !important;
      transition: var(--transition) !important;
      position: absolute !important;
      bottom: 5px !important;
      right: 5px !important;
      width: 32px !important;
      height: 32px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 0.8rem !important;
      animation: scaleIn 1s ease-out 1s both;
    }

    .fa-camera-retro:hover {
      background: var(--primary-light) !important;
      transform: scale(1.2) rotate(15deg) !important;
      box-shadow: var(--shadow-lg) !important;
      animation: gentlePulse 1.5s infinite;
    }

    /* =================================
       MENÚ DE NAVEGACIÓN ANIMADO
    ================================= */

    /* Menú de navegación moderno */
    #sidebar ul.components {
      padding: 1rem 0;
      animation: slideInFromLeft 0.8s ease-out 0.5s both;
    }

    #sidebar ul.components li {
      margin: 0.25rem 1rem;
      animation: slideInFromLeft 0.6s ease-out both;
    }

    #sidebar ul.components li:nth-child(1) { animation-delay: 0.7s; }
    #sidebar ul.components li:nth-child(2) { animation-delay: 0.8s; }
    #sidebar ul.components li:nth-child(3) { animation-delay: 0.9s; }
    #sidebar ul.components li:nth-child(4) { animation-delay: 1.0s; }
    #sidebar ul.components li:nth-child(5) { animation-delay: 1.1s; }

    #sidebar ul.components li:last-child {
      border-bottom: none;
    }

    #sidebar ul.components li a {
      color: var(--text-secondary) !important;
      padding: 1rem 1.25rem !important;
      font-weight: 500 !important;
      display: flex !important;
      align-items: center !important;
      border-radius: var(--radius) !important;
      transition: var(--transition) !important;
      text-decoration: none !important;
      position: relative;
      overflow: hidden;
    }

    #sidebar ul.components li a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary-color), var(--accent-cyan));
      transition: left 0.4s ease;
      z-index: -1;
      opacity: 0.1;
    }

    #sidebar ul.components li a::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 10px;
      width: 0;
      height: 0;
      background: var(--primary-color);
      border-radius: 50%;
      transition: all 0.3s ease;
      transform: translateY(-50%);
    }

    #sidebar ul.components li a:hover,
    #sidebar ul.components li.active a {
      background: var(--bg-hover) !important;
      color: var(--text-primary) !important;
      transform: translateX(10px);
      box-shadow: var(--shadow-sm);
    }

    #sidebar ul.components li a:hover::before,
    #sidebar ul.components li.active a::before {
      left: 0;
    }

    #sidebar ul.components li a:hover::after {
      width: 4px;
      height: 4px;
    }

    #sidebar ul.components li.active a {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
      color: white !important;
      box-shadow: var(--shadow-md);
      transform: translateX(15px);
    }

    #sidebar ul.components li a span {
      margin-right: 1rem !important;
      width: 20px !important;
      text-align: center !important;
      font-size: 1rem !important;
      transition: var(--transition);
    }

    #sidebar ul.components li a:hover span {
      transform: scale(1.2);
      animation: wave 0.6s ease-in-out;
    }

    /* =================================
       CONTENIDO PRINCIPAL ANIMADO
    ================================= */

    /* Contenido principal */
    #content {
      width: 100%;
      padding: 2rem !important;
      background: var(--bg-primary);
      transition: var(--transition);
      min-height: calc(100vh - 80px);
      animation: slideInFromRight 0.8s ease-out 0.4s both;
    }

    /* =================================
       ELEMENTOS DE FORMULARIO ANIMADOS
    ================================= */

    /* Elementos de formulario modernos */
    .form-control {
      background: var(--bg-elevated) !important;
      border: 2px solid var(--border-color) !important;
      border-radius: var(--radius) !important;
      padding: 0.75rem 1rem !important;
      font-weight: 500 !important;
      transition: var(--transition) !important;
      color: var(--text-primary) !important;
      animation: slideInFromBottom 0.6s ease-out both;
    }

    .form-control:focus {
      background: var(--bg-elevated) !important;
      border-color: var(--primary-color) !important;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
      color: var(--text-primary) !important;
      transform: translateY(-2px);
    }

    .form-control::placeholder {
      color: var(--text-muted) !important;
    }

    /* =================================
       BOTONES ANIMADOS
    ================================= */

    /* Botones modernos */
    .btn {
      font-weight: 600 !important;
      padding: 0.75rem 1.5rem !important;
      border-radius: var(--radius) !important;
      border: none !important;
      transition: var(--transition) !important;
      position: relative;
      overflow: hidden;
      animation: scaleIn 0.6s ease-out both;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
      box-shadow: var(--shadow-sm) !important;
      color: white !important;
    }

    .btn-primary:hover {
      transform: translateY(-3px) scale(1.02) !important;
      box-shadow: var(--shadow-md) !important;
      background: linear-gradient(135deg, var(--primary-light), var(--primary-color)) !important;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-primary:active {
      transform: translateY(-1px) scale(0.98) !important;
    }

    .btn-success {
      background: linear-gradient(135deg, var(--accent-emerald), #059669) !important;
      color: white !important;
      box-shadow: var(--shadow-sm) !important;
    }

    .btn-success:hover {
      transform: translateY(-3px) scale(1.02) !important;
      box-shadow: var(--shadow-md) !important;
      background: linear-gradient(135deg, #10b981, var(--accent-emerald)) !important;
    }

    /* =================================
       TABLAS ANIMADAS
    ================================= */

    /* Tablas modernas */
    .table {
      color: var(--text-primary) !important;
      animation: slideInFromBottom 0.8s ease-out both;
    }

    .table-dark {
      background: var(--bg-card) !important;
      border-radius: var(--radius-lg) !important;
      overflow: hidden !important;
      box-shadow: var(--shadow-lg) !important;
      border: 1px solid var(--border-color) !important;
    }

    .table-dark th,
    .table-dark td {
      border-color: var(--border-color) !important;
      padding: 1rem !important;
      transition: var(--transition);
    }

    .table-dark thead th {
      background: var(--bg-elevated) !important;
      border-bottom: 2px solid var(--border-color) !important;
      font-weight: 700 !important;
      text-transform: uppercase !important;
      font-size: 0.85rem !important;
      letter-spacing: 0.05em !important;
      color: var(--text-secondary) !important;
      animation: slideInFromTop 0.6s ease-out both;
    }

    .table-dark tbody tr {
      animation: slideInFromBottom 0.6s ease-out both;
      transition: var(--transition);
    }

    .table-dark tbody tr:nth-child(even) { animation-delay: 0.1s; }
    .table-dark tbody tr:nth-child(odd) { animation-delay: 0.2s; }

    .table-dark tbody tr:hover {
      background: var(--bg-hover) !important;
      transform: scale(1.01) translateX(5px);
      box-shadow: var(--shadow-sm);
    }

    /* =================================
       CARDS ANIMADAS
    ================================= */

    /* Cards elegantes */
    .card {
      background: var(--bg-card) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-xl) !important;
      box-shadow: var(--shadow-lg) !important;
      overflow: hidden !important;
      transition: var(--transition) !important;
      animation: scaleIn 0.8s ease-out both;
    }

    .card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: var(--shadow-xl);
    }

    .card-header {
      background: var(--bg-elevated) !important;
      border-bottom: 1px solid var(--border-color) !important;
      font-weight: 700 !important;
      padding: 1.5rem !important;
      animation: slideInFromTop 0.6s ease-out 0.3s both;
    }

    /* =================================
       ANIMACIÓN DE CARGA
    ================================= */

    /* Animación de carga moderna */
    .loading {
      color: var(--text-primary) !important;
      background: var(--bg-card) !important;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      justify-content: center !important;
      min-height: 400px !important;
      border-radius: var(--radius-xl) !important;
      box-shadow: var(--shadow-lg) !important;
      border: 1px solid var(--border-color) !important;
      animation: scaleIn 0.8s ease-out both;
    }

    .loading img {
      filter: brightness(1.2) !important;
      border-radius: 50% !important;
      animation: float 2s ease-in-out infinite;
    }

    .loading span {
      font-weight: 500 !important;
      margin-top: 1rem !important;
      color: var(--text-secondary) !important;
      animation: gentlePulse 2s infinite;
    }

    /* =================================
       SCROLLBAR Y UTILIDADES
    ================================= */

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg-primary);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border-color);
      border-radius: 4px;
      transition: var(--transition);
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--border-light);
      animation: gentlePulse 1s infinite;
    }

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
    #buttonContainer {
      animation: slideInFromBottom 0.8s ease-out both;
    }

    #buttonContainer .button {
      display: inline-block !important;
      border-radius: var(--radius) var(--radius) 0 0 !important;
      background: var(--bg-card) !important;
      color: var(--text-primary) !important;
      padding: 12px 20px !important;
      cursor: pointer !important;
      border: 1px solid var(--border-color) !important;
      font-weight: 600 !important;
      transition: var(--transition) !important;
      animation: scaleIn 0.6s ease-out both;
    }

    #buttonContainer .button:hover {
      background: var(--bg-hover) !important;
      transform: translateY(-5px) scale(1.05) !important;
    }

    /* =================================
       RESPONSIVE MEJORADO
    ================================= */

    /* Responsive */
    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 1.2rem !important;
      }
      
      #sidebar {
        min-width: 80px !important;
        max-width: 80px !important;
        animation: slideInFromLeft 0.6s ease-out;
      }

      #sidebar ul.components li a span {
        display: none !important;
      }
      
      #content {
        padding: 1rem !important;
        animation: slideInFromBottom 0.8s ease-out 0.4s both;
      }

      .user-logo h1 {
        display: none !important;
      }

      .img.bg-wrap {
        padding: 1.5rem 0.5rem !important;
      }

      .card {
        margin-bottom: 1rem;
        animation-delay: 0.2s;
      }
    }

    /* =================================
       DATATABLES TEMA OSCURO ANIMADO
    ================================= */

    /* DataTables tema oscuro */
    .dataTables_wrapper {
      animation: slideInFromBottom 0.8s ease-out 0.3s both;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      color: var(--text-primary) !important;
      animation: slideInFromBottom 0.6s ease-out both;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      background: var(--bg-elevated) !important;
      border: 1px solid var(--border-color) !important;
      color: var(--text-primary) !important;
      border-radius: var(--radius) !important;
      transition: var(--transition);
    }

    .dataTables_wrapper .dataTables_filter input:focus {
      transform: scale(1.02);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    .page-link {
      background: var(--bg-elevated) !important;
      border-color: var(--border-color) !important;
      color: var(--text-primary) !important;
      transition: var(--transition);
    }

    .page-link:hover {
      background: var(--bg-hover) !important;
      border-color: var(--border-color) !important;
      color: var(--text-primary) !important;
      transform: translateY(-2px);
    }

    .page-item.active .page-link {
      background: var(--primary-color) !important;
      border-color: var(--primary-color) !important;
      animation: gentlePulse 2s infinite;
    }

    /* =================================
       MEJORAS DE ACCESIBILIDAD ANIMADAS
    ================================= */

    /* Mejoras de accesibilidad */
    .nav-link:focus,
    .components a:focus,
    .btn:focus {
      outline: 2px solid var(--primary-color) !important;
      outline-offset: 2px !important;
      animation: gentlePulse 1s infinite;
    }

    /* =================================
       ANIMACIONES ADICIONALES
    ================================= */

    /* Animación principal del wrapper */
    .wrapper {
      animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Estados especiales animados */
    .navbar-nav .nav-link.active {
      color: var(--primary-light) !important;
      background: rgba(99, 102, 241, 0.15) !important;
      animation: gentlePulse 3s infinite;
    }

    /* =================================
       EFECTOS ADICIONALES AVANZADOS
    ================================= */

    /* Efecto de typing para textos */
    @keyframes typing {
      from { width: 0 }
      to { width: 100% }
    }

    /* Efecto de parpadeo */
    @keyframes blink {
      0%, 50% { opacity: 1; }
      51%, 100% { opacity: 0; }
    }

    /* Efecto de rebote suave */
    @keyframes bounceIn {
      0% {
        opacity: 0;
        transform: scale(0.3) translateY(-100px);
      }
      50% {
        opacity: 1;
        transform: scale(1.05) translateY(0);
      }
      70% {
        transform: scale(0.9);
      }
      100% {
        opacity: 1;
        transform: scale(1);
      }
    }

    /* Efecto de zoom con rotación */
    @keyframes zoomRotate {
      0% {
        opacity: 0;
        transform: scale(0) rotate(-180deg);
      }
      100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
      }
    }

    /* Efecto de deslizamiento lateral */
    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(100px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    /* Efecto de expansión */
    @keyframes expand {
      from {
        opacity: 0;
        transform: scaleX(0);
      }
      to {
        opacity: 1;
        transform: scaleX(1);
      }
    }

    /* Efecto de degradado animado para fondos */
    @keyframes gradientShift {
      0% {
        background-position: 0% 50%;
      }
      50% {
        background-position: 100% 50%;
      }
      100% {
        background-position: 0% 50%;
      }
    }

    /* Aplicar efecto de degradado animado al body */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(-45deg, 
        rgba(15, 15, 35, 0.9), 
        rgba(22, 33, 62, 0.8), 
        rgba(30, 41, 59, 0.7), 
        rgba(30, 42, 58, 0.9));
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      z-index: -2;
      pointer-events: none;
    }

    /* Partículas flotantes de fondo */
    body::after {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: 
        radial-gradient(2px 2px at 20% 30%, rgba(99, 102, 241, 0.3), transparent),
        radial-gradient(2px 2px at 40% 70%, rgba(6, 182, 212, 0.2), transparent),
        radial-gradient(1px 1px at 90% 40%, rgba(16, 185, 129, 0.3), transparent),
        radial-gradient(1px 1px at 60% 90%, rgba(245, 158, 11, 0.2), transparent);
      background-size: 200px 200px, 300px 300px, 150px 150px, 250px 250px;
      animation: float 20s linear infinite;
      z-index: -1;
      pointer-events: none;
      opacity: 0.5;
    }

    /* Clases utilitarias para animaciones específicas */
    .animate-bounce-in {
      animation: bounceIn 0.8s ease-out both;
    }

    .animate-zoom-rotate {
      animation: zoomRotate 0.6s ease-out both;
    }

    .animate-slide-right {
      animation: slideInRight 0.8s ease-out both;
    }

    .animate-expand {
      animation: expand 0.6s ease-out both;
    }

    .animate-delay-1 { animation-delay: 0.2s; }
    .animate-delay-2 { animation-delay: 0.4s; }
    .animate-delay-3 { animation-delay: 0.6s; }
    .animate-delay-4 { animation-delay: 0.8s; }
    .animate-delay-5 { animation-delay: 1.0s; }

    /* Efectos hover mejorados */
    .btn:hover {
      animation: none;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, var(--primary-light), var(--primary-color)) !important;
      box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4) !important;
    }

    .btn-success:hover {
      background: linear-gradient(135deg, #10b981, var(--accent-emerald)) !important;
      box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4) !important;
    }

    /* Mejoras en tooltips y elementos interactivos */
    [data-toggle="tooltip"]:hover {
      transform: scale(1.05);
      transition: var(--transition);
    }

    /* Efectos de glassmorphism */
    .glass-effect {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    }

    /* Aplicar glassmorphism a ciertos elementos */
    .navbar,
    .card {
      backdrop-filter: blur(20px);
    }

    /* Efecto de neón sutil */
    .neon-glow:hover {
      box-shadow: 
        0 0 5px var(--primary-color),
        0 0 10px var(--primary-color),
        0 0 15px var(--primary-color),
        0 0 20px var(--primary-color);
      transition: box-shadow 0.3s ease;
    }

    /* Aplicar efecto neón a elementos específicos */
    .btn-primary,
    #sidebar ul.components li.active a {
      transition: box-shadow 0.3s ease;
    }

    .btn-primary:hover {
      box-shadow: 
        var(--shadow-md),
        0 0 20px rgba(99, 102, 241, 0.3);
    }

    /* Mejoras en la animación de carga */
    .loading-spinner {
      width: 50px;
      height: 50px;
      border: 4px solid var(--border-color);
      border-top: 4px solid var(--primary-color);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Estados de animación condicionales */
    .reduced-motion {
      animation: none !important;
      transition: none !important;
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>

</head>

<nav class="navbar navbar-expand-lg navbar-light">
  <a class="navbar-brand" href="#">
    <i class="fas fa-project-diagram"></i>
    Administración de proyectos SR
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteClientes') }}" onclick="cargar();">
          <i class="fas fa-chart-bar"></i>Reporte Clientes
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteEmpleados/0') }}" onclick="cargar();">
          <i class="fas fa-users"></i>Reporte Empleados
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/reporteProyectosTareas') }}" onclick="cargar();">
          <i class="fas fa-tasks"></i>Proyecto y Tareas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/proyectoEstrella') }}" onclick="cargar();">
          <i class="fas fa-star"></i>Proyectos Principales
        </a>
      </li>
    </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:50px; height:50px;" src="{{asset('/images/sr-negras.png')}}" />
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
            <img class="img" style="width: 85px; height: 85px; border-radius: 50%; object-fit: cover;" src="{{$url}}" id="image">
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
      <li class="active">
        <a href="{{ url('/homeAdmin') }}" onclick="cargar();">
          <span class="fas fa-home"></span>
          Home
        </a>
      </li>
      <li>
        <a href="{{ url('/') }}" onclick="cargar();">
          <span class="fas fa-briefcase"></span>
          Clientes
        </a>
      </li>
      <li>
        <a href="{{ url('/empleados') }}" onclick="cargar();">
          <span class="fas fa-user-circle"></span>
          Empleados
        </a>
      </li>
      <li>
        <a href="{{ url('/proyectos') }}" onclick="cargar();">
          <span class="fas fa-cogs"></span>
          Proyectos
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

  <!-- Page Content  -->
  <div id="content" class="p-4 p-md-5 pt-5">

    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script src="{{asset('/js/popper.js')}}"></script>
    <script src="{{asset('/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/js/main.js')}}"></script>

    <style>
      .waterfall {
        display: flex;
        justify-content: center;
        gap: 8px;
        padding: 1rem 0;
      }

      .drop {
        width: 12px;
        height: 24px;
        background: #3498db; /* azul agua */
        border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%; /* forma gota */
        opacity: 0.6;
        animation: drop-fall 1.2s infinite ease-in-out;
      }

      /* Hacemos que cada gota empiece la animación en distinto tiempo */
      .drop:nth-child(1) { animation-delay: 0s; }
      .drop:nth-child(2) { animation-delay: 0.2s; }
      .drop:nth-child(3) { animation-delay: 0.4s; }
      .drop:nth-child(4) { animation-delay: 0.6s; }
      .drop:nth-child(5) { animation-delay: 0.8s; }

      @keyframes drop-fall {
        0% {
          transform: translateY(0) scaleY(1);
          opacity: 0.6;
        }
        50% {
          transform: translateY(20px) scaleY(1.2);
          opacity: 1;
        }
        100% {
          transform: translateY(40px) scaleY(0.5);
          opacity: 0;
        }
      }

    </style>
    <script type="text/javascript">
      // =================================
      // FUNCIONES ORIGINALES MANTENIDAS
      // =================================

      // Funcionalidad del sidebar collapse (mejorada con animaciones)
      $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
        
        // Agregar efecto de rotación al icono
        const icon = $(this).find('i');
        if ($('#sidebar').hasClass('active')) {
          icon.css('transform', 'rotate(90deg)');
        } else {
          icon.css('transform', 'rotate(0deg)');
        }
      });

      // Función de cambio de imagen (mantenida)
      document.getElementById('icono').addEventListener('click', function() {
        document.getElementById('archivo').click();
      });
      
      // Check for the File API support (mantenida)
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

      // Función de carga mejorada con animaciones
      function cargar() {
        $('#content').html(`
          <div class="loading animate-bounce-in" style="text-align:center;">
            <div class="waterfall">
              <div class="drop"></div>
              <div class="drop"></div>
              <div class="drop"></div>
              <div class="drop"></div>
              <div class="drop"></div>
            </div>
            <br/>
            <span style="font-weight: 500;">Un momento, por favor...</span>
          </div>
        `);
      }


      // =================================
      // NUEVAS FUNCIONES DE ANIMACIÓN
      // =================================

      // Detectar preferencias de movimiento reducido
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      
      if (prefersReducedMotion) {
        document.body.classList.add('reduced-motion');
      }

      // Inicializar animaciones cuando el DOM esté listo
      $(document).ready(function() {
        // Aplicar animaciones escalonadas a elementos del menú
        $('#sidebar ul.components li').each(function(index) {
          $(this).css('animation-delay', (0.7 + index * 0.1) + 's');
        });

        // Aplicar animaciones a cards si existen
        $('.card').each(function(index) {
          $(this).css('animation-delay', (0.3 + index * 0.2) + 's');
        });

        // Aplicar animaciones a elementos de la tabla
        $('.table tbody tr').each(function(index) {
          $(this).css('animation-delay', (0.1 + (index % 10) * 0.05) + 's');
        });

        // Efecto de parallax suave en el scroll
        $(window).scroll(function() {
          const scrolled = $(window).scrollTop();
          const parallax = scrolled * 0.5;
          
          if (!prefersReducedMotion) {
            $('body::after').css('transform', `translateY(${parallax}px)`);
          }
        });

        // Animación de entrada para contenido dinámico
        function animateNewContent() {
          $('#content').find('*').each(function(index) {
            const element = $(this);
            if (!element.hasClass('animated')) {
              element.addClass('animated');
              element.css({
                'animation': `slideInFromBottom 0.6s ease-out ${index * 0.05}s both`
              });
            }
          });
        }

        // Observer para elementos que entran en viewport
        if ('IntersectionObserver' in window && !prefersReducedMotion) {
          const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
          };

          const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
              if (entry.isIntersecting) {
                const element = entry.target;
                element.style.animation = 'slideInFromBottom 0.6s ease-out both';
                observer.unobserve(element);
              }
            });
          }, observerOptions);

          // Observar elementos que se cargan dinámicamente
          setTimeout(() => {
            document.querySelectorAll('.card, .table, .btn').forEach(el => {
              observer.observe(el);
            });
          }, 1000);
        }

        // Efectos de hover mejorados
        $('.btn').hover(
          function() {
            if (!prefersReducedMotion) {
              $(this).css('transform', 'translateY(-3px) scale(1.02)');
            }
          },
          function() {
            if (!prefersReducedMotion) {
              $(this).css('transform', 'translateY(0) scale(1)');
            }
          }
        );

        // Efecto de ondas en botones
        $('.btn').on('click', function(e) {
          if (prefersReducedMotion) return;
          
          const button = $(this);
          const circle = $('<span class="ripple"></span>');
          
          const diameter = Math.max(button.width(), button.height());
          const radius = diameter / 2;
          
          circle.css({
            width: diameter,
            height: diameter,
            left: e.pageX - button.offset().left - radius,
            top: e.pageY - button.offset().top - radius,
            position: 'absolute',
            background: 'rgba(255, 255, 255, 0.3)',
            borderRadius: '50%',
            transform: 'scale(0)',
            animation: 'ripple 0.6s linear',
            pointerEvents: 'none'
          });
          
          button.css('position', 'relative').css('overflow', 'hidden');
          button.append(circle);
          
          setTimeout(() => circle.remove(), 600);
        });

        // CSS para el efecto ripple
        const rippleStyles = `
          @keyframes ripple {
            to {
              transform: scale(4);
              opacity: 0;
            }
          }
        `;
        $('<style>').text(rippleStyles).appendTo('head');

        // Mejorar la experiencia del navbar responsive
        $('.navbar-toggler').click(function() {
          $('#navbarSupportedContent').toggleClass('show');
          const icon = $(this).find('.navbar-toggler-icon');
          
          if (!prefersReducedMotion) {
            if ($('#navbarSupportedContent').hasClass('show')) {
              icon.css('transform', 'rotate(90deg)');
            } else {
              icon.css('transform', 'rotate(0deg)');
            }
          }
        });

        // Cerrar navbar en móviles al hacer click en un enlace
        $('.navbar-nav .nav-link').click(function() {
          $('.navbar-collapse').removeClass('show');
          if (!prefersReducedMotion) {
            $('.navbar-toggler-icon').css('transform', 'rotate(0deg)');
          }
        });

        // Actualizar estado activo del menú con animación
        function setActiveMenuItem(element) {
          $('#sidebar ul.components li').removeClass('active');
          $(element).closest('li').addClass('active');
          
          if (!prefersReducedMotion) {
            $(element).closest('li').css('animation', 'gentlePulse 0.6s ease-out');
          }
        }

        // Agregar funcionalidad a los enlaces del sidebar
        $('#sidebar ul.components li a').click(function(e) {
          setActiveMenuItem(this);
        });

        // Efectos adicionales para DataTables cuando se inicialicen
        $(document).on('init.dt', function() {
          $('.dataTables_wrapper').addClass('animate-slide-right');
          
          $('.dataTables_wrapper .dataTables_length').addClass('animate-delay-1');
          $('.dataTables_wrapper .dataTables_filter').addClass('animate-delay-2');
          $('.dataTables_wrapper .dataTables_paginate').addClass('animate-delay-3');
        });

        // Función para animar elementos al cargar contenido nuevo
        window.animateContent = function() {
          if (prefersReducedMotion) return;
          
          $('#content').find('*').not('.animated').each(function(index) {
            const element = $(this);
            element.addClass('animated');
            
            setTimeout(() => {
              element.css({
                'opacity': '0',
                'transform': 'translateY(30px)'
              }).animate({
                'opacity': 1
              }, 300).css('transform', 'translateY(0)');
            }, index * 50);
          });
        };

        // Mejorar la accesibilidad con navegación por teclado
        $(document).keydown(function(e) {
          // Esc para cerrar modales o menús
          if (e.keyCode === 27) {
            $('.navbar-collapse').removeClass('show');
            if (!prefersReducedMotion) {
              $('.navbar-toggler-icon').css('transform', 'rotate(0deg)');
            }
          }
        });

        // Sistema de notificaciones animadas (opcional)
        window.showNotification = function(message, type = 'info') {
          const notification = $(`
            <div class="notification notification-${type}" style="
              position: fixed;
              top: 20px;
              right: 20px;
              background: var(--bg-card);
              color: var(--text-primary);
              padding: 1rem 1.5rem;
              border-radius: var(--radius);
              box-shadow: var(--shadow-lg);
              border-left: 4px solid var(--primary-color);
              z-index: 9999;
              opacity: 0;
              transform: translateX(100%);
            ">
              ${message}
            </div>
          `);
          
          $('body').append(notification);
          
          if (!prefersReducedMotion) {
            notification.animate({
              opacity: 1,
              transform: 'translateX(0)'
            }, 300);
            
            setTimeout(() => {
              notification.animate({
                opacity: 0,
                transform: 'translateX(100%)'
              }, 300, function() {
                notification.remove();
              });
            }, 3000);
          } else {
            notification.css({opacity: 1, transform: 'translateX(0)'});
            setTimeout(() => notification.remove(), 3000);
          }
        };

        // Efectos de tipeo para títulos (opcional)
        window.typeWriter = function(element, text, speed = 100) {
          if (prefersReducedMotion) {
            $(element).text(text);
            return;
          }
          
          let i = 0;
          $(element).text('');
          
          function type() {
            if (i < text.length) {
              $(element).text($(element).text() + text.charAt(i));
              i++;
              setTimeout(type, speed);
            }
          }
          
          type();
        };
      });
    </script>

</body>
</html>