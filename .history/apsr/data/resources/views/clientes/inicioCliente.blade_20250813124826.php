@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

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
    <a type="button" class="btn btn-outline-info" href="{{ route('empleado.agregar')}}" onclick="cargar();">+ </a>
    <label>
        <h4>&nbsp;&nbsp;Agregar Empleado</h4>
    </label><br><br>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Ap. Paterno</th>
                            <th>Ap. Materno</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Costo x Hora</th>
                            <th>Puesto</th>
                            <th>Área</th>
                            <th>Activo</th>
                            <th style="text-align: center;">Acciones</th>
                            <th style="text-align: center;">H/D Empleado</th>
                            <th style="text-align: center;">Detalles</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $empleado = json_decode(file_get_contents($baseAPSRAPI . 'empleados'));

                        $contador = 1;
                        foreach ($empleado as $key) { ?>


                            <tr>
                                <td><?php echo ($contador); ?></td>
                                <td><?php echo ($key->nombre); ?></td>
                                <td><?php echo ($key->ap_paterno); ?></td>
                                <td><?php echo ($key->ap_materno); ?></td>
                                <td><?php echo ($key->correo); ?></td>
                                <td><?php echo ($key->telefono); ?></td>
                                <td><?php echo ($key->costoHr); ?></td>
                                <td><?php echo ($key->puesto); ?></td>
                                <td><?php echo ($key->area); ?></td>
                                <td><?php
                                    if ($key->activo == 0) { ?>
                                        No
                                    <?php } else { ?>
                                        Si
                                    <?php }
                                    ?></td>

                                <td>


                                    <div class="buttonContainer">

                                        <center>
                                            <?php
                                            if ($key->activo == 0) { ?>
                                                <a title="Actualizar Empleado" type="button" onmouseover="bigImg(this)" onmouseout="normalImg(this)"><img src="{{asset('/images/icono_actualizar.png')}}" style="opacity: 0.2;" onclick="cargar();"></a>

                                            <?php } else { ?>
                                                <a title="Actualizar Empleado" type="button" href="{{ route('empleado.modificar',['id_empleado' => $key->id_empleado]) }}" onmouseover="bigImg(this)" onmouseout="normalImg(this)"><img src="{{asset('/images/icono_actualizar.png')}}" onclick="cargar();"></a>

                                            <?php } ?>


                                        </center>

                                    </div>

                                </td>
                                <td style="text-align: center;">
                                    <?php
                                    if ($key->activo == 1) { ?>


                                        <input type="checkbox" checked id="<?php echo ($key->id_empleado); ?>" data-toggle="toggle" data-on="Si" data-off="No" data-onstyle="success" data-offstyle="danger" onchange="cambioOpcion(this.id, this.checked)">

                                    <?php } else { ?>

                                        <input type="checkbox" id="<?php echo ($key->id_empleado); ?>" data-toggle="toggle" data-on="Si" data-off="No" data-onstyle="success" data-offstyle="danger" onchange="cambioOpcion(this.id, this.checked)">

                                    <?php } ?>
                                </td>
                                <td style="text-align: center;">
                                    <a title="Detalle Empleado" type="button" data-toggle="modal" data-target="#empleado<?php echo ($key->id_empleado); ?>"><img src="{{asset('/images/ver-detalles.png')}}" ></a>

                                </td>
                            <?php $contador++;} ?>

                            </tr>
                    </tbody>
                </table>
                <div>
                    <label style="color: red; font-size: 10px;">H/D: Habilitar/Deshabilitar</label>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
foreach ($empleado as $modal) { ?>

    <div class="modal fade" id="empleado<?php echo ($modal->id_empleado); ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="agregarLiderTitle">Detalles del empleado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php
                    $detalle = json_decode(file_get_contents($baseAPSRAPI . 'detalleEmpleadoProyecto/' . $modal->id_empleado));
                    ?>
                    <label>Nombre: <?php echo ($modal->nombre); ?> <?php echo ($modal->ap_paterno); ?> <?php echo ($modal->ap_materno); ?></label><br>
                    <label>Correo: <?php echo ($modal->correo); ?> </label><br>
                    <label>Teléfono: <?php echo ($modal->telefono); ?> </label><br>
                    <label>Puesto: <?php echo ($modal->puesto); ?> </label><br>
                    <label>Área: <?php echo ($modal->area); ?> </label>

                    <center>
                        <h5>Últimos 5 proyectos</h5>
                    </center>
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <th>Proyecto</th>
                            <th>Rol del proyecto</th>
                        </thead>
                        <tbody>
                            <?php
                            if (count((array)$detalle) != 0) {
                                foreach ($detalle as $detalle) {
                                    $consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI . "consultarProyecto/" . $detalle->id_proyecto)));
                            ?>

                                    <tr>
                                        <td><?php echo ($consultarProyecto[0]->nombre); ?></td>
                                        <td><?php echo ($detalle->rol_empleado); ?></td>
                                    </tr>

                                <?php }
                            } else { ?>

                                <tr>
                                    <td colspan="2" style="text-align: center; color: red;">No ha participado en proyectos</td>
                                </tr>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php }
?>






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
                    "targets": [7],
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
                },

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
                    title: 'Empleados',
                    filename: "Empleados " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Empleados',
                    filename: "Empleados " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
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

    function cambioOpcion($id, $checked) {

        if ($checked) {
            Swal.fire({
                title: 'Confirmación',
                text: "¿Desea habilitar este empleado?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "{{ url('/habilitarEmpleado/id') }}".replace("id", $id);
                } else {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "/apsr/empleados";
                }
            })
        } else {
            Swal.fire({
                title: 'Confirmación',
                text: "¿Desea deshabilitar este empleado?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "{{ url('/deshabilitarEmpleado/id') }}".replace("id", $id);
                } else {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "/apsr/empleados";
                }
            })
        }

    }

</script>


</body>


</html>