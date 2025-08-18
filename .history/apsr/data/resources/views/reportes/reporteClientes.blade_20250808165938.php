@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

?>
<div class="container">

    <div class="row">
        <div class="col-lg-12">
            <center>
                <h3>Consultas de clientes</h3>
            </center>
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>R. Social</th>
                            <th>Pertenece</th>
                            <!-- <th>Id. Contacto</th> -->
                            <th>Nombre</th>
                            <th>Puesto</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Tel. Oficina</th>
                            <th>Contacto Activo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $clientes = json_decode(file_get_contents($baseAPSRAPI . 'clientes'));
                        foreach ($clientes as $clientes) {
                            $pertenece = $clientes->pertenece;
                            $perteneceSin_ = str_replace("_", " ", $pertenece); 
                            $contactos = json_decode(file_get_contents($baseAPSRAPI . 'consultarContactos/' . $clientes->id_cliente));
                        ?>

                            <?php
                            foreach ($contactos as $contactos) { ?>
                                <tr>
                                    <td><?php echo ($clientes->nombre); ?></td>
                                    <td><?php echo ($clientes->razon_social); ?></td>
                                    <td><?php echo ($perteneceSin_); ?></td>
                                    <!-- <td><?php echo ($contactos->id_contacto); ?></td> -->
                                    <td><?php echo ($contactos->nombre); ?></td>
                                    <td><?php echo ($contactos->puesto); ?></td>
                                    <td><?php echo ($contactos->correo); ?></td>
                                    <td><?php echo ($contactos->telefono); ?></td>
                                    <td><?php echo ($contactos->tel_oficina); ?></td>
                                    <td><?php if ($contactos->activo == 1) {
                                            echo ('Si');
                                        } else {
                                            echo ('No');
                                        } ?></td>

                                <?php } ?>
                                </tr>
                            <?php } ?>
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
                    title: 'Clientes y contactos',
                    filename: "Clientes y contacto " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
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
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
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