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
    <strong>¡Bien hecho!</strong> {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: white !important; opacity: 0.8 !important;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
" style="animation: slideInFromBottom 0.6s ease-out;">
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
            background: linear-gradient(90deg, var(--primary-color), var(--accent-orange), var(--accent-emerald));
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
                    <i class="fas fa-project-diagram" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h2 style="
                        color: var(--text-primary);
                        font-weight: 700;
                        margin: 0;
                        font-size: 1.8rem;
                        animation: slideInFromLeft 0.8s ease-out 0.4s both;
                    ">Gestión de Proyectos</h2>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0;
                        font-size: 1rem;
                        animation: slideInFromLeft 0.8s ease-out 0.5s both;
                    ">Administra y controla todos los proyectos del sistema</p>
                </div>
            </div>
            <a type="button" 
               class="btn btn-primary btn-lg" 
               href="{{ route('proyecto.agregar')}}" 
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
                Agregar Proyecto
            </a>
        </div>
    </div>

    <!-- Tabla de proyectos -->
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
                                ">Progreso</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Periodicidad</th>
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
                                ">Estatus</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Activo</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Estado de Pago</th>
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
                                ">Tareas</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $proyectos = json_decode(file_get_contents($baseAPSRAPI . 'proyectos'));
                            $contador = 1;
                            foreach ($proyectos as $key) { 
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
                                    max-width: 200px;
                                    white-space: nowrap;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                " title="<?php echo ($key->descripcion); ?>"><?php echo ($key->descripcion); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--accent-emerald);
                                    font-weight: 600;
                                ">$<?php echo number_format($key->costo, 2); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--accent-blue);
                                    font-weight: 600;
                                ">$<?php echo number_format($key->utilidad, 2); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    min-width: 150px;
                                ">
                                    <div style="margin-bottom: 0.25rem; font-size: 0.875rem; font-weight: 500; color: var(--text-primary);">
                                        <?php echo ($key->progreso); ?>%
                                    </div>
                                    <div style="
                                        background: var(--bg-hover);
                                        height: 8px;
                                        border-radius: 4px;
                                        overflow: hidden;
                                        position: relative;
                                    ">
                                        <div style="
                                            background: linear-gradient(90deg, 
                                                <?php 
                                                if($key->progreso < 30) echo 'var(--accent-red), #f87171';
                                                elseif($key->progreso < 70) echo 'var(--accent-orange), #fb923c';
                                                else echo 'var(--accent-emerald), #34d399';
                                                ?>
                                            );
                                            height: 100%;
                                            width: <?php echo ($key->progreso); ?>%;
                                            border-radius: 4px;
                                            transition: width 0.3s ease;
                                        "></div>
                                    </div>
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
                                    "><?php echo ($key->periodicidad); ?></span>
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
                                    "><?php echo ($key->nombre_cliente); ?></span>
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
                                    "><?php echo ($key->nombre_estatus); ?></span>
                                </td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    text-align: center;
                                ">
                                    <?php if ($key->activo == 0) { ?>
                                        <span style="
                                            background: var(--accent-red);
                                            color: white;
                                            padding: 0.375rem 0.75rem;
                                            border-radius: var(--radius);
                                            font-size: 0.875rem;
                                            font-weight: 500;
                                        ">No</span>
                                    <?php } else { ?>
                                        <span style="
                                            background: var(--accent-emerald);
                                            color: white;
                                            padding: 0.375rem 0.75rem;
                                            border-radius: var(--radius);
                                            font-size: 0.875rem;
                                            font-weight: 500;
                                        ">Sí</span>
                                    <?php } ?>
                                </td>

                                <?php if ($key->activo == 0) { ?>
                                    <td colspan="2" style="
                                        padding: 1.25rem 1rem;
                                        text-align: center;
                                        color: var(--accent-red);
                                        font-weight: 500;
                                        font-style: italic;
                                        background: rgba(239, 68, 68, 0.1);
                                        border-radius: var(--radius);
                                    ">
                                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                                        El proyecto está deshabilitado
                                    </td>
                                <?php } else { ?>
                                    <td style="
                                        padding: 1.25rem 1rem;
                                        text-align: center;
                                    ">
                                        <?php 
                                        $estadoPago = strtolower($key->estadoPago);
                                        $colorPago = '';
                                        $iconoPago = '';
                                        
                                        if(strpos($estadoPago, 'pagado') !== false || strpos($estadoPago, 'completado') !== false) {
                                            $colorPago = 'var(--accent-emerald)';
                                            $iconoPago = 'fas fa-check-circle';
                                        } elseif(strpos($estadoPago, 'pendiente') !== false || strpos($estadoPago, 'proceso') !== false) {
                                            $colorPago = 'var(--accent-orange)';
                                            $iconoPago = 'fas fa-clock';
                                        } elseif(strpos($estadoPago, 'vencido') !== false || strpos($estadoPago, 'atrasado') !== false) {
                                            $colorPago = 'var(--accent-red)';
                                            $iconoPago = 'fas fa-exclamation-circle';
                                        } else {
                                            $colorPago = 'var(--accent-blue)';
                                            $iconoPago = 'fas fa-info-circle';
                                        }
                                        ?>
                                        <span style="
                                            background: <?php echo $colorPago; ?>;
                                            color: white;
                                            padding: 0.375rem 0.75rem;
                                            border-radius: var(--radius);
                                            font-size: 0.875rem;
                                            font-weight: 500;
                                            display: inline-flex;
                                            align-items: center;
                                            gap: 0.375rem;
                                        ">
                                            <i class="<?php echo $iconoPago; ?>"></i>
                                            <?php echo ($key->estadoPago); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 1.25rem 1rem; text-align: center;">
                                        <a href="{{ route('proyecto.modificar',['id_proyecto' => $key->id_proyecto]) }}" 
                                           onclick="cargar();"
                                           class="action-btn"
                                           title="Actualizar proyecto"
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
                                    </td>
                                    <?php
                                    $detalle = json_decode(file_get_contents($baseAPSRAPI . 'detalleProyecto/' . $key->id_proyecto));
                                    if (count((array)$detalle) != 0) { ?>
                                        <td style="padding: 1.25rem 1rem; text-align: center;">
                                            <a href="{{ route('tarea.inicio',['id_proyecto' => $key->id_proyecto]) }}" 
                                               onclick="cargar();"
                                               class="task-btn"
                                               title="Ver tareas"
                                               style="
                                                   background: var(--accent-orange);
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
                                               onmouseover="this.style.background='#ea580c'; this.style.transform='translateY(-1px)'; this.style.boxShadow='var(--shadow-md)';"
                                               onmouseout="this.style.background='var(--accent-orange)'; this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                                                <i class="fas fa-tasks"></i>
                                                Tareas
                                            </a>
                                        </td>
                                    <?php } else { ?>
                                        <td style="padding: 1.25rem 1rem; text-align: center;">
                                            <button class="task-btn disabled" 
                                                    title="Sin tareas disponibles"
                                                    style="
                                                        background: var(--bg-hover);
                                                        border: 1px solid var(--border-color);
                                                        color: var(--text-muted);
                                                        padding: 0.5rem 1rem;
                                                        border-radius: var(--radius);
                                                        cursor: not-allowed;
                                                        opacity: 0.5;
                                                        font-weight: 500;
                                                        font-size: 0.875rem;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        gap: 0.375rem;
                                                    ">
                                                <i class="fas fa-tasks"></i>
                                                Sin tareas
                                            </button>
                                        </td>
                                    <?php } ?>
                                <?php } ?>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <a href="{{ route('proyecto.detalle',['id_proyecto' => $key->id_proyecto]) }}" 
                                       onclick="cargar();"
                                       class="detail-btn"
                                       title="Ver detalles"
                                       style="
                                           background: var(--accent-purple);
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
                                       onmouseover="this.style.background='#7c3aed'; this.style.transform='translateY(-1px)'; this.style.boxShadow='var(--shadow-md)';"
                                       onmouseout="this.style.background='var(--accent-purple)'; this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                                        <i class="fas fa-eye"></i>
                                        Detalles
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
            "columnDefs": [{
                    "targets": [3],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [4],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [5],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [8],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [9],
                    "visible": false,
                    "searchable": false
                }
            ],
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
                    title: 'Proyectos',
                    filename: "Proyectos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 6, 7, 8, 9, 10]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    orientation: 'landscape',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Proyectos',
                    filename: "Proyectos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 6, 7, 8, 9, 10]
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
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.02), rgba(251, 146, 60, 0.02), rgba(52, 211, 153, 0.02));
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

    /* Estilos especiales para las barras de progreso */
    .progress-container {
        position: relative;
    }

    .progress-bar-animated {
        animation: progress-animation 2s ease-out;
    }

    @keyframes progress-animation {
        from { width: 0%; }
        to { width: var(--progress-width); }
    }

    /* Estilos para botones de acción específicos */
    .action-btn:hover,
    .task-btn:hover,
    .detail-btn:hover {
        text-decoration: none !important;
    }

    .task-btn.disabled {
        cursor: not-allowed !important;
        pointer-events: none;
    }

    /* Mejoras para el estado de los proyectos */
    .project-status {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius);
        font-size: 0.875rem;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Estilos para las celdas de moneda */
    .currency-cell {
        font-family: 'Monaco', 'Menlo', monospace;
        font-weight: 600;
        text-align: right;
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

        .table-responsive {
            font-size: 0.875rem;
        }

        /* Ocultar columnas menos importantes en móviles */
        .table th:nth-child(3),
        .table td:nth-child(3),
        .table th:nth-child(7),
        .table td:nth-child(7) {
            display: none !important;
        }
    }

    @media (max-width: 576px) {
        /* Ocultar más columnas en pantallas muy pequeñas */
        .table th:nth-child(4),
        .table td:nth-child(4),
        .table th:nth-child(5),
        .table td:nth-child(5),
        .table th:nth-child(10),
        .table td:nth-child(10) {
            display: none !important;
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

    /* Mejoras visuales para las descripciones truncadas */
    .description-cell {
        position: relative;
        cursor: help;
    }

    .description-cell:hover::after {
        content: attr(title);
        position: absolute;
        top: -2rem;
        left: 0;
        background: var(--bg-card);
        color: var(--text-primary);
        padding: 0.5rem;
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-md);
        z-index: 1000;
        white-space: normal;
        max-width: 300px;
        font-size: 0.875rem;
        word-wrap: break-word;
    }

    /* Animaciones hover para las filas de la tabla */
    #example tbody tr {
        cursor: pointer;
    }

    /* Estilos para los badges de estado */
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 60px;
        text-align: center;
        transition: var(--transition);
    }

    .status-badge:hover {
        transform: scale(1.05);
    }

    /* Mejoras para la barra de progreso */
    .progress-wrapper {
        background: var(--bg-hover);
        border-radius: 4px;
        overflow: hidden;
        position: relative;
        height: 8px;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background: linear-gradient(
            90deg,
            rgba(255,255,255,0) 0%,
            rgba(255,255,255,0.2) 50%,
            rgba(255,255,255,0) 100%
        );
        animation: progress-shine 2s infinite;
    }

    @keyframes progress-shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* Estilos para botones deshabilitados */
    .disabled-project-row {
        background: rgba(239, 68, 68, 0.05) !important;
        border-left: 4px solid var(--accent-red) !important;
    }

    /* Mejoras tipográficas */
    .table th {
        letter-spacing: 0.025em;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }

    .table td {
        vertical-align: middle !important;
    }

    /* Efectos de hover mejorados */
    .table tbody tr:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
        border-radius: var(--radius) !important;
        margin: 2px !important;
    }
</style>

</body>
</html>