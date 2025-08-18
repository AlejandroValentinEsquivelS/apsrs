@include('includes.header')

<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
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
                        <i class="fas fa-tasks" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h2 style="
                            color: var(--text-primary);
                            font-weight: 700;
                            margin: 0;
                            font-size: 1.8rem;
                            animation: slideInFromLeft 0.8s ease-out 0.4s both;
                        ">Consultas de proyectos y tareas</h2>
                        <p style="
                            color: var(--text-secondary);
                            margin: 0;
                            font-size: 1rem;
                            animation: slideInFromLeft 0.8s ease-out 0.5s both;
                        ">Reporte completo de proyectos, tareas y empleados asignados</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de proyectos y tareas -->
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
                                    ">N. Proyecto</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">D. del proyecto</th>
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
                                    ">Descripción</th>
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
                                    ">E. Revisión</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $proyectos = json_decode(file_get_contents($baseAPSRAPI . 'proyectos'));
                                $contador = 1;
                                foreach ($proyectos as $proyectos) {
                                    $tareas = (json_decode(file_get_contents($baseAPSRAPI . "consultarTarea/" . $proyectos->id_proyecto)));
                                ?>

                                    <?php
                                    foreach ($tareas as $tareas) { ?>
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
                                                font-weight: 700;
                                                color: var(--text-primary);
                                            "><?php echo ($proyectos->nombre); ?></td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                color: var(--text-secondary);
                                                font-style: italic;
                                            "><?php echo ($proyectos->descripcion); ?></td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                font-weight: 600;
                                                color: var(--text-primary);
                                            "><?php echo ($tareas->nombre); ?></td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                color: var(--text-secondary);
                                            "><?php echo ($tareas->descripcion); ?></td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                font-weight: 600;
                                                color: var(--text-primary);
                                            ">
                                                <div style="
                                                    display: flex;
                                                    align-items: center;
                                                    gap: 0.5rem;
                                                ">
                                                    <div style="
                                                        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
                                                        width: 32px;
                                                        height: 32px;
                                                        border-radius: 50%;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        flex-shrink: 0;
                                                    ">
                                                        <i class="fas fa-user" style="color: white; font-size: 0.75rem;"></i>
                                                    </div>
                                                    <span><?php echo ($tareas->nombreEmpleado); ?> <?php echo ($tareas->ap_paterno); ?> <?php echo ($tareas->ap_materno); ?></span>
                                                </div>
                                            </td>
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
                                                "><?php echo ($tareas->nombreEstatus); ?></span>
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
                                                "><?php echo ($tareas->estatusRevision); ?></span>
                                            </td>
                                        </tr>
                                    <?php $contador++; } ?>
                                <?php } ?>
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
                        title: 'Proyectos y tareas',
                        filename: "Proyectos y tareas " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6]
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        titleAttr: 'Exportar a PDF',
                        className: 'btn btn-danger btn-sm',
                        title: 'Proyectos y tareas',
                        filename: "Proyectos y tareas " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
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

        /* Estilos específicos para proyectos y tareas */
        .project-name {
            font-weight: 700;
            color: var(--text-primary);
        }

        .project-description {
            color: var(--text-secondary);
            font-style: italic;
        }

        .task-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        .task-description {
            color: var(--text-secondary);
        }

        .employee-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .employee-avatar {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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

        /* Mejoras específicas para la tabla de proyectos */
        .projects-table .table td:first-child {
            font-weight: 700 !important;
            color: var(--text-primary) !important;
        }

        .projects-table .table td:nth-child(2) {
            font-style: italic;
            color: var(--text-secondary) !important;
        }

        .projects-table .table td:nth-child(3) {
            font-weight: 600 !important;
            color: var(--text-primary) !important;
        }

        .projects-table .table td:nth-child(5) {
            font-weight: 600 !important;
        }

        /* Animaciones mejoradas para proyectos */
        @keyframes projectSlideIn {
            from {
                opacity: 0;
                transform: translateX(-20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        /* Mejoras de accesibilidad */
        .table th:focus,
        .table td:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: -2px;
        }

        /* Indicadores visuales mejorados */
        .status-indicator {
            position: relative;
        }

        .status-indicator::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--accent-emerald);
        }
    </style>

</body>

</html>