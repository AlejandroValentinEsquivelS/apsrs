@include('includes.header')

<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
$tareasEmpleado = $tareas;
$empleado = json_decode(file_get_contents($baseAPSRAPI . 'empleados'));


?>
<!DOCTYPE html>

<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <center>
                    <h3>Consultas de tareas por empleado</h3>
                    <?php
                    if ($id_empleado != 0) {
                        foreach ($empleado as $info) {
                            if ($id_empleado == $info->id_empleado) {
                    ?>
                                <label id="nombreEmpleado"><?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?></label>
                        <?php
                            }
                        }
                    } else { ?>

                        <label id="nombreEmpleado"></label>
                    <?php }
                    ?>
                </center>
                <div class="row mt-3 mb-3">
                    <div class="form-grup col-md-4">
                        <label for="status">Empleados</label>
                        <select id="comboEmpleado" class="form-control" onchange="cambioOpcion()">
                            <option value="0" selected>Selecciona un empleado</option>
                            <?php
                            foreach ($empleado as $combo) { 
                                if($id_empleado == $combo->id_empleado){?>
                                <option value="<?php echo ($combo->id_empleado); ?>" selected><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>
                                <?php } else { ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>" ><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>
                            
                            <?php }} ?>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Proyecto</th>
                                <th>Tarea</th>
                                <th>Descripción de la tarea</th>
                                <th>Estatus</th>
                                <th>Estatus Revisión</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $contador = 1;
                            foreach ($tareasEmpleado as $key) { ?>
                                <tr>
                                    <td><?php echo ($contador); ?></td>
                                    <td><?php echo ($key->proyecto); ?></td>
                                    <td><?php echo ($key->tareaNombre); ?></td>
                                    <td><?php echo ($key->descripcion); ?></td>
                                    <td><?php echo ($key->estatus); ?></td>
                                    <td><?php echo ($key->estatusRevision); ?></td>
                                </tr>
                            <?php $contador ++;} ?>
                        </tbody>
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
            $('#example').dataTable({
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
                        title: 'Tareas del empleado ' + document.getElementById("nombreEmpleado").innerHTML,
                        filename: "Tareas del empleado " + document.getElementById("nombreEmpleado").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa fa-file-pdf-o"></i> ',
                        titleAttr: 'Exportar a PDF',
                        className: 'btn btn-danger',
                        title: 'Tareas del empleado ' + document.getElementById("nombreEmpleado").innerHTML,
                        filename: "Tareas del empleado " + document.getElementById("nombreEmpleado").innerHTML + " " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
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



        function cambioOpcion() {
            var id_empleado = document.getElementById("comboEmpleado").value;
            var baseAPSR = "<?php echo $baseAPSR; ?>";
            cargar();
            window.location.replace(baseAPSR + "reporteEmpleados/" + id_empleado);

        }

        function cargar() {
            $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
        }
    </script>

</body>

</html>