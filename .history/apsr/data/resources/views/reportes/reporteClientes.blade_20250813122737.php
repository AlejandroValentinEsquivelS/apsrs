@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
?>

<style>
/* Variables adicionales para el diseño premium */
:root {
  --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  --gradient-success: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
  --gradient-info: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
  --gradient-warning: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
  --gradient-dark: linear-gradient(135deg, #434343 0%, #000000 100%);
  --glass-bg: rgba(255, 255, 255, 0.1);
  --glass-border: rgba(255, 255, 255, 0.2);
  --premium-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  --premium-shadow-hover: 0 30px 60px rgba(0, 0, 0, 0.15);
  --neon-glow: 0 0 20px rgba(102, 126, 234, 0.3);
}

/* Reset y base mejorados */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
  background-size: 400% 400%;
  animation: gradientShift 15s ease infinite;
  min-height: 100vh;
}

@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* Contenedor principal con glassmorphism */
.clients-container {
  padding: 2rem;
  animation: containerEnter 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  position: relative;
}

.clients-container::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="75" cy="75" r="1.5" fill="rgba(255,255,255,0.02)"/><circle cx="50" cy="10" r="0.8" fill="rgba(255,255,255,0.04)"/><circle cx="10" cy="90" r="1.2" fill="rgba(255,255,255,0.03)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
  pointer-events: none;
  z-index: -1;
}

@keyframes containerEnter {
  0% {
    opacity: 0;
    transform: translateY(30px) scale(0.95);
  }
  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

/* Header premium con múltiples capas */
.page-header {
  background: var(--glass-bg);
  backdrop-filter: blur(20px) saturate(180%);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  padding: 3rem 2.5rem;
  margin-bottom: 2.5rem;
  box-shadow: var(--premium-shadow);
  position: relative;
  overflow: hidden;
  animation: headerSlideIn 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.page-header::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: conic-gradient(from 0deg, transparent, rgba(255,255,255,0.1), transparent);
  animation: rotate 20s linear infinite;
  z-index: -1;
}

.page-header::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: var(--gradient-primary);
  border-radius: 2px;
}

@keyframes headerSlideIn {
  0% {
    opacity: 0;
    transform: translateY(-50px) rotateX(15deg);
  }
  100% {
    opacity: 1;
    transform: translateY(0) rotateX(0deg);
  }
}

@keyframes rotate {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.page-header h3 {
  font-size: 2.5rem;
  font-weight: 800;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin: 0;
  letter-spacing: -0.02em;
  animation: titleAppear 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.3s both;
  position: relative;
}

.page-header h3::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 0;
  width: 60px;
  height: 3px;
  background: var(--gradient-primary);
  border-radius: 2px;
  animation: lineExpand 1s ease-out 1.8s both;
}

@keyframes titleAppear {
  0% {
    opacity: 0;
    transform: translateX(-30px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes lineExpand {
  0% { width: 0; }
  100% { width: 60px; }
}

.page-header .subtitle {
  margin-top: 1rem;
  font-size: 1.2rem;
  font-weight: 500;
  color: rgba(255, 255, 255, 0.8);
  animation: subtitleFade 1.5s ease-out 0.6s both;
}

@keyframes subtitleFade {
  0% {
    opacity: 0;
    transform: translateX(-20px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

.header-icon {
  display: inline-block;
  margin-right: 1rem;
  padding: 0.5rem;
  background: var(--glass-bg);
  border-radius: 12px;
  border: 1px solid var(--glass-border);
  animation: iconFloat 3s ease-in-out infinite;
}

@keyframes iconFloat {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-5px); }
}

/* Contenedor de tabla premium */
.table-container {
  background: var(--glass-bg);
  backdrop-filter: blur(20px) saturate(180%);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  box-shadow: var(--premium-shadow);
  overflow: hidden;
  position: relative;
  animation: tableContainerSlide 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.4s both;
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.table-container:hover {
  box-shadow: var(--premium-shadow-hover);
  transform: translateY(-2px);
}

@keyframes tableContainerSlide {
  0% {
    opacity: 0;
    transform: translateY(40px) scale(0.95);
  }
  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.table-container::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: var(--gradient-primary);
  animation: progressBar 2s ease-out;
}

@keyframes progressBar {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(0); }
}

/* Header de tabla mejorado */
.table-header {
  padding: 2rem 2.5rem;
  background: var(--glass-bg);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid var(--glass-border);
  display: flex;
  justify-content: space-between;
  align-items: center;
  animation: headerContentSlide 1s ease-out 0.8s both;
}

@keyframes headerContentSlide {
  0% {
    opacity: 0;
    transform: translateY(-20px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

.table-header h4 {
  margin: 0;
  font-weight: 700;
  font-size: 1.4rem;
  color: white;
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.table-header-icon {
  padding: 0.5rem;
  background: var(--gradient-primary);
  border-radius: 12px;
  color: white;
  animation: iconPulse 2s ease-in-out infinite;
}

@keyframes iconPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}

.stats-badge {
  background: var(--gradient-success);
  padding: 0.75rem 1.5rem;
  border-radius: 16px;
  font-weight: 600;
  color: white;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  box-shadow: 0 8px 24px rgba(67, 233, 123, 0.3);
  animation: badgeAppear 1s ease-out 1.2s both;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

@keyframes badgeAppear {
  0% {
    opacity: 0;
    transform: scale(0.8);
  }
  100% {
    opacity: 1;
    transform: scale(1);
  }
}

/* DataTables wrapper premium */
.dataTables_wrapper {
  padding: 2.5rem;
  animation: wrapperFadeIn 1s ease-out 1s both;
}

@keyframes wrapperFadeIn {
  0% { opacity: 0; }
  100% { opacity: 1; }
}

/* Controles de DataTables mejorados */
.dataTables_length,
.dataTables_filter {
  margin-bottom: 2rem;
}

.dataTables_length select,
.dataTables_filter input {
  background: var(--glass-bg) !important;
  backdrop-filter: blur(10px) !important;
  border: 1px solid var(--glass-border) !important;
  color: white !important;
  border-radius: 12px !important;
  padding: 0.75rem 1.25rem !important;
  font-weight: 500 !important;
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
}

.dataTables_length select:focus,
.dataTables_filter input:focus {
  border-color: rgba(102, 126, 234, 0.8) !important;
  box-shadow: var(--neon-glow) !important;
  outline: none !important;
  transform: translateY(-2px) !important;
}

.dataTables_filter {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.dataTables_filter label {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-weight: 600;
  color: white;
}

.dataTables_filter input {
  min-width: 350px;
}

/* Botones de exportación premium */
.dt-buttons {
  margin-bottom: 2rem;
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.dt-button {
  background: var(--glass-bg) !important;
  backdrop-filter: blur(10px) !important;
  border: 1px solid var(--glass-border) !important;
  color: white !important;
  padding: 0.875rem 1.5rem !important;
  border-radius: 14px !important;
  font-weight: 600 !important;
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
  display: flex !important;
  align-items: center !important;
  gap: 0.5rem !important;
  position: relative !important;
  overflow: hidden !important;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
  font-size: 0.85rem !important;
}

.dt-button::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  transition: left 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  z-index: -1;
}

.dt-button:hover {
  transform: translateY(-3px) scale(1.02) !important;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
  border-color: rgba(255, 255, 255, 0.4) !important;
}

.dt-button:hover::before {
  left: 0;
}

.dt-button.btn-success::before {
  background: var(--gradient-success) !important;
}

.dt-button.btn-danger::before {
  background: var(--gradient-secondary) !important;
}

.dt-button.btn-info::before {
  background: var(--gradient-info) !important;
}

.dt-button:active {
  transform: translateY(-1px) scale(0.98) !important;
}

/* Tabla principal premium */
#example {
  width: 100% !important;
  border-collapse: separate;
  border-spacing: 0;
  background: transparent !important;
}

#example thead th {
  background: var(--glass-bg) !important;
  backdrop-filter: blur(10px) !important;
  border: none !important;
  border-bottom: 2px solid var(--glass-border) !important;
  color: white !important;
  font-weight: 700 !important;
  padding: 1.5rem !important;
  font-size: 0.9rem !important;
  text-transform: uppercase !important;
  letter-spacing: 1px !important;
  position: relative !important;
  text-align: center !important;
}

#example thead th:first-child {
  border-top-left-radius: 0;
}

#example thead th:last-child {
  border-top-right-radius: 0;
}

#example thead th::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  width: 0;
  height: 2px;
  background: var(--gradient-primary);
  transition: all 0.3s ease;
  transform: translateX(-50%);
}

#example thead th:hover::after {
  width: 80%;
}

#example tbody td {
  padding: 1.25rem !important;
  border: none !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
  color: white !important;
  font-weight: 500 !important;
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
  position: relative !important;
  backdrop-filter: blur(5px) !important;
  text-align: center !important;
}

#example tbody tr {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
  animation: rowSlideIn 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) both;
  background: rgba(255, 255, 255, 0.05) !important;
}

#example tbody tr:nth-child(odd) {
  background: rgba(255, 255, 255, 0.08) !important;
}

#example tbody tr:nth-child(1) { animation-delay: 0.1s; }
#example tbody tr:nth-child(2) { animation-delay: 0.15s; }
#example tbody tr:nth-child(3) { animation-delay: 0.2s; }
#example tbody tr:nth-child(4) { animation-delay: 0.25s; }
#example tbody tr:nth-child(5) { animation-delay: 0.3s; }

@keyframes rowSlideIn {
  0% {
    opacity: 0;
    transform: translateX(-30px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

#example tbody tr:hover {
  background: var(--glass-bg) !important;
  transform: translateY(-2px) scale(1.01);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
  border-radius: 12px;
}

#example tbody tr:hover td {
  color: white !important;
  transform: translateZ(0);
}

/* Estados de contacto premium */
.status-active {
  background: var(--gradient-success);
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 700;
  text-align: center;
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  min-width: 80px;
  box-shadow: 0 4px 15px rgba(67, 233, 123, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.2);
  animation: statusAppear 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.status-inactive {
  background: var(--gradient-dark);
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 700;
  text-align: center;
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  min-width: 80px;
  box-shadow: 0 4px 15px rgba(67, 67, 67, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.2);
  animation: statusAppear 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

@keyframes statusAppear {
  0% {
    opacity: 0;
    transform: scale(0.8);
  }
  100% {
    opacity: 1;
    transform: scale(1);
  }
}

/* Enlaces premium */
.premium-link {
  color: #4facfe !important;
  text-decoration: none !important;
  font-weight: 500 !important;
  transition: all 0.3s ease !important;
  position: relative !important;
}

.premium-link::after {
  content: '';
  position: absolute;
  bottom: -2px;
  left: 0;
  width: 0;
  height: 2px;
  background: var(--gradient-primary);
  transition: width 0.3s ease;
}

.premium-link:hover::after {
  width: 100%;
}

.premium-link:hover {
  color: #00f2fe !important;
  transform: translateY(-1px);
}

/* Categoría premium */
.category-badge {
  background: var(--glass-bg);
  backdrop-filter: blur(10px);
  border: 1px solid var(--glass-border);
  padding: 0.4rem 0.8rem;
  border-radius: 12px;
  font-size: 0.8rem;
  font-weight: 600;
  color: white;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.category-badge:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

/* Paginación premium */
.dataTables_paginate {
  margin-top: 2rem;
}

.pagination {
  justify-content: center;
  gap: 0.5rem;
}

.page-item .page-link {
  background: var(--glass-bg) !important;
  backdrop-filter: blur(10px) !important;
  border: 1px solid var(--glass-border) !important;
  color: white !important;
  padding: 0.75rem 1rem !important;
  border-radius: 12px !important;
  font-weight: 600 !important;
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
  margin: 0 !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
}

.page-item .page-link:hover {
  background: var(--gradient-primary) !important;
  border-color: rgba(255, 255, 255, 0.3) !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4) !important;
}

.page-item.active .page-link {
  background: var(--gradient-primary) !important;
  border-color: rgba(255, 255, 255, 0.3) !important;
  color: white !important;
  transform: scale(1.1) !important;
  box-shadow: var(--neon-glow) !important;
}

/* Info de tabla premium */
.dataTables_info {
  color: rgba(255, 255, 255, 0.8) !important;
  font-weight: 600 !important;
  padding: 1.5rem 0 !important;
  display: flex !important;
  align-items: center !important;
  gap: 0.5rem !important;
}

/* Loading overlay premium */
.table-loading {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: var(--glass-bg);
  backdrop-filter: blur(20px);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  border-radius: 24px;
}

.table-loading .spinner-border {
  width: 4rem;
  height: 4rem;
  border: 4px solid rgba(255, 255, 255, 0.2);
  border-top: 4px solid white;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.table-loading span {
  margin-top: 1.5rem;
  font-weight: 600;
  color: white;
  font-size: 1.1rem;
}

/* Responsive premium */
@media (max-width: 768px) {
  .clients-container {
    padding: 1rem;
  }
  
  .page-header {
    padding: 2rem 1.5rem;
    text-align: center;
  }
  
  .page-header h3 {
    font-size: 1.8rem;
  }
  
  .table-header {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
    padding: 1.5rem;
  }
  
  .dt-buttons {
    justify-content: center;
  }
  
  .dataTables_filter input {
    min-width: 100%;
  }
  
  .dataTables_wrapper {
    padding: 1.5rem;
  }
}

/* Efectos especiales */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

@keyframes glow {
  0%, 100% { box-shadow: 0 0 5px rgba(102, 126, 234, 0.5); }
  50% { box-shadow: 0 0 20px rgba(102, 126, 234, 0.8); }
}

/* Notificaciones premium */
.notification {
  background: var(--glass-bg) !important;
  backdrop-filter: blur(20px) !important;
  border: 1px solid var(--glass-border) !important;
  border-radius: 16px !important;
  box-shadow: var(--premium-shadow) !important;
  color: white !important;
}
</style>

<div class="clients-container">
  <!-- Header premium -->
  <div class="page-header">
    <h3>
      <span class="header-icon">
        <i class="fas fa-chart-network"></i>
      </span>
      Sistema de Gestión de Clientes
    </h3>
    <div class="subtitle">Plataforma integral para administración de relaciones comerciales</div>
  </div>

  <!-- Contenedor de tabla premium -->
  <div class="table-container">
    <div class="table-header">
      <h4>
        <span class="table-header-icon">
          <i class="fas fa-database"></i>
        </span>
        Base de Datos de Clientes
      </h4>
      <div class="stats-badge">
        <i class="fas fa-chart-pie"></i>
        <span id="total-records">Cargando datos...</span>
      </div>
    </div>
    
    <div class="table-responsive">
      <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
          <tr>
            <th><i class="fas fa-building-columns"></i> Cliente</th>
            <th><i class="fas fa-certificate"></i> Razón Social</th>
            <th><i class="fas fa-network-wired"></i> Clasificación</th>
            <th><i class="fas fa-user-tie"></i> Contacto</th>
            <th><i class="fas fa-id-badge"></i> Cargo</th>
            <th><i class="fas fa-at"></i> Email</th>
            <th><i class="fas fa-mobile-alt"></i> Móvil</th>
            <th><i class="fas fa-phone-office"></i> Oficina</th>
            <th><i class="fas fa-toggle-on"></i> Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $clientes = json_decode(file_get_contents($baseAPSRAPI . 'clientes'));
          $totalRecords = 0;
          foreach ($clientes as $cliente) {
            $pertenece = $cliente->pertenece;
            $perteneceSin_ = str_replace("_", " ", $pertenece); 
            $contactos = json_decode(file_get_contents($baseAPSRAPI . 'consultarContactos/' . $cliente->id_cliente));
            
            foreach ($contactos as $contacto) { 
              $totalRecords++;
          ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($cliente->nombre); ?></strong></td>
              <td><?php echo htmlspecialchars($cliente->razon_social); ?></td>
              <td><span class="category-badge"><?php echo htmlspecialchars($perteneceSin_); ?></span></td>
              <td><?php echo htmlspecialchars($contacto->nombre); ?></td>
              <td><em><?php echo htmlspecialchars($contacto->puesto); ?></em></td>
              <td><a href="mailto:<?php echo htmlspecialchars($contacto->correo); ?>" class="premium-link"><?php echo htmlspecialchars($contacto->correo); ?></a></td>
              <td><a href="tel:<?php echo htmlspecialchars($contacto->telefono); ?>" class="premium-link"><?php echo htmlspecialchars($contacto->telefono); ?></a></td>
              <td><a href="tel:<?php echo htmlspecialchars($contacto->tel_oficina); ?>" class="premium-link"><?php echo htmlspecialchars($contacto->tel_oficina); ?></a></td>
              <td>
                <?php if ($contacto->activo == 1) { ?>
                  <span class="status-active">
                    <i class="fas fa-check-circle"></i>
                    Activo
                  </span>
                <?php } else { ?>
                  <span class="status-inactive">
                    <i class="fas fa-times-circle"></i>
                    Inactivo
                  </span>
                <?php } ?>
              </td>
            </tr>
          <?php 
            } 
          } 
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Enlaces CSS para DataTables -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

<!-- Scripts JavaScript -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
  // Actualizar contador de registros con animación
  const totalRecords = <?php echo $totalRecords; ?>;
  setTimeout(() => {
    $('#total-records').text(totalRecords + ' registros activos');
  }, 1000);
  
  // Configuración de DataTable premium
  var table = $('#example').DataTable({
    language: {
      "lengthMenu": "Mostrar _MENU_ registros por página",
      "zeroRecords": "No se encontraron resultados en la base de datos",
      "info": "Mostrando _START_ a _END_ de _TOTAL_ registros totales",
      "infoEmpty": "Sin registros disponibles",
      "infoFiltered": "(filtrado de _MAX_ registros totales)",
      "sSearch": "Búsqueda avanzada:",
      "oPaginate": {
        "sFirst": "Inicio",
        "sLast": "Final",
        "sNext": "Siguiente",
        "sPrevious": "Anterior"
      },
      "sProcessing": "Procesando información...",
      "loadingRecords": "Cargando base de datos...",
      "emptyTable": "No hay información disponible"
    },
    responsive: true,
    dom: 'Bfrtilp',
    pageLength: 15,
    lengthMenu: [[10, 15, 25, 50, 100, -1], [10, 15, 25, 50, 100, "Todos"]],
    order: [[0, 'asc']],
    buttons: [
      {
        extend: 'excelHtml5',
        text: '<i class="fas fa-file-spreadsheet"></i> Exportar Excel',
        titleAttr: 'Descargar como archivo Excel',
        className: 'btn btn-success',
        title: 'Base de Datos - Clientes y Contactos',
        messageTop: 'Reporte generado automáticamente - Sistema de Gestión',
        filename: function() {
          var f = new Date();
          return "BD_Clientes_" + f.getFullYear() + "-" + String(f.getMonth() + 1).padStart(2, '0') + "-" + String(f.getDate()).padStart(2, '0');
        },
        exportOptions: {
          columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
          modifier: {
            search: 'applied',
            order: 'applied'
          }
        }
      },
      {
        extend: 'pdfHtml5',
        text: '<i class="fas fa-file-pdf"></i> Generar PDF',
        titleAttr: 'Descargar como documento PDF',
        className: 'btn btn-danger',
        title: 'Base de Datos - Clientes y Contactos',
        messageTop: 'Reporte oficial del sistema de gestión de clientes',
        filename: function() {
          var f = new Date();
          return "Reporte_Clientes_" + f.getFullYear() + "-" + String(f.getMonth() + 1).padStart(2, '0') + "-" + String(f.getDate()).padStart(2, '0');
        },
        orientation: 'landscape',
        pageSize: 'A4',
        customize: function(doc) {
          doc.defaultStyle.fontSize = 8;
          doc.styles.tableHeader.fontSize = 9;
          doc.styles.tableHeader.fillColor = '#667eea';
          doc.styles.title.fontSize = 16;
          doc.styles.title.color = '#667eea';
        },
        exportOptions: {
          columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
          modifier: {
            search: 'applied',
            order: 'applied'
          }
        }
      },
      {
        extend: 'print',
        text: '<i class="fas fa-print"></i> Imprimir Reporte',
        titleAttr: 'Imprimir tabla completa',
        className: 'btn btn-info',
        title: 'Base de Datos - Clientes y Contactos',
        messageTop: 'Reporte impreso del sistema de gestión - ' + new Date().toLocaleDateString(),
        customize: function(win) {
          $(win.document.body).css('font-size', '10pt');
          $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit');
          $(win.document.body).find('h1').css({
            'color': '#667eea',
            'text-align': 'center',
            'margin-bottom': '20px'
          });
        }
      },
      {
        extend: 'copy',
        text: '<i class="fas fa-copy"></i> Copiar Datos',
        titleAttr: 'Copiar al portapapeles',
        className: 'btn btn-secondary',
        exportOptions: {
          columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
        }
      }
    ],
    initComplete: function(settings, json) {
      // Animaciones de entrada
      $('.dataTables_wrapper').css('opacity', '0').animate({'opacity': 1}, 800);
      
      // Personalizar controles
      $('.dataTables_length label').html(
        '<i class="fas fa-list-ul" style="margin-right: 0.5rem; color: white;"></i> Registros por página: ' + 
        $('.dataTables_length select')[0].outerHTML
      );
      
      $('.dataTables_filter label').html(
        '<i class="fas fa-search-plus" style="margin-right: 0.5rem; color: white;"></i> Búsqueda global: ' + 
        $('.dataTables_filter input')[0].outerHTML
      );
      
      $('.dataTables_info').prepend('<i class="fas fa-info-circle" style="margin-right: 0.5rem; color: rgba(255,255,255,0.8);"></i>');
      
      // Placeholder mejorado
      $('.dataTables_filter input').attr('placeholder', 'Buscar en toda la base de datos...');
      
      // Actualizar stats en tiempo real
      this.api().on('search.dt', function() {
        var info = table.page.info();
        $('#total-records').html(info.recordsDisplay + ' de ' + info.recordsTotal + ' registros');
      });
      
      // Mostrar notificación de carga completa
      setTimeout(() => {
        showNotification('Base de datos cargada correctamente', 'success');
      }, 1500);
    },
    drawCallback: function(settings) {
      // Re-animar filas después de filtrar/paginar
      $('#example tbody tr').each(function(index) {
        $(this).css({
          'opacity': '0',
          'transform': 'translateX(-30px)'
        }).delay(index * 30).animate({
          'opacity': 1
        }, 400, function() {
          $(this).css('transform', 'translateX(0)');
        });
      });
    }
  });
  
  // Efectos premium adicionales
  $('#example tbody').on('mouseenter', 'tr', function() {
    $(this).find('td').each(function(index) {
      $(this).css('transition-delay', (index * 0.03) + 's');
    });
  });
  
  // Tooltips profesionales
  $('.dt-button').each(function() {
    $(this).attr('data-toggle', 'tooltip');
    $(this).attr('data-placement', 'top');
    $(this).attr('data-trigger', 'hover');
  });
  
  $('[data-toggle="tooltip"]').tooltip({
    template: '<div class="tooltip" role="tooltip"><div class="arrow"></div><div class="tooltip-inner" style="background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); color: white;"></div></div>'
  });
  
  // Efectos de hover para botones
  $('.dt-button').hover(
    function() {
      $(this).find('i').css({
        'transform': 'scale(1.2) rotate(5deg)',
        'transition': 'all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94)'
      });
    },
    function() {
      $(this).find('i').css({
        'transform': 'scale(1) rotate(0deg)'
      });
    }
  );
  
  // Animación del badge de estadísticas
  setInterval(function() {
    $('.stats-badge').css('animation', 'badgeAppear 0.8s ease-out');
    setTimeout(function() {
      $('.stats-badge').css('animation', 'badgeAppear 1s ease-out infinite alternate');
    }, 800);
  }, 15000);
  
  // Loading overlay mejorado
  table.on('processing.dt', function(e, settings, processing) {
    if (processing) {
      $('.table-container').append(`
        <div class="table-loading">
          <div class="spinner-border" role="status"></div>
          <span>Procesando información de la base de datos...</span>
        </div>
      `);
    } else {
      $('.table-loading').fadeOut(400, function() {
        $(this).remove();
      });
    }
  });
  
  // Efectos de ripple para botones
  $('.dt-button').on('click', function(e) {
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
      pointerEvents: 'none',
      zIndex: 1000
    });
    
    button.css('position', 'relative').css('overflow', 'hidden');
    button.append(circle);
    
    setTimeout(() => circle.remove(), 600);
  });
  
  // Búsqueda avanzada con highlighting
  table.on('search.dt', function() {
    var searchTerm = $('.dataTables_filter input').val();
    if (searchTerm.length > 0) {
      $('#example tbody td').each(function() {
        var cellText = $(this).text();
        if (cellText.toLowerCase().includes(searchTerm.toLowerCase())) {
          $(this).css({
            'background': 'rgba(79, 172, 254, 0.2)',
            'border-radius': '6px',
            'transition': 'all 0.3s ease'
          });
        } else {
          $(this).css({
            'background': 'transparent'
          });
        }
      });
    } else {
      $('#example tbody td').css('background', 'transparent');
    }
  });
});

// Sistema de notificaciones premium
window.showNotification = function(message, type = 'info', duration = 5000) {
  const typeGradients = {
    'info': 'var(--gradient-primary)',
    'success': 'var(--gradient-success)',
    'warning': 'var(--gradient-warning)',
    'error': 'var(--gradient-secondary)'
  };
  
  const typeIcons = {
    'info': 'fas fa-info-circle',
    'success': 'fas fa-check-circle',
    'warning': 'fas fa-exclamation-triangle',
    'error': 'fas fa-times-circle'
  };
  
  const notification = $(`
    <div class="notification" style="
      position: fixed;
      top: 100px;
      right: 30px;
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      color: white;
      padding: 1.5rem 2rem;
      border-radius: 16px;
      box-shadow: var(--premium-shadow);
      border: 1px solid var(--glass-border);
      z-index: 10000;
      opacity: 0;
      transform: translateX(100%) scale(0.8);
      transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      max-width: 350px;
      border-left: 4px solid transparent;
      background-image: ${typeGradients[type] || typeGradients.info};
      background-clip: padding-box;
    ">
      <div style="display: flex; align-items: center; gap: 1rem;">
        <i class="${typeIcons[type] || typeIcons.info}" style="font-size: 1.2rem; opacity: 0.9;"></i>
        <span style="font-weight: 500; line-height: 1.4;">${message}</span>
      </div>
    </div>
  `);
  
  $('body').append(notification);
  
  // Animación de entrada
  setTimeout(() => {
    notification.css({
      opacity: 1,
      transform: 'translateX(0) scale(1)'
    });
  }, 100);
  
  // Animación de salida
  setTimeout(() => {
    notification.css({
      opacity: 0,
      transform: 'translateX(100%) scale(0.8)'
    });
    setTimeout(() => notification.remove(), 400);
  }, duration);
  
  // Click para cerrar
  notification.click(function() {
    $(this).css({
      opacity: 0,
      transform: 'translateX(100%) scale(0.8)'
    });
    setTimeout(() => $(this).remove(), 400);
  });
};

// CSS adicional para efectos
const additionalStyles = `
  @keyframes ripple {
    to {
      transform: scale(3);
      opacity: 0;
    }
  }
  
  .notification:hover {
    transform: translateX(0) scale(1.02) !important;
    cursor: pointer;
  }
  
  .dt-button i {
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }
`;
$('<style>').text(additionalStyles).appendTo('head');
</script>

</body>
</html>