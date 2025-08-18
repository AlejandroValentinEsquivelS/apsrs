@include('includes.header')
<?php

$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
$mes = date("m");
$dia = date("d");
$año = date("Y");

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
            background: linear-gradient(90deg, var(--primary-color), var(--accent-teal));
        "></div>
        <div class="d-flex align-items-center justify-content-between">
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
                    <i class="fas fa-briefcase" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h2 style="
                        color: var(--text-primary);
                        font-weight: 700;
                        margin: 0;
                        font-size: 1.8rem;
                        animation: slideInFromLeft 0.8s ease-out 0.4s both;
                    ">Gestión de Clientes</h2>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0;
                        font-size: 1rem;
                        animation: slideInFromLeft 0.8s ease-out 0.5s both;
                    ">Administra y controla todos los clientes del sistema</p>
                </div>
            </div>
            <a type="button" 
               class="btn btn-primary btn-lg" 
               href="{{ route('cliente.agregar')}}" 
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
                Agregar Cliente
            </a>
        </div>
    </div>

    <!-- Tabla de clientes -->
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
                                ">Cliente</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Razón Social</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Pertenece a:</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">Acciones</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">Contactos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $clientes = json_decode(file_get_contents($baseAPSRAPI . 'clientes'));
                            $contador = 1;
                            foreach ($clientes as $key) { 
                                $pertenece = $key->pertenece;
                                $perteneceSin_ = str_replace("_", " ", $pertenece); 
                            ?>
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
                                "><?php echo ($key->razon_social); ?></td>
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
                                    "><?php echo ($perteneceSin_); ?></span>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <div class="buttonContainer">
                                        <?php if ($key->activo == 0) { ?>
                                            <button class="action-btn disabled" 
                                                    title="Cliente deshabilitado"
                                                    style="
                                                        background: var(--bg-hover);
                                                        border: 1px solid var(--border-color);
                                                        color: var(--text-muted);
                                                        padding: 0.5rem;
                                                        border-radius: var(--radius);
                                                        cursor: not-allowed;
                                                        opacity: 0.5;
                                                        transition: var(--transition);
                                                        width: 40px;
                                                        height: 40px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                    ">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        <?php } else { ?>
                                            <a href="{{ route('cliente.modificar',['id_cliente' => $key->id_cliente]) }}" 
                                               onclick="cargar();"
                                               class="action-btn"
                                               title="Actualizar cliente"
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
                                        <?php } ?>
                                    </div>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <a href="{{ route('contactos.inicio',['id_cliente' => $key->id_cliente]) }}" 
                                       onclick="cargar();"
                                       class="contact-btn"
                                       title="Ver contactos"
                                       style="
                                           background: var(--accent-teal);
                                           color: white;
                                           padding: 0.5rem 1rem;
                                           border-radius: var(--radius);
                                           text-decoration: none;
                                           font-weight: 500;
                                           font-size: 0.875rem;
                                           transition: var(--transition);
                                           display: inline-flex;
                                           align-items: center;
                                           gap: 0.375rem;
                                           box-shadow: var(--shadow-sm);
                                       "
                                       onmouseover="this.style.background='#0f766e'; this.style.transform='translateY(-1px)'; this.style.boxShadow='var(--shadow-md)';"
                                       onmouseout="this.style.background='var(--accent-teal)'; this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                                        <i class="fas fa-users"></i>
                                        Ver contactos
                                    </a>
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

<!-- Enlaces CSS actualizados -->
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
                    title: 'Clientes',
                    filename: "Clientes " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Clientes',
                    filename: "Clientes " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3]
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

    function cambioOpcion($id, $checked) {
        if ($checked) {
            Swal.fire({
                title: 'Confirmación',
                text: "¿Desea habilitar este cliente?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: 'var(--primary-color)',
                cancelButtonColor: 'var(--accent-red)',
                confirmButtonText: 'Sí, habilitar',
                cancelButtonText: 'Cancelar',
                background: 'var(--bg-card)',
                color: 'var(--text-primary)'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/habilitarCliente/id') }}".replace("id", $id);
                } else {
                    window.location.href = "/apsr/";
                }
            })
        } else {
            Swal.fire({
                title: 'Confirmación',
                text: "¿Desea deshabilitar este cliente?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: 'var(--accent-red)',
                cancelButtonColor: 'var(--text-muted)',
                confirmButtonText: 'Sí, deshabilitar',
                cancelButtonText: 'Cancelar',
                background: 'var(--bg-card)',
                color: 'var(--text-primary)'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/clientesEliminar/id') }}".replace("id", $id);
                } else {
                    window.location.href = "/apsr/";
                }
            })
        }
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
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.02), rgba(20, 184, 166, 0.02));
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
        background: linear-gradient(90deg, var(--primary-color), var(--accent-teal), var(--accent-emerald));
        background-size: 200% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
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
</style>

</body>
</html>