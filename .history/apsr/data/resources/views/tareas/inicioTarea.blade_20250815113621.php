@include('includes.header')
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
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center mb-3 mb-md-0">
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
                    <i class="fas fa-project-diagram" style="color: white; font-size: 1.5rem;"></i>
                </div>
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
                        margin: 0.25rem 0 0 0;
                        font-size: 1rem;
                        animation: slideInFromLeft 0.8s ease-out 0.5s both;
                    ">
                        <strong>Proyecto:</strong> <span id="proyecto"><?php echo ($consultarProyecto[0]->nombre); ?></span>
                    </p>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0.25rem 0 0 0;
                        font-size: 0.9rem;
                        animation: slideInFromLeft 0.8s ease-out 0.6s both;
                    ">
                        <strong>Descripción:</strong> <?php echo ($consultarProyecto[0]->descripcion); ?>
                    </p>
                </div>
            </div>
            <a type="button" 
               class="btn btn-primary btn-lg" 
               href="{{ route('tarea.agregar', $id_proyecto)}}" 
               onclick="cargar();"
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
        <div class="col-12">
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
                                ">#</th>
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
                                "><?php echo ($contador); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 500;
                                    color: var(--text-primary);
                                "><?php echo ($key->nombre); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                    max-width: 200px;
                                    word-wrap: break-word;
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
                                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                        <span style="
                                            font-weight: 500;
                                            color: var(--text-primary);
                                        "><?php echo ($key->nombreEmpleado); ?> <?php echo ($key->ap_paterno); ?></span>
                                        <?php if ($key->activo == 0) { ?>
                                            <span style="
                                                background: var(--accent-red);
                                                color: white;
                                                padding: 0.25rem 0.5rem;
                                                border-radius: var(--radius);
                                                font-size: 0.75rem;
                                                font-weight: 500;
                                                display: inline-block;
                                                width: fit-content;
                                            ">Empleado Deshabilitado</span>
                                        <?php } ?>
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
                                        background: #059669;
                                        color: white;
                                        padding: 0.375rem 0.75rem;
                                        border-radius: var(--radius);
                                        font-size: 0.875rem;
                                        font-weight: 600;
                                        box-shadow: 0 2px 4px rgba(5, 150, 105, 0.3);
                                    "><?php echo ($key->estatusRevision); ?></span>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <div class="buttonContainer">
                                        <a href="{{ route('tarea.modificar',['id_tarea' => $key->id_tarea]) }}" 
                                           onclick="cargar();"
                                           class="action-btn"
                                           title="Actualizar Tarea"
                                           onmouseover="bigImg(this)" 
                                           onmouseout="normalImg(this)"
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
                                               display: inline-flex;
                                               align-items: center;
                                               justify-content: center;
                                               box-shadow: var(--shadow-sm);
                                           ">
                                            <img src="{{asset('/images/icono_actualizar.png')}}" 
                                                 style="width: 24px; height: 24px; filter: brightness(0) invert(1);">
                                        </a>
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
                    title: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML,
                    filename: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML,
                    filename: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Imprimir',
                    titleAttr: 'Imprimir',
                    className: 'btn btn-info btn-sm'
                }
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
        x.style.transform = "scale(1.1)";
        x.style.background = "var(--primary-dark)";
        x.style.boxShadow = "var(--shadow-md)";
    }

    function normalImg(x) {
        x.style.transform = "scale(1)";
        x.style.background = "var(--primary-color)";
        x.style.boxShadow = "var(--shadow-sm)";
    }

    function cargar() {
        $('#content').html(`
            <div class="loading" style="
                color: var(--text-primary);
                background: var(--bg-card);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-height: 400px;
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
            ">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="sr-only">Cargando...</span>
                </div>
                <br/>
                <span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem;">Un momento, por favor...</span>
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

    /* Estilos para las acciones */
    .action-btn:hover {
        text-decoration: none !important;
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

        .page-header .d-flex.align-items-center.justify-content-between {
            align-items: stretch !important;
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

    /* Mejoras para las etiquetas de estado */
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 80px;
        text-align: center;
    }

    /* Mejoras visuales para la columna de empleado */
    .employee-column {
        min-width: 150px;
    }

    /* Mejoras para la columna de descripción */
    .description-column {
        max-width: 250px;
        word-break: break-word;
        line-height: 1.4;
    }

    /* Estilos para el icono de actualizar */
    .action-btn img {
        transition: var(--transition);
    }

    /* Mejoras para el header del proyecto */
    .project-info {
        flex-grow: 1;
    }

    .project-info p {
        opacity: 0.9;
        line-height: 1.5;
    }

    /* Mejoras para los botones de exportación */
    .dt-buttons {
        margin-bottom: 1rem;
    }

    .dt-buttons .btn {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    /* Estilos mejorados para las etiquetas */
    .status-tag {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius);
        font-size: 0.875rem;
        font-weight: 500;
        text-align: center;
        white-space: nowrap;
    }

    /* Colores específicos para diferentes tipos de estado */
    .status-proyecto { background: var(--accent-blue); color: white; }
    .status-empleado { background: var(--bg-hover); color: var(--text-primary); }
    .status-tarea { background: var(--accent-teal); color: white; }
    .status-revision { background: #059669; color: white; font-weight: 600; box-shadow: 0 2px 4px rgba(5, 150, 105, 0.3); }
    .status-disabled { background: var(--accent-red); color: white; }

    /* Mejoras para el contenedor del botón */
    .buttonContainer {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Efectos de hover mejorados */
    .action-btn:hover {
        transform: translateY(-1px) scale(1.05);
    }

    /* Mejoras tipográficas */
    .table th {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .table td {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        vertical-align: middle;
    }

    /* Mejoras para el estado de carga */
    .loading {
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* Gradiente sutil para el fondo */
    .container-fluid {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.01), rgba(147, 51, 234, 0.01));
        min-height: 100vh;
    }

    /* Mejoras para la accesibilidad */
    .action-btn:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Efectos de transición suaves */
    * {
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    /* Mejoras para el indicador de empleado deshabilitado */
    .employee-disabled-badge {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }

    /* Mejoras para la visualización en pantallas pequeñas */
    @media (max-width: 576px) {
        .page-header h2 {
            font-size: 1.5rem !important;
        }
        
        .page-header p {
            font-size: 0.875rem !important;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem !important;
            font-size: 0.9rem !important;
        }
        
        .table th, .table td {
            padding: 0.75rem 0.5rem !important;
            font-size: 0.825rem !important;
        }
    }

    /* Mejoras para el contraste en modo oscuro */
    @media (prefers-color-scheme: dark) {
        .table-card::before {
            background: linear-gradient(90deg, #3B82F6, #60A5FA, #93C5FD);
        }
        
        .page-header > div:first-child {
            background: linear-gradient(90deg, #2563EB, #3B82F6, #60A5FA);
        }
    }

    /* Efectos de focus mejorados */
    .btn:focus, .action-btn:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25) !important;
    }

    /* Mejoras para la legibilidad */
    .table td {
        line-height: 1.5;
    }

    /* Estilos para loading states */
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
    }

    /* Mejoras para las animaciones de entrada */
    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Estilos para tooltips mejorados */
    [title] {
        position: relative;
    }

    /* Mejoras para la selección de texto */
    ::selection {
        background-color: rgba(59, 130, 246, 0.2);
    }

    /* Estilos para estados hover en elementos interactivos */
    .table tbody tr:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: var(--radius);
    }

    /* Mejoras para la consistencia visual */
    .card, .table-card, .page-header {
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* Efectos de profundidad mejorados */
    .elevated {
        box-shadow: 
            0 1px 3px rgba(0, 0, 0, 0.12),
            0 1px 2px rgba(0, 0, 0, 0.24);
    }

    .elevated:hover {
        box-shadow: 
            0 14px 28px rgba(0, 0, 0, 0.25),
            0 10px 10px rgba(0, 0, 0, 0.22);
    }

    /* Mejoras para la navegación por teclado */
    .action-btn:focus-visible {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Optimizaciones de rendimiento */
    .table-responsive {
        will-change: scroll-position;
    }

    /* Mejoras para la experiencia de usuario */
    .btn, .action-btn {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }
</style>

</body>
</html>