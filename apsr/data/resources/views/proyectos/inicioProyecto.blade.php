@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

?>
@if(isset($mensaje))




<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Bien hecho!</strong> {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>


@endif





<div class="container">
    <a type="button" class="btn btn-outline-info" href="{{ route('proyecto.agregar')}}" onclick="cargar();">+ </a>
    <label>
        <h4>&nbsp;&nbsp;Agregar Proyecto</h4>
    </label><br><br>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Costo</th>
                            <th>Utilidad</th>
                            <th>Progreso</th>
                            <th>Periodicidad</th>
                            <th>Nombre del cliente</th>
                            <th>Estatus</th>
                            <th>Activo</th>
                            <th>Estado de pago</th>
                            <th>Acciones</th>
                            <th>Tareas</th>
                            <th>Detalles</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $proyectos = json_decode(file_get_contents($baseAPSRAPI . 'proyectos'));

                        $contador = 1;
                        foreach ($proyectos as $key) { ?>


                            <tr>
                                <td><?php echo ($contador); ?></td>
                                <td><?php echo ($key->nombre); ?></td>
                                <td><?php echo ($key->descripcion); ?></td>
                                <td><?php echo ($key->costo); ?></td>
                                <td><?php echo ($key->utilidad); ?></td>
                                <td><?php echo ($key->progreso); ?>%</td>
                                <td><?php echo ($key->periodicidad); ?></td>
                                <td><?php echo ($key->nombre_cliente); ?></td>
                                <td><?php echo ($key->nombre_estatus); ?></td>
                                <td><?php
                                    if ($key->activo == 0) { ?>
                                        No
                                    <?php } else { ?>
                                        Si
                                    <?php }
                                    ?></td>

                                <?php
                                if ($key->activo == 0) { ?>
                                    <td colspan="2" style="color: red;">El cliente esta deshabilitado</td>

                                <?php } else { ?>
                                    <td><?php echo ($key->estadoPago); ?></td>
                                    <td>
                                        <div class="buttonContainer">
                                            <center>
                                                <a title="Actualizar proyecto" type="button" href="{{ route('proyecto.modificar',['id_proyecto' => $key->id_proyecto]) }}" onmouseover="bigImg(this)" onmouseout="normalImg(this)"><img src="{{asset('/images/icono_actualizar.png')}}" onclick="cargar();"></a>
                                            </center>
                                        </div>
                                    </td>
                                    <?php
                                    $detalle = json_decode(file_get_contents($baseAPSRAPI . 'detalleProyecto/' . $key->id_proyecto));
                                    if (count((array)$detalle) != 0) { ?>
                                        <td style="text-align: center;">
                                            <a title="Ver tareas" href="{{ route('tarea.inicio',['id_proyecto' => $key->id_proyecto]) }}"><img src="{{asset('/images/tarea.png')}}" onclick="cargar();"></a>
                                        </td>
                                    <?php } else { ?>
                                        <td style="text-align: center;">
                                            <a title="Ver tareas"><img src="{{asset('/images/tarea.png')}}" style="opacity: 0.2;" onclick="cargar();"></a>
                                        </td>
                                    <?php } ?>

                                <?php } ?>
                                <td style="text-align: center;">
                                    <a title="Ver detalles" href="{{ route('proyecto.detalle',['id_proyecto' => $key->id_proyecto]) }}"><img src="{{asset('/images/ver-detalles.png')}}" onclick="cargar();"></a>
                                </td>
                            <?php $contador++; } ?>

                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




</div>
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

<!-- Links para el estilo de las datatables -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">

<!-- Links para el uso de botones de datatable -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

<!--font awesome con CDN-->
<!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous"> -->

<script type="text/javascript">
    var f = new Date();
    $(document).ready(function() {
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
            //para usar los botones   
            responsive: "true",
            dom: 'Bfrtilp',
            buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i> ',
                    titleAttr: 'Exportar a Excel',
                    className: 'btn btn-success',
                    title: 'Proyectos',
                    filename: "Proyectos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 6, 7, 8, 9, 10]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    orientation: 'landscape',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Proyectos',
                    filename: "Proyectos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 6, 7, 8, 9, 10]
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> ',
                    titleAttr: 'Imprimir',
                    className: 'btn btn-info'
                },
            ]
        });
    });

    function bigImg(x) {
        x.style.height = "54px";
        x.style.width = "54px";
    }

    function normalImg(x) {
        x.style.height = "32px";
        x.style.width = "32px";
    }
</script>


</body>


</html>