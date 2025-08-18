@include('includes.header')

<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
$tareasEmpleado = $tareas;
$empleado = json_decode(file_get_contents($baseAPSRAPI . 'empleados'));
?>

<!DOCTYPE html>

<body>
    <div class="container-fluid" style="animation: slideInFromBottom 0.6s ease-out;">
        <!-- Header de la página -->
        <div class="page-header" style="
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            animation: slideInFromTop 0.8s ease-out;
            position: relative;
            overflow: hidden;
        ">
            <div style="
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
            "></div>
            <div class="d-flex align-items-center justify-content-center">
                <div class="d-flex align-items-center">
                    <div style="
                        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
                        width: 60px;
                        height: 60px;
                        border-radius: var(--radius-lg);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin-right: 1.5rem;
                        box-shadow: var(--shadow-md);
                        animation: scaleIn 1s ease-out 0.3s both;
                    ">
                        <i class="fas fa-user-tie" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h2 style="
                            color: var(--text-primary);
                            font-weight: 700;
                            margin: 0;
                            font-size: 1.8rem;
                            animation: slideInFromLeft 0.8s ease-out 0.4s both;
                        ">Consultas de tareas por empleado</h2>
                        <p style="
                            color: var(--text-secondary);
                            margin: 0;
                            font-size: 1rem;
                            animation: slideInFromLeft 0.8s ease-out 0.5s both;
                        ">Reporte completo de tareas asignadas</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de empleado y selector -->
        <div class="row mb-4">
            <!-- Empleado seleccionado -->
            <div class="col-md-8">
                <div class="employee-card" style="
                    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(147, 51, 234, 0.05));
                    border-radius: var(--radius-lg);
                    padding: 2rem;
                    box-shadow: var(--shadow-md);
                    border: 2px solid var(--border-color);
                    position: relative;
                    overflow: hidden;
                    animation: slideInFromBottom 0.8s ease-out 0.2s both;
                    min-height: 120px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                ">
                    <!-- Borde superior decorativo -->
                    <div style="
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        height: 4px;
                        background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA, #93C5FD);
                        background-size: 300% 100%;
                        animation: shimmer 3s infinite;
                    "></div>
                    
                    <!-- Icono decorativo -->
                    <div style="
                        position: absolute;
                        left: 2rem;
                        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
                        width: 50px;
                        height: 50px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        box-shadow: var(--shadow-md);
                    ">
                        <i class="fas fa-user-circle" style="color: white; font-size: 1.25rem;"></i>
                    </div>

                    <!-- Contenido del empleado -->
                    <div style="margin-left: 80px; text-align: left; width: 100%;">
                        <div style="
                            color: var(--text-secondary);
                            font-size: 0.875rem;
                            font-weight: 500;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                            margin-bottom: 0.5rem;
                        ">Empleado Seleccionado</div>
                        <?php
                        if ($id_empleado != 0) {
                            foreach ($empleado as $info) {
                                if ($id_empleado == $info->id_empleado) {
                        ?>
                                    <div id="nombreEmpleado" style="
                                        font-size: 1.5rem;
                                        font-weight: 700;
                                        color: var(--text-primary);
                                        margin: 0;
                                        line-height: 1.3;
                                        word-wrap: break-word;
                                        white-space: normal;
                                        overflow: visible;
                                        text-overflow: clip;
                                        background: linear-gradient(135deg, #1E3A8A, #3B82F6);
                                        background-clip: text;
                                        -webkit-background-clip: text;
                                        -webkit-text-fill-color: transparent;
                                    "><?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?></div>
                            <?php
                                }
                            }
                        } else { ?>
                            <div id="nombreEmpleado" style="
                                font-size: 1.25rem;
                                font-weight: 600;
                                color: var(--text-secondary);
                                margin: 0;
                                line-height: 1.3;
                                font-style: italic;
                            ">Selecciona un empleado para ver sus tareas</div>
                        <?php }
                        ?>
                        
                        <!-- Indicador de estado -->
                        <?php if ($id_empleado != 0) { ?>
                        <div style="
                            margin-top: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <div style="
                                width: 8px;
                                height: 8px;
                                background: #10B981;
                                border-radius: 50%;
                                animation: pulse 2s infinite;
                            "></div>
                            <span style="
                                color: var(--text-secondary);
                                font-size: 0.875rem;
                                font-weight: 500;
                            ">Activo</span>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            
            <!-- Selector de empleado -->
            <div class="col-md-4">
                <div style="
                    background: var(--bg-card);
                    border-radius: var(--radius-lg);
                    padding: 2rem;
                    box-shadow: var(--shadow-md);
                    border: 1px solid var(--border-color);
                    animation: slideInFromBottom 0.8s ease-out 0.3s both;
                    min-height: 120px;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                ">
                    <label for="comboEmpleado" style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin-bottom: 1rem;
                        display: flex;
                        align-items: center;
                        gap: 0.5rem;
                        font-size: 1rem;
                    ">
                        <i class="fas fa-users" style="color: var(--primary-color);"></i>
                        Seleccionar Empleado
                    </label>
                    <select id="comboEmpleado" class="form-control employee-select" onchange="cambioOpcion()">
                        <option value="0" selected>Selecciona un empleado</option>
                        <?php
                        foreach ($empleado as $combo) { 
                            $nombreCompleto = trim($combo->nombre . ' ' . $combo->ap_paterno . ' ' . $combo->ap_materno);
                            if($id_empleado == $combo->id_empleado){?>
                            <option value="<?php echo ($combo->id_empleado); ?>" selected title="<?php echo $nombreCompleto; ?>"><?php echo $nombreCompleto; ?></option>
                            <?php } else { ?>
                                <option value="<?php echo ($combo->id_empleado); ?>" title="<?php echo $nombreCompleto; ?>"><?php echo $nombreCompleto; ?></option>
                        
                        <?php }} ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabla de tareas -->
        <div class="row">
            <div class="col-12">
                <div class="table-card" style="
                    background: var(--bg-card);
                    border-radius: var(--radius-lg);
                    padding: 2rem;
                    box-shadow: var(--shadow-md);
                    border: 1px solid var(--border-color);
                    animation: slideInFromBottom 0.8s ease-out 0.4s both;
                ">
                    <div class="table-responsive">
                        <table id="example" class="table table-hover" style="
                            color: var(--text-primary);
                            background: transparent;
                            border-radius: var(--radius);
                            overflow: hidden;
                            width: 100%;
                        ">
                            <thead style="
                                background: var(--bg-hover);
                                border-bottom: 2px solid var(--border-color);
                            ">
                                <tr>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">#</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Proyecto</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Tarea</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Descripción de la tarea</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Estatus</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Estatus Revisión</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $contador = 1;
                                foreach ($tareasEmpleado as $key) { ?>
                                    <tr style="
                                        border-bottom: 1px solid var(--border-color);
                                        transition: var(--transition);
                                        animation: slideInFromLeft 0.5s ease-out both;
                                        animation-delay: <?php echo ($contador * 0.05); ?>s;
                                    " 
                                    onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(5px)';"
                                    onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            font-weight: 600;
                                            color: var(--text-primary);
                                        "><?php echo ($contador); ?></td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            font-weight: 600;
                                            color: var(--text-primary);
                                        "><?php echo ($key->proyecto); ?></td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            font-weight: 500;
                                            color: var(--text-primary);
                                        "><?php echo ($key->tareaNombre); ?></td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-secondary);
                                        "><?php echo ($key->descripcion); ?></td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-secondary);
                                        ">
                                            <span style="
                                                background: var(--accent-blue);
                                                color: white;
                                                padding: 0.375rem 0.75rem;
                                                border-radius: var(--radius);
                                                font-size: 0.875rem;
                                                font-weight: 500;
                                            "><?php echo ($key->estatus); ?></span>
                                        </td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-secondary);
                                        ">
                                            <span style="
                                                background: var(--bg-hover);
                                                padding: 0.375rem 0.75rem;
                                                border-radius: var(--radius);
                                                font-size: 0.875rem;
                                                font-weight: 500;
                                                color: var(--text-primary);
                                            "><?php echo ($key->estatusRevision); ?></span>
                                        </td>
                                    </tr>
                                <?php $contador ++;} ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enlaces CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

    <!-- Scripts -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

    <script type="text/javascript">
        var f = new Date();
        $(document).ready(function() {
            $('#example').DataTable({
                language: {
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                    "sSearch": "Buscar:",
                    "oPaginate": {
                        "sFirst": "Primero",
                        "sLast": "Último",
                        "sNext": ">",
                        "sPrevious": "<"
                    },
                    "sProcessing": "Procesando...",
                },
                responsive: true,
                dom: 'Bfrtilp',
                buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        titleAttr: 'Exportar a Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Tareas del empleado ' + document.getElementById("nombreEmpleado").innerHTML,
                        filename: "Tareas del empleado " + document.getElementById("nombreEmpleado").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        titleAttr: 'Exportar a PDF',
                        className: 'btn btn-danger btn-sm',
                        title: 'Tareas del empleado ' + document.getElementById("nombreEmpleado").innerHTML,
                        filename: "Tareas del empleado " + document.getElementById("nombreEmpleado").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    },
                    {
                        extend: 'print',
                        text: '<i class="fas fa-print"></i> Imprimir',
                        titleAttr: 'Imprimir',
                        className: 'btn btn-info btn-sm'
                    },
                ]
            });

            // Estilos para DataTables
            $('.dataTables_wrapper .dataTables_length select, .dataTables_wrapper .dataTables_filter input').css({
                'background': 'var(--bg-card)',
                'border': '1px solid var(--border-color)',
                'color': 'var(--text-primary)',
                'border-radius': 'var(--radius)',
                'padding': '0.375rem 0.75rem'
            });

            $('.dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate').css({
                'color': 'var(--text-primary)'
            });

            // Estilos para botones de paginación
            $('.page-link').css({
                'background': 'var(--bg-card)',
                'border-color': 'var(--border-color)',
                'color': 'var(--text-primary)'
            });

            // Animación de entrada para las filas
            $('#example tbody tr').each(function(index) {
                $(this).css({
                    'opacity': '0',
                    'transform': 'translateY(20px)'
                }).delay(index * 50).animate({
                    'opacity': 1
                }, 300, function() {
                    $(this).css('transform', 'translateY(0)');
                });
            });
        });

        function cambioOpcion() {
            var id_empleado = document.getElementById("comboEmpleado").value;
            var baseAPSR = "<?php echo $baseAPSR; ?>";
            cargar();
            window.location.replace(baseAPSR + "reporteEmpleados/" + id_empleado);
        }

        function cargar() {
        $('#content').html(`
          <div class="loading" style="text-align:center; padding: 2rem;">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Cargando...</span>
            </div>
            <br/>
            <span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem; display: block;">Un momento, por favor...</span>
          </div>
        `);
      }
    </script>

    <style>
        /* Estilos adicionales para mejorar la integración */
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.02), rgba(147, 51, 234, 0.02));
            pointer-events: none;
        }

        .table-card {
            position: relative;
            overflow: hidden;
        }

        .table-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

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

        @keyframes slideInFromLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInFromRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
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

        /* Mejoras para botones de DataTable */
        .dt-buttons .btn {
            margin-right: 0.5rem !important;
            margin-bottom: 0.5rem !important;
            border-radius: var(--radius) !important;
            font-weight: 500 !important;
            transition: var(--transition) !important;
        }

        .dt-buttons .btn:hover {
            transform: translateY(-1px) !important;
            box-shadow: var(--shadow-md) !important;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem !important;
            }
            
            .page-header .d-flex {
                flex-direction: column !important;
                gap: 1rem;
            }
            
            .table-card {
                padding: 1rem !important;
            }
        }

        /* Scrollbar personalizado para la tabla */
        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: var(--bg-hover);
            border-radius: var(--radius);
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: var(--border-light);
            border-radius: var(--radius);
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* Animaciones hover para las filas de la tabla */
        #example tbody tr {
            cursor: pointer;
        }

        /* Mejoras visuales para la tabla */
        .table th {
            background: var(--bg-hover) !important;
            border-bottom: 2px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            font-weight: 600 !important;
        }

        .table td {
            border-bottom: 1px solid var(--border-color) !important;
            vertical-align: middle !important;
        }

        /* Estilos específicos para el selector de empleado */
        .employee-select {
            background: var(--bg-card) !important;
            border: 2px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            border-radius: var(--radius) !important;
            padding: 0.875rem 1rem !important;
            font-size: 1rem !important;
            font-weight: 500 !important;
            transition: var(--transition) !important;
            width: 100% !important;
            cursor: pointer !important;
            line-height: 1.5 !important;
            height: auto !important;
            min-height: 48px !important;
        }

        .employee-select:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
            outline: none !important;
        }

        .employee-select:hover {
            border-color: var(--primary-light) !important;
            transform: translateY(-1px);
        }

        /* Estilos para las opciones del select */
        .employee-select option {
            background: var(--bg-card) !important;
            color: var(--text-primary) !important;
            padding: 8px 12px !important;
            line-height: 1.5 !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            overflow: visible !important;
            text-overflow: clip !important;
            height: auto !important;
            min-height: 40px !important;
        }

        /* Forzar que el dropdown tenga altura automática */
        .employee-select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=utf-8,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.25em 1.25em;
            padding-right: 2.5rem !important;
        }

        /* Estilos específicos para navegadores webkit */
        @-webkit-keyframes webkit-select-fix {
            from { height: auto; }
            to { height: auto; }
        }

        .employee-select::-webkit-scrollbar {
            width: 8px;
        }

        .employee-select::-webkit-scrollbar-track {
            background: var(--bg-hover);
            border-radius: var(--radius);
        }

        .employee-select::-webkit-scrollbar-thumb {
            background: var(--border-light);
            border-radius: var(--radius);
        }

        /* Forzar altura en el dropdown */
        select.employee-select {
            max-height: none !important;
            overflow-y: auto !important;
        }

        select.employee-select option {
            display: block !important;
            height: auto !important;
            overflow: visible !important;
            white-space: pre-wrap !important;
            word-break: break-word !important;
        }

        /* Estilos para la card del empleado */
        .employee-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02));
            pointer-events: none;
            border-radius: var(--radius-lg);
        }

        /* Animación de pulso para el indicador */
        @keyframes pulse {
            0% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.7;
                transform: scale(1.1);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Responsivo para la sección de empleado */
        @media (max-width: 768px) {
            .employee-card {
                padding: 1.5rem !important;
                min-height: auto !important;
                flex-direction: column !important;
                text-align: center !important;
            }
            
            .employee-card div[style*="margin-left: 80px"] {
                margin-left: 0 !important;
                margin-top: 1rem;
            }
            
            .employee-card div[style*="position: absolute; left: 2rem;"] {
                position: relative !important;
                left: auto !important;
                margin-bottom: 1rem;
            }
            
            .employee-card #nombreEmpleado {
                font-size: 1.25rem !important;
                text-align: center;
            }
        }

        /* Estilos para las etiquetas de estado */
        .status-tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 80px;
            text-align: center;
        }

        /* Mejoras específicas para empleados */
        .employee-name {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .task-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        .project-name {
            font-weight: 700;
            color: var(--text-primary);
        }

        .task-description {
            color: var(--text-secondary);
            font-style: italic;
        }

        .status-badge {
            background: var(--accent-blue);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .review-status-badge {
            background: var(--bg-hover);
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-primary);
        }
    </style>

</body>

</html>