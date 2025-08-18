@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

//Cambios en grafica 2
$CTotal = 0;
$UFinal = 0;
?>

<?php
// Grafica uno, detalle de utilidad
$grafica_uno = json_decode(file_get_contents($baseAPSRAPI . 'grafica/detalle/utilidad/' . $idProyecto));

?>

<div class="container">
    <center>
        <h3>Tiempo total por empleado</h3>
    </center>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Empleado</th>
                            <th>Tiempo</th>





                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $utilidad = json_decode(file_get_contents($baseAPSRAPI . 'detalleUtilidad/' . $idProyecto));

                        $ingresoProyecto = 0;
                        $sumah = 0;
                        $sumam = 0;
                        $sumas = 0;



                        $id[] = "";
                        $idpuente = 0;

                        $cont = 1;
                        foreach ($utilidad as $key) {

                            $tiempo = $key->tiempo;
                            $tiempoSin_ = str_replace("-", " ", $tiempo);

                            $cadena = explode("-", $tiempo);
                            if (isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])) {
                                $horas = $cadena[0];
                                $min = $cadena[2];
                                $seg = $cadena[4];

                                $sumah = $sumah + $horas;
                                $sumam = $sumam + $min;
                                $sumas = $sumas + $seg;


                                //$sumah = 100;
                                //$sumam = 210;   
                                //$sumas = 20;
                                $nombre = $key->empleado;
                                $apellido = $key->apellido;
                                $nombreCompleto = $nombre . " " . $apellido;
                                $ingresoProyecto = $key->costo;


                                $id[] = $key->id_empleado;
                            } else {
                                continue;
                            }
                        ?>



                            <tr>
                                <td><?php echo ($cont); ?></td>
                                <td><?php echo ($key->nombre); ?></td>
                                <td><?php echo ($key->descripcion); ?></td>
                                <td><?php echo ($nombreCompleto); ?></td>
                                <td><?php echo ($tiempoSin_); ?></td>





                            <?php
                            $cont++;
                        } ?>



                            </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>
                                <?php
                                if ($sumas >= 60) {
                                    $division = $sumas / 60;
                                    $divEntera = floor($division);
                                    $residuo = $sumas % 60;

                                    $sumas = $residuo;
                                    $sumam = $sumam + $divEntera;
                                }
                                if ($sumam >= 60) {
                                    $divisionm = $sumam / 60;
                                    $divEnteram = floor($divisionm);
                                    $residuom = $sumam % 60;

                                    $sumam = $residuom;
                                    $sumah = $sumah + $divEnteram;
                                }

                                ?>
                                <p style="color: green"><?php echo ($sumah . " horas, ");
                                                        echo ($sumam . " minutos, ");
                                                        echo ($sumas . " segundos. "); ?> </p>


                            </th>


                        </tr>
                    </tfoot>

                </table>
                <br>

                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#graficaDetalleUtilidad">
                    <i class="fa fa-bar-chart" aria-hidden="true"></i>
                </button>

                <center>
                    <h3>Costo Total</h3>
                </center>
                <table id="exampleDos" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Empleado</th>
                            <th>Total Tiempo</th>
                            <th>Horas</th>
                            <th>Costo por Hora</th>
                            <th>Costo total</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php

                        $contador = 1;
                        $unico = array_unique($id);

                        $longitud = count($unico);
                        $costoTotalAcumulado = 0;
                        foreach ($unico as $key) {



                            $sumahe = 0;
                            $sumame = 0;
                            $sumase = 0;
                            $horastotales = 0;
                            $horastotalesm = 0;
                            $horastotales = 0;
                            $costoTotal = 0;
                            $utilidadPerdida = 0;
                            $horastotalestruncar = 0;
                            $costoPorhora = 0;


                            $idUnico = (int) $key;

                            if ($idUnico != 0) {
                                $utilidadEmpleado = json_decode(file_get_contents($baseAPSRAPI . 'detalleUtilidadEmpleado/' . $idProyecto . '/' . $idUnico));

                                foreach ($utilidadEmpleado as $key) {
                                    $tiempo = $key->tiempo;
                                    $tiempoSin_ = str_replace("-", " ", $tiempo);

                                    $cadena = explode("-", $tiempo);
                                    if (isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])) {
                                        $horas = $cadena[0];
                                        $min = $cadena[2];
                                        $seg = $cadena[4];

                                        $sumahe = $sumahe + $horas;
                                        $sumame = $sumame + $min;
                                        $sumase = $sumase + $seg;

                                        //$sumahe = 100;
                                        //$sumame = 210;   
                                        //$sumase = 20;

                                        $nombre = $key->empleado;
                                        $apellido = $key->apellido;
                                        $nombreCompleto = $nombre . " " . $apellido;

                                        if ($sumase >= 60) {
                                            $division = $sumase / 60;
                                            $divEntera = floor($division);
                                            $residuo = $sumase % 60;

                                            $sumase = $residuo;
                                            $sumame = $sumame + $divEntera;
                                        }
                                        if ($sumame >= 60) {
                                            $divisionm = $sumame / 60;
                                            $divEnteram = floor($divisionm);
                                            $residuom = $sumame % 60;

                                            $sumame = $residuom;
                                            $sumahe = $sumahe + $divEnteram;
                                        }


                                        $horastotaless = ($sumase / 3600);
                                        $horastotalesm = ($sumame / 60);

                                        $horastotales = $sumahe + $horastotaless + $horastotalesm;

                                        $horastotalestruncar = round($horastotales, 2, PHP_ROUND_HALF_DOWN);


                                        $costoPorhora = $key->costoHr;

                                        $costoTotal = $costoPorhora * $horastotalestruncar;

                                        $costoTotalAcumulado = $costoTotalAcumulado + $costoTotal;
                                        $utilidadPerdida = $ingresoProyecto - $costoTotalAcumulado;
                                    } else {
                                        continue;
                                    }
                                }

                        ?>
                                <tr>
                                    <td><?php echo ($contador) ?></td>
                                    <td><?php echo ($nombreCompleto) ?></td>
                                    <td><?php echo ($sumahe . " horas, " . $sumame . " minutos, " . $sumase . " segundos.") ?></td>
                                    <td><?php echo ($horastotalestruncar) ?></td>
                                    <td><?php echo ($costoPorhora) ?></td>
                                    <td><?php echo ("$ " . number_format($costoTotal)) ?></td>
                                </tr>


                        <?php

                                $contador++;
                            }
                        } ?>




                    </tbody>
                    <tfoot>

                    </tfoot>

                </table>

                <!-- Modal para mostrar la grafica de detalle de utilidad-->
                <div class="modal fade" id="graficaDetalleUtilidad" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Costo total por empleado</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <canvas id="barchart_values"></canvas>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Atrás</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Fin del modal -->

                <!-- Modal para mostrar la grafica de detalle de utilidad-->
                <div class="modal fade" id="graficaDos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Utilidad/Pérdida</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <canvas id="barchart_values1"></canvas>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Atrás</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Fin del modal -->

                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#graficaDos">
                    <i class="fa fa-bar-chart" aria-hidden="true"></i>
                </button> <br>
                <div class="row">


                    <div class="col md-2">
                        <center>
                            <h3>Utilidad / Pérdida</h3>
                        </center>
                        <table id="exampleUtilidadPerdida" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Ingreso proyecto</th>
                                    <th>Costo total</th>
                                    <th>Utilidad / Pérdida</th>


                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $cont = 1;


                                $utilidadFinal = json_decode(file_get_contents($baseAPSRAPI . 'consultarUtilidadProyecto/' . $idProyecto));
                                foreach ($utilidadFinal as $key) {
                                    //Cambios en la grafica 2
                                    $CTotal = $key->costo_total;
                                    $UFinal = $key->utilidad;
                                ?>



                                    <tr>
                                        <td><?php echo ($cont); ?></td>
                                        <td><?php echo ("$ "  . number_format($ingresoProyecto)); ?></td>
                                        <td><?php echo ("$ "  . number_format($CTotal)); ?></td>
                                        <td><?php echo ("$ "  . number_format($UFinal)); ?></td>





                                    <?php
                                    $cont++;
                                } ?>



                                    </tr>
                            </tbody>
                            <tfoot>

                            </tfoot>

                        </table>



                        <div>
                            <?php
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

                            <center>
                                <h3>Estatus Proyecto</h3>
                            </center>
                            <center><strong>
                                    <p><?php echo ($procentajeTruncar . " %");  ?></p>
                                </strong></center>

                            <div class="progress">

                                <div class="progress-bar progress-bar-striped  progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: {{$procentajeTruncar}}%"></div>
                            </div>

                        </div>
                    </div>
                </div>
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
                    title: 'Total tiempo empleado',
                    filename: "Total tiempo empleado " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Clientes y contactos',
                    filename: "Clientes y contactos " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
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


        $('#exampleDos').DataTable({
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
                    title: 'Costo total empleado',
                    filename: "Costo total empleado " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Costo total empleado',
                    filename: "Costo total empleado " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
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






    // Gráfica detalle de utilidadPerdida

    var ctx = document.getElementById('barchart_values').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                <?php
                foreach ($grafica_uno as $row) {
                    echo "'" . $row->empleado . "',";
                }
                ?>
            ],
            datasets: [{
                label: 'Costo Total: $',
                data: [
                    <?php
                    foreach ($grafica_uno as $row) {
                        echo "'" . $row->costoTotal . "',";
                    }
                    ?>
                ],
                backgroundColor: [
                    <?php
                    foreach ($grafica_uno as $row) {
                        echo "'rgba(54, 162, 235, 0.2)',";
                    }
                    ?>
                ],
                borderColor: [
                    <?php
                    foreach ($grafica_uno as $row) {
                        echo "'rgba(54, 162, 235, 1)',";
                    }
                    ?>
                ],
                borderWidth: 2
            }]
        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    },
                    scaleLabel: {
                        display: true,
                        labelString: 'Costo Total'
                    }
                }],

                xAxes: [{
                    scaleLabel: {
                        display: true,
                        labelString: 'Empleado'
                    }
                }]
            },
            title: {
                display: true,
                text: 'Costo total por empleado'
            }
        }
    });

    // Grafica dos detalle del proyecto
    var ctx = document.getElementById('barchart_values1').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Ingreso', 'Costo total', 'Utilidad/Pérdida'],
            datasets: [{
                label: '$',
                data: [<?php echo $ingresoProyecto ?>, <?php echo $CTotal ?>, <?php echo $UFinal ?>], //Cambios en la grafica 2
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 99, 132, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    },
                    scaleLabel: {
                        display: true,
                        labelString: '$'
                    }
                }]
            },
            title: {
                display: true,
                text: 'Utilidad/Pérdida'
            }
        }
    });
</script>