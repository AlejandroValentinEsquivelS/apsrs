@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
?>

<style>
/* Estilos específicos para la vista de clientes manteniendo coherencia con el header */
.clients-container {
  padding: 2rem;
  animation: slideInFromBottom 0.8s ease-out;
}

.page-header {
  background: linear-gradient(135deg, var(--primary-color), var(--accent-teal));
  color: white;
  padding: 2.5rem;
  border-radius: var(--radius-xl);
  margin-bottom: 2rem;
  box-shadow: var(--shadow-xl);
  position: relative;
  overflow: hidden;
  animation: slideInFromTop 0.8s ease-out;
}

.page-header::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="3" fill="rgba(255,255,255,0.05)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
  animation: float 6s ease-in-out infinite;
}

.page-header h3 {
  font-size: 2rem;
  font-weight: 700;
  margin: 0;
  text-shadow: 0 2px 4px rgba(0,0,0,0.1);
  letter-spacing: -0.025em;
  animation: slideInFromLeft 1s ease-out 0.3s both;
}

.page-header .subtitle {
  opacity: 0.9;
  margin-top: 0.5rem;
  font-size: 1.1rem;
  font-weight: 400;
  animation: slideInFromLeft 1s ease-out 0.5s both;
}

.table-container {
  background: var(--bg-card);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-xl);
  overflow: hidden;
  border: 1px solid var(--border-color);
  animation: scaleIn 0.8s ease-out 0.3s both;
  position: relative;
}

.table-container::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, var(--primary-color), var(--accent-teal), var(--accent-emerald));
  animation: shimmer 3s infinite;
  background-size: 200% 100%;
}

.table-header {
  padding: 1.5rem 2rem;
  background: var(--bg-hover);
  border-bottom: 2px solid var(--border-color);
  display: flex;
  justify-content: space-between;
  align-items: center;
  animation: slideInFromRight 0.8s ease-out 0.5s both;
}

.table-header h4 {
  margin: 0;
  font-weight: 600;
  color: var(--text-primary);
  font-size: 1.25rem;
}

.stats-badge {
  background: linear-gradient(135deg, var(--accent-emerald), var(--accent-teal));
  color: white;
  padding: 0.5rem 1rem;
  border-radius: var(--radius);
  font-weight: 600;
  font-size: 0.9rem;
  animation: gentlePulse 3s infinite;
}

/* Mejoras para DataTables */
.dataTables_wrapper {
  padding: 2rem;
}

.dataTables_length,
.dataTables_filter,
.dataTables_info,
.dataTables_paginate {
  margin: 1rem 0;
}

.dataTables_length select,
.dataTables_filter input {
  background: var(--bg-card) !important;
  border: 2px solid var(--border-color) !important;
  color: var(--text-primary) !important;
  border-radius: var(--radius) !important;
  padding: 0.5rem 1rem !important;
  font-weight: 500 !important;
  transition: var(--transition) !important;
}

.dataTables_length select:focus,
.dataTables_filter input:focus {
  border-color: var(--primary-color) !important;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
  outline: none !important;
}

.dataTables_filter {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.dataTables_filter label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-weight: 500;
  color: var(--text-primary);
}

.dataTables_filter input {
  width: 300px;
}

/* Botones de exportación mejorados */
.dt-buttons {
  margin-bottom: 1.5rem;
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}

.dt-button {
  background: var(--bg-card) !important;
  border: 2px solid var(--border-color) !important;
  color: var(--text-primary) !important;
  padding: 0.75rem 1.25rem !important;
  border-radius: var(--radius) !important;
  font-weight: 500 !important;
  transition: var(--transition) !important;
  display: flex !important;
  align-items: center !important;
  gap: 0.5rem !important;
  position: relative !important;
  overflow: hidden !important;
}

.dt-button::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  transition: left 0.3s ease;
  z-index: -1;
}

.dt-button:hover {
  transform: translateY(-2px) !important;
  box-shadow: var(--shadow-md) !important;
  border-color: var(--primary-color) !important;
}

.dt-button:hover::before {
  left: 0;
}

.dt-button.btn-success {
  border-color: var(--accent-emerald) !important;
}

.dt-button.btn-success::before {
  background: var(--accent-emerald) !important;
  opacity: 0.1;
}

.dt-button.btn-danger {
  border-color: var(--accent-red) !important;
}

.dt-button.btn-danger::before {
  background: var(--accent-red) !important;
  opacity: 0.1;
}

.dt-button.btn-info {
  border-color: var(--accent-blue) !important;
}

.dt-button.btn-info::before {
  background: var(--accent-blue) !important;
  opacity: 0.1;
}

/* Tabla principal */
#example {
  width: 100% !important;
  border-collapse: separate;
  border-spacing: 0;
}

#example thead th {
  background: var(--bg-hover) !important;
  border: none !important;
  border-bottom: 2px solid var(--border-color) !important;
  color: var(--text-primary) !important;
  font-weight: 600 !important;
  padding: 1.25rem !important;
  font-size: 0.9rem !important;
  text-transform: uppercase !important;
  letter-spacing: 0.05em !important;
  position: relative !important;
}

#example thead th:first-child {
  border-top-left-radius: 0;
}

#example thead th:last-child {
  border-top-right-radius: 0;
}

#example tbody td {
  padding: 1rem !important;
  border: none !important;
  border-bottom: 1px solid var(--border-color) !important;
  color: var(--text-primary) !important;
  font-weight: 400 !important;
  transition: var(--transition) !important;
  position: relative !important;
}

#example tbody tr {
  transition: var(--transition) !important;
  animation: slideInFromLeft 0.5s ease-out both;
}

#example tbody tr:nth-child(1) { animation-delay: 0.1s; }
#example tbody tr:nth-child(2) { animation-delay: 0.15s; }
#example tbody tr:nth-child(3) { animation-delay: 0.2s; }
#example tbody tr:nth-child(4) { animation-delay: 0.25s; }
#example tbody tr:nth-child(5) { animation-delay: 0.3s; }

#example tbody tr:hover {
  background: var(--bg-hover) !important;
  transform: translateX(5px);
  box-shadow: inset 4px 0 0 var(--primary-color);
}

#example tbody tr:hover td {
  color: var(--text-primary) !important;
}

/* Paginación mejorada */
.dataTables_paginate {
  margin-top: 2rem;
}

.pagination {
  justify-content: center;
  gap: 0.25rem;
}

.page-item .page-link {
  background: var(--bg-card) !important;
  border: 2px solid var(--border-color) !important;
  color: var(--text-primary) !important;
  padding: 0.75rem 1rem !important;
  border-radius: var(--radius) !important;
  font-weight: 500 !important;
  transition: var(--transition) !important;
  margin: 0 2px !important;
}

.page-item .page-link:hover {
  background: var(--bg-hover) !important;
  border-color: var(--primary-color) !important;
  transform: translateY(-2px) !important;
  box-shadow: var(--shadow-sm) !important;
}

.page-item.active .page-link {
  background: var(--primary-color) !important;
  border-color: var(--primary-color) !important;
  color: white !important;
  transform: scale(1.1) !important;
  box-shadow: var(--shadow-md) !important;
}

/* Info de tabla */
.dataTables_info {
  color: var(--text-secondary) !important;
  font-weight: 500 !important;
  padding: 1rem 0 !important;
}

/* Estados de contacto activo */
.status-active {
  background: linear-gradient(135deg, var(--accent-emerald), #059669);
  color: white;
  padding: 0.375rem 0.75rem;
  border-radius: var(--radius);
  font-size: 0.8rem;
  font-weight: 600;
  text-align: center;
  display: inline-block;
  min-width: 60px;
  box-shadow: var(--shadow-sm);
  animation: scaleIn 0.5s ease-out;
}

.status-inactive {
  background: linear-gradient(135deg, var(--text-muted), #64748b);
  color: white;
  padding: 0.375rem 0.75rem;
  border-radius: var(--radius);
  font-size: 0.8rem;
  font-weight: 600;
  text-align: center;
  display: inline-block;
  min-width: 60px;
  box-shadow: var(--shadow-sm);
  animation: scaleIn 0.5s ease-out;
}

/* Loading overlay mejorado */
.table-loading {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(248, 250, 252, 0.9);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  backdrop-filter: blur(4px);
}

.table-loading .spinner-border {
  width: 3rem;
  height: 3rem;
  color: var(--primary-color);
}

.table-loading span {
  margin-top: 1rem;
  font-weight: 500;
  color: var(--text-secondary);
}

/* Responsive mejoras */
@media (max-width: 768px) {
  .clients-container {
    padding: 1rem;
  }
  
  .page-header {
    padding: 1.5rem;
    text-align: center;
  }
  
  .page-header h3 {
    font-size: 1.5rem;
  }
  
  .table-header {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
  }
  
  .dt-buttons {
    justify-content: center;
  }
  
  .dataTables_filter input {
    width: 100%;
  }
  
  .dataTables_length,
  .dataTables_filter {
    text-align: center;
  }
  
  #example tbody tr:hover {
    transform: none;
  }
}

/* Animaciones adicionales */
@keyframes shimmer {
  0% { background-position: -200% center; }
  100% { background-position: 200% center; }
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

/* Mejoras de accesibilidad */
@media (prefers-reduced-motion: reduce) {
  * {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}

/* Focus states mejorados */
.dt-button:focus,
.dataTables_length select:focus,
.dataTables_filter input:focus,
.page-link:focus {
  outline: 2px solid var(--primary-color) !important;
  outline-offset: 2px !important;
}
</style>

<div class="clients-container">
  <!-- Header de página -->
  <div class="page-header">
    <h3><i class="fas fa-users-cog" style="margin-right: 0.75rem; opacity: 0.9;"></i>Consultas de Clientes</h3>
    <div class="subtitle">Gestión completa de clientes y sus contactos</div>
  </div>

  <!-- Contenedor de tabla -->
  <div class="table-container">
    <div class="table-header">
      <h4><i class="fas fa-table" style="margin-right: 0.5rem; color: var(--primary-color);"></i>Registro de Clientes</h4>
      <div class="stats-badge">
        <i class="fas fa-database" style="margin-right: 0.5rem;"></i>
        <span id="total-records">Cargando...</span>
      </div>
    </div>
    
    <div class="table-responsive">
      <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
          <tr>
            <th><i class="fas fa-building" style="margin-right: 0.5rem;"></i>Cliente</th>
            <th><i class="fas fa-certificate" style="margin-right: 0.5rem;"></i>R. Social</th>
            <th><i class="fas fa-sitemap" style="margin-right: 0.5rem;"></i>Pertenece</th>
            <th><i class="fas fa-user" style="margin-right: 0.5rem;"></i>Nombre</th>
            <th><i class="fas fa-briefcase" style="margin-right: 0.5rem;"></i>Puesto</th>
            <th><i class="fas fa-envelope" style="margin-right: 0.5rem;"></i>Correo</th>
            <th><i class="fas fa-phone" style="margin-right: 0.5rem;"></i>Teléfono</th>
            <th><i class="fas fa-phone-office" style="margin-right: 0.5rem;"></i>Tel. Oficina</th>
            <th><i class="fas fa-toggle-on" style="margin-right: 0.5rem;"></i>Contacto Activo</th>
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
              <td><span style="background: var(--bg-hover); padding: 0.25rem 0.75rem; border-radius: var(--radius); font-size: 0.85rem; font-weight: 500;"><?php echo htmlspecialchars($perteneceSin_); ?></span></td>
              <td><?php echo htmlspecialchars($contacto->nombre); ?></td>
              <td><em><?php echo htmlspecialchars($contacto->puesto); ?></em></td>
              <td><a href="mailto:<?php echo htmlspecialchars($contacto->correo); ?>" style="color: var(--primary-color); text-decoration: none;"><?php echo htmlspecialchars($contacto->correo); ?></a></td>
              <td><a href="tel:<?php echo htmlspecialchars($contacto->telefono); ?>" style="color: var(--accent-teal); text-decoration: none;"><?php echo htmlspecialchars($contacto->telefono); ?></a></td>
              <td><a href="tel:<?php echo htmlspecialchars($contacto->tel_oficina); ?>" style="color: var(--accent-teal); text-decoration: none;"><?php echo htmlspecialchars($contacto->tel_oficina); ?></a></td>
              <td>
                <?php if ($contacto->activo == 1) { ?>
                  <span class="status-active"><i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Sí</span>
                <?php } else { ?>
                  <span class="status-inactive"><i class="fas fa-times-circle" style="margin-right: 0.25rem;"></i>No</span>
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
  // Actualizar contador de registros
  const totalRecords = <?php echo $totalRecords; ?>;
  $('#total-records').text(totalRecords + ' registros');
  
  // Configuración de DataTable
  var table = $('#example').DataTable({
    language: {
      "lengthMenu": "Mostrar _MENU_ registros por página",
      "zeroRecords": "No se encontraron resultados",
      "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
      "infoEmpty": "Mostrando 0 a 0 de 0 registros",
      "infoFiltered": "(filtrado de _MAX_ registros totales)",
      "sSearch": "Buscar:",
      "oPaginate": {
        "sFirst": "Primero",
        "sLast": "Último",
        "sNext": "Siguiente",
        "sPrevious": "Anterior"
      },
      "sProcessing": "Procesando...",
      "loadingRecords": "Cargando...",
      "emptyTable": "No hay datos disponibles"
    },
    responsive: true,
    dom: 'Bfrtilp',
    pageLength: 10,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
    buttons: [
      {
        extend: 'excelHtml5',
        text: '<i class="fas fa-file-excel"></i> Excel',
        titleAttr: 'Exportar a Excel',
        className: 'btn btn-success',
        title: 'Clientes y Contactos',
        filename: function() {
          var f = new Date();
          return "Clientes_y_Contactos_" + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear();
        },
        exportOptions: {
          columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
        }
      },
      {
        extend: 'pdfHtml5',
        text: '<i class="fas fa-file-pdf"></i> PDF',
        titleAttr: 'Exportar a PDF',
        className: 'btn btn-danger',
        title: 'Clientes y Contactos',
        filename: function() {
          var f = new Date();
          return "Clientes_y_Contactos_" + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear();
        },
        orientation: 'landscape',
        pageSize: 'A4',
        exportOptions: {
          columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
        }
      },
      {
        extend: 'print',
        text: '<i class="fas fa-print"></i> Imprimir',
        titleAttr: 'Imprimir tabla',
        className: 'btn btn-info',
        title: 'Clientes y Contactos'
      }
    ],
    initComplete: function(settings, json) {
      // Animación después de cargar
      $('.dataTables_wrapper').css('opacity', '0').animate({'opacity': 1}, 600);
      
      // Agregar iconos a los controles
      $('.dataTables_length label').prepend('<i class="fas fa-list-ol" style="margin-right: 0.5rem; color: var(--primary-color);"></i>');
      $('.dataTables_filter label').prepend('<i class="fas fa-search" style="margin-right: 0.5rem; color: var(--primary-color);"></i>');
      $('.dataTables_info').prepend('<i class="fas fa-info-circle" style="margin-right: 0.5rem; color: var(--accent-teal);"></i>');
      
      // Actualizar estadísticas en tiempo real
      this.api().on('search.dt', function() {
        var info = table.page.info();
        $('#total-records').text(info.recordsDisplay + ' de ' + info.recordsTotal + ' registros');
      });
    },
    drawCallback: function(settings) {
      // Reanimar filas después de filtrar/paginar
      $('#example tbody tr').each(function(index) {
        $(this).css({
          'opacity': '0',
          'transform': 'translateX(-20px)'
        }).delay(index * 50).animate({
          'opacity': 1
        }, 300).css('transform', 'translateX(0)');
      });
    }
  });
  
  // Efectos de hover mejorados para filas
  $('#example tbody').on('mouseenter', 'tr', function() {
    $(this).find('td').each(function(index) {
      $(this).css('transition-delay', (index * 0.02) + 's');
    });
  });
  
  // Tooltip para botones
  $('.dt-button').each(function() {
    $(this).attr('data-toggle', 'tooltip');
    $(this).attr('data-placement', 'top');
  });
  
  $('[data-toggle="tooltip"]').tooltip();
  
  // Mejorar el campo de búsqueda
  $('.dataTables_filter input').attr('placeholder', 'Buscar en todos los campos...');
  
  // Efectos adicionales
  $('.dt-button').hover(
    function() {
      $(this).find('i').css('transform', 'scale(1.2) rotate(5deg)');
    },
    function() {
      $(this).find('i').css('transform', 'scale(1) rotate(0deg)');
    }
  );
  
  // Animación para el header de estadísticas
  setInterval(function() {
    $('.stats-badge').css('animation', 'gentlePulse 1s ease-in-out');
    setTimeout(function() {
      $('.stats-badge').css('animation', 'gentlePulse 3s infinite');
    }, 1000);
  }, 10000);
  
  // Mostrar loading al procesar
  table.on('processing.dt', function(e, settings, processing) {
    if (processing) {
      $('.table-container').append('<div class="table-loading"><div class="spinner-border" role="status"></div><span>Procesando datos...</span></div>');
    } else {
      $('.table-loading').fadeOut(300, function() {
        $(this).remove();
      });
    }
  });
});

// Función global para mostrar notificaciones
window.showNotification = function(message, type = 'info') {
  const typeColors = {
    'info': 'var(--primary-color)',
    'success': 'var(--accent-emerald)',
    'warning': 'var(--accent-orange)',
    'error': 'var(--accent-red)'
  };
  
  const notification = $(`
    <div class="notification" style="
      position: fixed;
      top: 90px;
      right: 20px;
      background: var(--bg-card);
      color: var(--text-primary);
      padding: 1rem 1.5rem;
      border-radius: var(--radius);
      box-shadow: var(--shadow-xl);
      border-left: 4px solid ${typeColors[type] || typeColors.info};
      z-index: 9999;
      opacity: 0;
      transform: translateX(100%);
      transition: var(--transition);
      max-width: 300px;
    ">
      <i class="fas fa-info-circle" style="margin-right: 0.5rem; color: ${typeColors[type] || typeColors.info};"></i>
      ${message}
    </div>
  `);
  
  $('body').append(notification);
  
  setTimeout(() => {
    notification.css({
      opacity: 1,
      transform: 'translateX(0)'
    });
  }, 100);
  
  setTimeout(() => {
    notification.css({
      opacity: 0,
      transform: 'translateX(100%)'
    });
    setTimeout(() => notification.remove(), 300);
  }, 4000);
};

// Ejemplo de uso de notificaciones
$(document).ready(function() {
  setTimeout(() => {
    showNotification('Datos de clientes cargados correctamente', 'success');
  }, 1000);
});
</script>

</body>
</html>