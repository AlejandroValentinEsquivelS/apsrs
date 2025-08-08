@include('includes.headerEmpleado')

<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 
?>

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Empleado</th>
                            <th>Tiempo</th>




                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $tarea = json_decode(file_get_contents($baseAPSRAPI.'detalleTarea/' . $idTarea));


                        $sumah = 0;
                        $sumam = 0;
                        $sumas = 0;

                        $cont = 1;
                        foreach ($tarea as $key) {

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

                                $nombre = $key->nombre;
                                $apellido = $key->apellido;
                                $nombreCompleto = $nombre . " " . $apellido;
                            } else {
                                continue;
                            }

                        ?>



                            <tr>
                                <td><?php echo ($cont); ?></td>
                                <td><?php echo ($key->fecha_ini); ?></td>
                                <td><?php echo ($key->fecha_fin); ?></td>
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

<style>

    .bd-example-modal-lg .modal-dialog {
        display: table;
        position: relative;
        margin: 0 auto;
        top: calc(50% - 24px);
    }

    .bd-example-modal-lg .modal-dialog .modal-content {
        background-color: transparent;
        border: none;
    }

    @media (min-width: 768px) {
        .modal-xl {
            width: 90%;
            max-width: 1200px;
        }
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
                    title: 'Detalles de tarea',
                    filename: "Detalles de tarea " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Detalles de tarea',
                    filename: "Detalles de tarea " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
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
    });
</script>

