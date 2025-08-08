@include('includes.header')

<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 
?>

<div class="container">

    <div class="row">
        <div class="col-lg-12">
        <center><h3>Consultas de proyectos y detalles de tareas</h3></center>
            <div class="table-responsive">
                <table id="example" class="table table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>N. Proyecto</th>
                            <th>D. del proyecto</th>
                            <th>Tarea</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Empleado</th>
                            <th>Tiempo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $proyectos = json_decode(file_get_contents($baseAPSRAPI.'proyectos'));
                        foreach ($proyectos as $proyectos) {
                            $tareas = (json_decode(file_get_contents($baseAPSRAPI."consultarTarea/" . $proyectos->id_proyecto)));
                            foreach ($tareas as $tareas) { 
                                $detalles = json_decode(file_get_contents($baseAPSRAPI.'detalleTarea/'.$tareas->id_tarea));
                                foreach ($detalles as $detalles) { 
                                    $tiempo = $detalles->tiempo;
                                    $tiempoSin_=str_replace("-"," ",$tiempo);
                                    ?>

                                <tr>
                                    <td><?php echo ($proyectos->nombre); ?></td>
                                    <td><?php echo ($proyectos->descripcion); ?></td>
                                    <td><?php echo ($tareas->nombre); ?></td>
                                    <td><?php echo ($detalles->fecha_ini); ?></td>
                                    <td><?php echo ($detalles->fecha_fin); ?></td>
                                    <td><?php echo ($detalles->nombre); ?> <?php echo ($detalles->apellido); ?></td>
                                    <td><?php echo ($tiempoSin_); ?></td>
                                    <?php } ?>
                                </tr> 

                                <?php } ?>
                            <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Links para el uso de botones de datatable -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

<!--font awesome con CDN-->
<!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous"> -->



<style>
    /*para alinear los botones y cuadro de busqueda*/
    .btn-group,
    .btn-group-vertical {
        position: absolute !important;
    }
</style>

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
                    title: 'Proyectos y detalles',
                    filename: "Proyectos y detalles " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Proyectos y detalles',
                    filename: "Proyectos y detalles " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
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
</script>


</body>


</html>