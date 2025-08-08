@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
$consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI."consultarProyecto/" . $id_proyecto)));
?>
@if(isset($mensaje))


<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Error!</strong> {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>


@endif
<div class="row">
    <div class="Container col-md-2">
    </div>


    <div class="Container col-md-8">


        <form action="{{URL::to('/actualizarProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
            {{csrf_field()}}

            <div class="form-group">
                <h2>Actualizar Proyecto</h2>
                <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="{{$consultarProyecto[0]->id_proyecto}}">
                <input type="hidden" class="form-control" id="id_estatus" name="id_estatus" required value="{{$consultarProyecto[0]->id_estatus}}">
                <label for="uname">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required value="{{$consultarProyecto[0]->nombre}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Descripcion: </label>
                <input type="text" class="form-control" id="descripcion" placeholder="Ingresa la descripción del proyectp" name="descripcion" required value="{{$consultarProyecto[0]->descripcion}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Costo: </label>
                <input type="text" class="form-control" 
                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                id="costo" placeholder="Ingresa el costo del proyecto" name="costo" required value="{{$consultarProyecto[0]->costo}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Nombre del cliente:</label>
                <select id="id_cliente" name="id_cliente" class="form-control">
                    <?php
                    $clientes = json_decode(file_get_contents($baseAPSRAPI.'clientes'));
                    foreach ($clientes as $combo) {
                        if ($combo->activo == 1) {
                            if ($consultarProyecto[0]->id_cliente == $combo->id_cliente) { ?>
                                <option value="<?php echo ($combo->id_cliente); ?>" selected><?php echo ($combo->nombre); ?></option>
                            <?php } else { ?>
                                <option value="<?php echo ($combo->id_cliente); ?>"><?php echo ($combo->nombre); ?></option>
                    <?php }
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="nombre">Periodicidad:</label>
                <select id="periodicidad" name="periodicidad" class="form-control">
                    <?php if ($consultarProyecto[0]->periodicidad == "Mensual") { ?>
                        <option value="Mensual" selected>Mensual</option>
                        <option value="Anual">Anual</option>
                        <option value="Única">Única</option>

                    <?php } else if ($consultarProyecto[0]->periodicidad == "Anual") { ?>
                        <option value="Mensual">Mensual</option>
                        <option value="Anual" selected>Anual</option>
                        <option value="Única">Única</option>
                    <?php } else if ($consultarProyecto[0]->periodicidad == "Única") { ?>
                        <option value="Mensual">Mensual</option>
                        <option value="Anual">Anual</option>
                        <option value="Única" selected>Única</option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="nombre">Estado de pago:</label>
                <select id="estadoPago" name="estadoPago" class="form-control">
                    <?php if ($consultarProyecto[0]->estadoPago == "Pagado") { ?>
                        <option value="Pagado" selected>Pagado</option>
                        <option value="Facturado">Facturado</option>
                        <option value="No facturado">No facturado</option>

                    <?php } else if ($consultarProyecto[0]->estadoPago == "Facturado") { ?>
                        <option value="Pagado">Pagado</option>
                        <option value="Facturado" selected>Facturado</option>
                        <option value="No facturado">No facturado</option>
                    <?php } else if ($consultarProyecto[0]->estadoPago == "No facturado") { ?>
                        <option value="Pagado">Pagado</option>
                        <option value="Facturado">Facturado</option>
                        <option value="No facturado" selected>No facturado</option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>

    </div>
</div>


</div>

<script>
    // Disable form submissions if there are invalid fields
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            // Get the forms we want to add validation styles to
            var forms = document.getElementsByClassName('needs-validation');
            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else if(form.checkValidity() === true){
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

</script>