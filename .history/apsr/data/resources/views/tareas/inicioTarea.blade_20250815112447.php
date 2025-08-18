@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');


$consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI . "consultarProyecto/" . $id_proyecto)));
$consultarTareas = (json_decode(file_get_contents($baseAPSRAPI . "consultarTarea/" . $id_proyecto)));

?>
@if(isset($mensaje))


<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>


@endif

<div class="container">
    <label>Proyecto:&nbsp;</label><label id="proyecto"><?php echo ($consultarProyecto[0]->nombre); ?></label><br>
    <label>Descripción: <?php echo ($consultarProyecto[0]->descripcion); ?></label><br>
    <a type="button" class="btn btn-outline-info" href="{{ route('tarea.agregar', $id_proyecto)}}" onclick="cargar();">+ </a>
    <label>
        <h4>&nbsp;&nbsp;Agregar nueva Tarea</h4>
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
                            <th>Proyecto</th>
                            <th>Empleado</th>
                            <th>Estatus</th>
                            <th>Estatus Revisión</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1;
                        foreach ($consultarTareas as $key) { ?>


                            <tr>
                                <td><?php echo ($contador); ?></td>
                                <td><?php echo ($key->nombre); ?></td>
                                <td><?php echo ($key->descripcion); ?></td>
                                <td><?php echo ($key->nombreProyecto); ?></td>
                                <td><?php echo ($key->nombreEmpleado); ?> <?php echo ($key->ap_paterno);
                                                                            if ($key->activo == 0) { ?>
                                        <br><label style="font-size: 10px; color: red;">Empleado Deshabilitado</label>
                                    <?php } ?></td>
                                <td><?php echo ($key->nombreEstatus); ?></td>
                                <td><?php echo ($key->estatusRevision); ?></td>

                                <td>


                                    <div class="buttonContainer">

                                        <center>


                                            <a title="Actualizar Tarea" type="button" href="{{ route('tarea.modificar',['id_tarea' => $key->id_tarea]) }}" onmouseover="bigImg(this)" onmouseout="normalImg(this)"><img src="{{asset('/images/icono_actualizar.png')}}" onclick="cargar();"></a>

                                        </center>

                                    </div>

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
                    title: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML,
                    filename: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML,
                    filename: 'Tareas del proyecto ' + document.getElementById("proyecto").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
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