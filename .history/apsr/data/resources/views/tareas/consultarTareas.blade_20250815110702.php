@include('includes.headerEmpleado')
<?php

$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');


$consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI . "consultarProyecto/" . $id_proyecto)));
$consultarTareas = (json_decode(file_get_contents($baseAPSRAPI . "consultarTarea/" . $id_proyecto)));

?>
@if(isset($mensaje))
<div class="alert alert-success alert-dismissible fade show" role="alert" style="
    background: linear-gradient(135deg, var(--accent-emerald), #059669) !important;
    color: white !important;
    border: none !important;
    border-radius: var(--radius-lg) !important;
    box-shadow: var(--shadow-md) !important;
    animation: slideInFromTop 0.5s ease-out;
">
    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
    {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: white !important; opacity: 0.8 !important;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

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
        <div class="project-info" style="
            background: var(--bg-hover);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            margin-bottom: 1.5rem;
            border: 1px solid var(--border-color);
            animation: slideInFromLeft 0.8s ease-out 0.2s both;
        ">
            <div class="d-flex align-items-center">
                <div style="
                    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
                    width: 50px;
                    height: 50px;
                    border-radius: var(--radius-lg);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 1rem;
                    box-shadow: var(--shadow-md);
                ">
                    <i class="fas fa-project-diagram" style="color: white; font-size: 1.25rem;"></i>
                </div>
                <div>
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 700;
                        margin: 0;
                        font-size: 1.5rem;
                    ">
                        <i class="fas fa-folder-open" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
                        <?php echo ($consultarProyecto[0]->nombre); ?>
                    </h3>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0.25rem 0 0 0;
                        font-size: 1rem;
                    ">
                        <i class="fas fa-align-left" style="margin-right: 0.5rem;"></i>
                        <?php echo ($consultarProyecto[0]->descripcion); ?>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 style="
                    color: var(--text-primary);
                    font-weight: 700;
                    margin: 0;
                    font-size: 1.8rem;
                    animation: slideInFromLeft 0.8s ease-out 0.4s both;
                ">Gestión de Tareas</h2>
                <p style="
                    color: var(--text-secondary);
                    margin: 0;
                    font-size: 1rem;
                    animation: slideInFromLeft 0.8s ease-out 0.5s both;
                ">Administra y controla todas las tareas del proyecto</p>
            </div>
            <a type="button" 
               class="btn btn-primary btn-lg" 
               href="{{ route('tarea.agregar.lider', $id_proyecto)}}"
               style="
                   background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                   border: none !important;
                   padding: 0.875rem 2rem !important;
                   font-weight: 600 !important;
                   border-radius: var(--radius) !important;
                   box-shadow: var(--shadow-md) !important;
                   transition: var(--transition) !important;
                   animation: slideInFromRight 0.8s ease-out 0.6s both;
                   display: flex;
                   align-items: center;
                   gap: 0.5rem;
               "
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                <i class="fas fa-plus"></i>
                Agregar Tarea
            </a>
        </div>
    </div>

    <!-- Tabla de tareas -->
    <div class="row">
        <div class="col-lg-12">
            <div class="table-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.3s both;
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
                                ">Id</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Nombre</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Descripción</th>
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
                                ">Empleado</th>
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
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $contador = 1;
                            foreach ($consultarTareas as $key) { ?>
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
                                    color: var(--text-secondary);
                                "><?php echo ($key->id_tarea); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 500;
                                    color: var(--text-primary);
                                "><?php echo ($key->nombre); ?></td>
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
                                    "><?php echo ($key->nombreProyecto); ?></span>
                                </td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="fas fa-user" style="color: var(--primary-color);"></i>
                                        <div>
                                            <div style="font-weight: 500; color: var(--text-primary);">
                                                <?php echo ($key->nombreEmpleado); ?> <?php echo ($key->ap_paterno); ?>
                                            </div>
                                            <?php if ($key->activo == 0) { ?>
                                                <div style="
                                                    font-size: 0.75rem; 
                                                    color: var(--accent-red);
                                                    font-weight: 500;
                                                    margin-top: 0.125rem;
                                                ">
                                                    <i class="fas fa-exclamation-triangle" style="margin-right: 0.25rem;"></i>
                                                    Empleado Deshabilitado
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <span style="
                                        background: var(--accent-teal);
                                        color: white;
                                        padding: 0.375rem 0.75rem;
                                        border-radius: var(--radius);
                                        font-size: 0.875rem;
                                        font-weight: 500;
                                    "><?php echo ($key->nombreEstatus); ?></span>
                                </td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <span style="
                                        background: var(--accent-purple);
                                        color: white;
                                        padding: 0.375rem 0.75rem;
                                        border-radius: var(--radius);
                                        font-size: 0.875rem;
                                        font-weight: 500;
                                    "><?php echo ($key->estatusRevision); ?></span>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <div class="buttonContainer">
                                        <center>
                                            <a title="Actualizar Tarea" 
                                               type="button" 
                                               href="{{ route('tarea.modificar.lider',['id_tarea' => $key->id_tarea]) }}" 
                                               class="action-btn"
                                               style="
                                                   background: var(--primary-color);
                                                   border: none;
                                                   color: white;
                                                   padding: 0.5rem;
                                                   border-radius: var(--radius);
                                                   cursor: pointer;
                                                   transition: var(--transition);
                                                   text-decoration: none;
                                                   width: 40px;
                                                   height: 40px;
                                                   display: flex;
                                                   align-items: center;
                                                   justify-content: center;
                                                   box-shadow: var(--shadow-sm);
                                               "
                                               onmouseover="this.style.background='var(--primary-dark)'; this.style.transform='scale(1.1)'; this.style.boxShadow='var(--shadow-md)';"
                                               onmouseout="this.style.background='var(--primary-color)'; this.style.transform='scale(1)'; this.style.boxShadow='var(--shadow-sm)';">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </center>
                                    </div>
                                </td>
                            </tr>
                            <?php $contador++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enlaces CSS -->
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

<script type="text/javascript">
    var f = new Date();
    $(document).ready(function() {
        // Configuración de DataTable con estilos actualizados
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
                    title: 'Tareas',
                    filename: "Tareas " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Tareas',
                    filename: "Tareas " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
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

    function bigImg(x) {
        x.style.height = "54px";
        x.style.width = "54px";
        x.style.transform = "scale(1.2)";
        x.style.transition = "all 0.3s ease";
    }

    function normalImg(x) {
        x.style.height = "32px";
        x.style.width = "32px";
        x.style.transform = "scale(1)";
        x.style.transition = "all 0.3s ease";
    }
</script>

<style>
    /* Variables CSS para consistencia de diseño */
    :root {
        --primary-color: #3b82f6;
        --primary-light: #60a5fa;
        --primary-dark: #1e40af;
        --accent-emerald: #10b981;
        --accent-blue: #3b82f6;
        --accent-teal: #14b8a6;
        --accent-purple: #8b5cf6;
        --accent-orange: #f59e0b;
        --accent-red: #ef4444;
        --bg-card: #ffffff;
        --bg-hover: #f8fafc;
        --border-color: #e2e8f0;
        --border-light: #cbd5e1;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --text-muted: #94a3b8;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --radius: 0.5rem;
        --radius-lg: 0.75rem;
        --transition: all 0.3s ease;
    }

    /* Dark mode variables (si es necesario) */
    @media (prefers-color-scheme: dark) {
        :root {
            --bg-card: #1e293b;
            --bg-hover: #334155;
            --border-color: #475569;
            --border-light: #64748b;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
        }
    }

    /* Estilos principales */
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

    /* Estilos para las acciones */
    .action-btn:hover {
        text-decoration: none !important;
    }

    /* Animaciones hover para las filas de la tabla */
    #example tbody tr {
        cursor: pointer;
    }

    /* Mejoras visuales para la información del proyecto */
    .project-info {
        position: relative;
        overflow: hidden;
    }

    .project-info::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--accent-blue), var(--accent-purple));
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

        .project-info .d-flex {
            flex-direction: column !important;
            gap: 1rem;
            text-align: center;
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

    /* Estilos adicionales para mejorar la visualización */
    .container-fluid {
        min-height: 100vh;
        background: var(--bg-body, #f8fafc);
    }

    /* Mejoras para las etiquetas de estado */
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 80px;
        text-align: center;
        white-space: nowrap;
    }

    /* Estilos específicos para la información del empleado */
    .employee-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    /* Mejoras adicionales para la tabla */
    #example thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: var(--bg-hover) !important;
    }

    /* Hover effects para botones */
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    /* Estilos para iconos */
    .fas, .far {
        transition: var(--transition);
    }

    /* Mejoras para el contenedor de botones */
    .buttonContainer {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Animaciones adicionales */
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Aplicar animación a elementos específicos */
    .table-card {
        animation: fadeInScale 0.6s ease-out;
    }

    /* Mejoras para alertas */
    .alert {
        border-left: 4px solid var(--accent-emerald);
        backdrop-filter: blur(10px);
    }

    /* Estilos para texto truncado si es necesario */
    .text-truncate-custom {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>

</body>

</html>