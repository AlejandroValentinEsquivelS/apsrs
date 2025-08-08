@include('includes.header')

<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 
?>

<?php
$consultaEmpleado = (json_decode(file_get_contents($baseAPSRAPI."consultarEmpleado/" . $id_empleado)));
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


        <form action="{{URL::to('/actualizarEmpleado')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
            {{csrf_field()}}

            <div class="form-group">
                <h2>Actualizar Empleado</h2>
                <input type="hidden" class="form-control" id="idEmpleado" name="idEmpleado" required value="{{$consultaEmpleado[0]->id_empleado}}">
                <label for="uname">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required value="{{$consultaEmpleado[0]->nombre}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Ap. Paterno: </label>
                <input type="text" class="form-control" id="apPaterno" placeholder="Ingresa apellido paterno" name="apPaterno" required value="{{$consultaEmpleado[0]->ap_paterno}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Ap. Materno: </label>
                <input type="text" class="form-control" id="apMaterno" placeholder="Ingresa apellido materno" name="apMaterno" required value="{{$consultaEmpleado[0]->ap_materno}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Correo: </label>
                <input type="email" class="form-control" id="correo" placeholder="Ingresa correo electrónico" name="correo" required value="{{$consultaEmpleado[0]->correo}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Telefono:</label>
                <input type="tel" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                 maxlength="10"
                 pattern="[0-9]{10}" class="form-control" id="telefono" placeholder="Ingresa telefono celular" name="telefono" required value="{{$consultaEmpleado[0]->telefono}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Costo x Hr:</label>
                <input type="number" class="form-control" 
                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                id="costoHr" placeholder="Ingresa telefono celular" name="costoHr" required value="{{$consultaEmpleado[0]->costoHr}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Puesto: </label>
                <select id="puesto" class="form-control" name="puesto">
                    <?php
                    $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                    foreach ($puestos as $select) {
                        if ($consultaEmpleado[0]->id_puesto == $select->id_puesto) { ?>
                            <option value="<?php echo ($select->id_puesto); ?>" selected><?php echo ($select->puesto); ?></option>
                        <?php } else { ?>
                            <option value="<?php echo ($select->id_puesto); ?>"><?php echo ($select->puesto); ?></option>
                        <?php } }?>
                </select>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Área: </label>
                <select id="area" class="form-control" name="area">
                    <?php
                    $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                    foreach ($areas as $select) {
                        if ($consultaEmpleado[0]->id_area == $select->id_area) { ?>
                            <option value="<?php echo ($select->id_area); ?>" selected><?php echo ($select->area); ?></option>
                        <?php } else { ?>
                            <option value="<?php echo ($select->id_area); ?>"><?php echo ($select->area); ?></option>
                    <?php } }?>
                </select>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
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
                    } else if (form.checkValidity() === true) {
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

</script>