@include('includes.header')
<?php

$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
$mes = date("m");
$dia = date("d");
$año = date("Y");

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
    <a type="button" class="btn btn-outline-info" href="{{ route('cliente.agregar')}}" onclick="cargar();">+ </a>
    <label>
        <h4>&nbsp;&nbsp;Agregar Cliente</h4>
    </label>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Razón Social</th>
                            <th>Pertenece a:</th>
                            <th style="text-align: center;">Acciones</th>
                            <!-- <th style="text-align: center;">H/D Cliente</th> -->
                            <th style="text-align: center;">Acciones Contactos</th>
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


                            <tr>
                                <td><?php echo ($contador); ?></td>
                                <td><?php echo ($key->nombre); ?></td>
                                <td><?php echo ($key->razon_social); ?></td>
                                <td><?php echo ($perteneceSin_); ?></td>

                                <td>


                                    <div class="buttonContainer">

                                        <center>
                                            <?php if ($key->activo == 0) { ?>

                                                <a title="Actualizar cliente" type="button" onmouseover="bigImg(this)" onmouseout="normalImg(this)" onclick="cargar();"><img src="{{asset('/images/icono_actualizar.png')}}" style="opacity: 0.2;"></a>
                                            <?php } else { ?>
                                                <a title="Actualizar cliente" type="button" href="{{ route('cliente.modificar',['id_cliente' => $key->id_cliente]) }}" onmouseover="bigImg(this)" onmouseout="normalImg(this)"><img src="{{asset('/images/icono_actualizar.png')}}" onclick="cargar();"></a>
                                            <?php } ?>
                                        </center>

                                    </div>

                                </td>
                                <!-- <td>
                                    <center>
                                        <?php
                                        if ($key->activo == 1) { ?>


                                            <input title="Deshabilitar cliente" type="checkbox" class="switch" checked id="<?php echo ($key->id_cliente); ?>" data-toggle="toggle" data-on="Si" data-off="No" data-onstyle="success" data-offstyle="danger" value="<?php echo ($key->id_cliente); ?>" onchange="cambioOpcion(this.id, this.checked)" data-size="sm">

                                        <?php } else { ?>

                                            <input title="Habilitar cliente" type="checkbox" class="switch" id="<?php echo ($key->id_cliente); ?>" data-toggle="toggle" data-on="Si" data-off="No" data-onstyle="success" data-offstyle="danger" value="<?php echo ($key->id_cliente); ?>" onchange="cambioOpcion(this.id, this.checked)" data-size="sm">

                                        <?php } ?>
                                    </center>
                                </td> -->
                                <td>
                                    <center>
                                        <a title="Ver contactos" type="button" href="{{ route('contactos.inicio',['id_cliente' => $key->id_cliente]) }}" onclick="cargar();">Ver contactos</a>
                                    </center>
                                </td>
                            <?php $contador++;} ?>
                            </tr>
                    </tbody>
                </table>
                <!-- <label style="color: red; font-size: 10px;">H/D Habilitar/Deshabilitar</label> -->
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
                    title: 'Clientes',
                    filename: "Clientes " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Clientes',
                    filename: "Clientes " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3]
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
                text: "Desea habilitar este cliente?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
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
                text: "Desea deshabilitar este cliente?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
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
          <div class="loading" style="text-align:center; padding: 2rem;">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Cargando...</span>
            </div>
            <br/>
            <span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem; display: block;">Un momento, por favor...</span>
          </div>
        `);
      }

</script>


</body>


</html>