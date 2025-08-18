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
                background: linear-gradient(90deg, #10B981, #34D399, #6EE7B7);
            "></div>
            <div class="d-flex align-items-center justify-content-center">
                <div class="d-flex align-items-center">
                    <div style="
                        background: linear-gradient(135deg, #10B981, #34D399);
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
                        <i class="fas fa-chart-line" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h2 style="
                            color: var(--text-primary);
                            font-weight: 700;
                            margin: 0;
                            font-size: 1.8rem;
                            animation: slideInFromLeft 0.8s ease-out 0.4s both;
                        ">Utilidad de proyectos</h2>
                        <p style="
                            color: var(--text-secondary);
                            margin: 0;
                            font-size: 1rem;
                            animation: slideInFromLeft 0.8s ease-out 0.5s both;
                        ">Análisis financiero y seguimiento de rentabilidad por proyecto</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de utilidad de proyectos -->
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
                                    ">Proyecto</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Ingreso</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Costo</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Utilidad</th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 600;
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                    ">Avance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $cont = 0;
                                $idProyecto = 0;
                                $utilidad = json_decode(file_get_contents($baseAPSRAPI . 'mostrarUtilidadProyectos'));

                                foreach ($utilidad as $key) {
                                    $cont++;
                                    $idProyecto = $key->id_proyecto;
                                ?>
                                    <tr style="
                                        border-bottom: 1px solid var(--border-color);
                                        transition: var(--transition);
                                        animation: slideInFromLeft 0.5s ease-out both;
                                        animation-delay: <?php echo ($cont * 0.05); ?>s;
                                    " 
                                    onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(5px)';"
                                    onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            font-weight: 700;
                                            color: var(--text-primary);
                                        ">
                                            <div style="
                                                background: linear-gradient(135deg, #10B981, #34D399);
                                                width: 32px;
                                                height: 32px;
                                                border-radius: 50%;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                color: white;
                                                font-size: 0.875rem;
                                                font-weight: 600;
                                            "><?php echo ($cont) ?></div>
                                        </td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            font-weight: 700;
                                            color: var(--text-primary);
                                        "><?php echo ($key->nombre) ?></td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-primary);
                                            font-weight: 600;
                                        ">
                                            <span style="
                                                background: linear-gradient(135deg, #10B981, #34D399);
                                                color: white;
                                                padding: 0.375rem 0.75rem;
                                                border-radius: var(--radius);
                                                font-size: 0.875rem;
                                                font-weight: 500;
                                            ">$<?php echo number_format($key->ingreso, 2) ?></span>
                                        </td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-primary);
                                            font-weight: 600;
                                        ">
                                            <span style="
                                                background: linear-gradient(135deg, #EF4444, #F87171);
                                                color: white;
                                                padding: 0.375rem 0.75rem;
                                                border-radius: var(--radius);
                                                font-size: 0.875rem;
                                                font-weight: 500;
                                            ">$<?php echo number_format($key->costo_total, 2) ?></span>
                                        </td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-primary);
                                            font-weight: 600;
                                        ">
                                            <span style="
                                                background: linear-gradient(135deg, #3B82F6, #60A5FA);
                                                color: white;
                                                padding: 0.375rem 0.75rem;
                                                border-radius: var(--radius);
                                                font-size: 0.875rem;
                                                font-weight: 500;
                                            ">$<?php echo number_format($key->utilidad, 2) ?></span>
                                        </td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-secondary);
                                        ">
                                            <?php
                                            $contadorTarea = 0;
                                            $contadorTareaTerminadas = 0;
                                            $avance = 0;
                                            $procentaje = 0;
                                            $procentajeTruncar = 0;

                                            $avance = json_decode(file_get_contents($baseAPSRAPI . 'consultarAvanceProyecto/' . $idProyecto));

                                            foreach ($avance as $avanceItem) {
                                                $terminada = $avanceItem->id_estatusRevision;
                                                if ($terminada == 6) {
                                                    $contadorTareaTerminadas++;
                                                }
                                                $contadorTarea++;
                                            }

                                            if ($contadorTarea != 0) {
                                                $avanceCalculado = $contadorTareaTerminadas / $contadorTarea;
                                                $procentaje = $avanceCalculado * 100;
                                                $procentajeTruncar = round($procentaje, 2, PHP_ROUND_HALF_DOWN);
                                            }
                                            ?>
                                            
                                            <div style="
                                                background: var(--bg-hover);
                                                border-radius: var(--radius);
                                                padding: 0.5rem;
                                                margin-bottom: 0.5rem;
                                            ">
                                                <div style="
                                                    background: var(--bg-card);
                                                    border-radius: var(--radius);
                                                    height: 8px;
                                                    overflow: hidden;
                                                    position: relative;
                                                ">
                                                    <div style="
                                                        background: linear-gradient(90deg, #10B981, #34D399);
                                                        height: 100%;
                                                        width: <?php echo $procentajeTruncar; ?>%;
                                                        border-radius: var(--radius);
                                                        transition: width 0.8s ease-out;
                                                        animation: progressFill 1.5s ease-out <?php echo ($cont * 0.1); ?>s both;
                                                    "></div>
                                                </div>
                                                <div style="
                                                    text-align: center;
                                                    margin-top: 0.25rem;
                                                    font-weight: 600;
                                                    color: var(--text-primary);
                                                    font-size: 0.875rem;
                                                "><?php echo ($procentajeTruncar . "%"); ?></div>
                                            </div>
                                        </td>
                                    </tr>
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
                        title: 'Utilidad de proyectos',
                        filename: "Utilidad de proyectos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        titleAttr: 'Exportar a PDF',
                        className: 'btn btn-danger btn-sm',
                        title: 'Utilidad de proyectos',
                        filename: "Utilidad de proyectos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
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
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.02), rgba(52, 211, 153, 0.02));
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
            background: linear-gradient(90deg, #10B981, #34D399, #6EE7B7);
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

        @keyframes progressFill {
            from {
                width: 0%;
            }
            to {
                width: var(--final-width, 0%);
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

        /* Estilos específicos para utilidad de proyectos */
        .utility-number {
            background: linear-gradient(135deg, #10B981, #34D399);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .project-name {
            font-weight: 700;
            color: var(--text-primary);
        }

        .income-badge {
            background: linear-gradient(135deg, #10B981, #34D399);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .cost-badge {
            background: linear-gradient(135deg, #EF4444, #F87171);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .utility-badge {
            background: linear-gradient(135deg, #3B82F6, #60A5FA);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .progress-container {
            background: var(--bg-hover);
            border-radius: var(--radius);
            padding: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .progress-bar-custom {
            background: var(--bg-card);
            border-radius: var(--radius);
            height: 8px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            background: linear-gradient(90deg, #10B981, #34D399);
            height: 100%;
            border-radius: var(--radius);
            transition: width 0.8s ease-out;
        }

        .progress-text {
            text-align: center;
            margin-top: 0.25rem;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        /* Mejoras de accesibilidad */
        .table th:focus,
        .table td:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: -2px;
        }

        /* Indicadores visuales para montos */
        .amount-indicator {
            position: relative;
        }

        .amount-indicator.positive::before {
            content: '↗';
            color: #10B981;
            margin-right: 0.25rem;
        }

        .amount-indicator.negative::before {
            content: '↙';
            color: #EF4444;
            margin-right: 0.25rem;
        }

        /* Efectos de hover mejorados para badges */
        .income-badge:hover,
        .cost-badge:hover,
        .utility-badge:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }
    </style>

</body>

</html>