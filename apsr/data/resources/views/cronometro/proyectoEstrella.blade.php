@include('includes.header')

<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

?>

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <center>
                <h3>Utilidad de proyectos</h3>
            </center>
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Proyecto</th>
                            <th>Ingreso</th>
                            <th>Costo</th>
                            <th>Utilidad</th>
                            <th>Avance</th>

                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $cont = 0;
                        $idProyecto = 0;

                        $utilidad = json_decode(file_get_contents($baseAPSRAPI . 'mostrarUtilidadProyectos'));

                        foreach ($utilidad as $key) {
                            # code...
                            $cont++;

                            $idProyecto = $key->id_proyecto;

                        ?>

                            <tr>


                                <td><?php echo ($cont) ?></td>
                                <td><?php echo ($key->nombre) ?></td>
                                <td><?php echo ($key->ingreso) ?></td>
                                <td><?php echo ($key->costo_total) ?></td>
                                <td><?php echo ($key->utilidad) ?></td>

                                <td><?php

                                    $contadorTarea = 0;
                                    $contadorTareaTerminadas = 0;
                                    $avance = 0;
                                    $procentaje = 0;
                                    $procentajeTruncar = 0;


                                    $avance = json_decode(file_get_contents($baseAPSRAPI . 'consultarAvanceProyecto/' . $idProyecto));


                                    foreach ($avance as $key) {


                                        $terminada = $key->id_estatusRevision;

                                        if ($terminada == 6) {
                                            $contadorTareaTerminadas++;
                                        }




                                        $contadorTarea++;
                                    }

                                    if ($contadorTarea != 0) {
                                        $avance = $contadorTareaTerminadas / $contadorTarea;

                                        $procentaje = $avance * 100;


                                        $procentajeTruncar = round($procentaje, 2, PHP_ROUND_HALF_DOWN);
                                    }




                                    ?>


                                    <div class="progress">

                                        <div class="progress-bar bg-info" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: {{$procentajeTruncar}}%"></div>

                                    </div>
                                    <div>
                                        <center>
                                            <p><?php echo ($procentajeTruncar . " %");  ?></p>
                                        </center>
                                    </div>


                                </td>

                            </tr>



                        <?php

                        }

                        ?>


                    </tbody>
                    <tfoot>

                    </tfoot>

                </table>
            </div>
        </div>
    </div>
</div>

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
                    title: 'Empleados y proyectos',
                    filename: "Empleados y proyectos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Proyecto Estrella',
                    filename: "Proyecto estrella " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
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
</script>


</body>