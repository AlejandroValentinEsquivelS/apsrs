@include('includes.headerEmpleado')
<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 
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


        <form action="{{URL::to('/registrarTareaLider')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
            {{csrf_field()}}

            @if(isset($data))

            <div class="form-group">
                <h2>Registrar Tarea</h2>
                <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="{{$id_proyecto}}">
                <label for="uname">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre del proyecto" name="nombre" required value="{{$data['nombre']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Descripcion: </label>
                <input type="text" class="form-control" id="descripcion" placeholder="Ingresa la descripción del proyecto" name="descripcion" required value="{{$data['descripcion']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Empleado asignado:</label>
                <select id="id_empleado" name="id_empleado" class="form-control">
                    <?php
                    $empleados = json_decode(file_get_contents($baseAPSRAPI."detalleProyecto/" . $id_proyecto));
                    foreach ($empleados as $combo) {
                        if ($combo->activo != 0) {
                            if ($data['id_empleado'] == $combo->id_empleado) { ?>
                                <option value="<?php echo ($combo->id_empleado); ?>" selected><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>

                            <?php } else { ?>
                                <option value="<?php echo ($combo->id_empleado); ?>"><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>

                    <?php
                            }
                        }
                    }
                    ?>
                </select>
            </div>

            @else

            <div class="form-group">
                <h2>Registrar Tarea</h2>
                <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="{{$id_proyecto}}">
                <label for="uname">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre de la tarea" name="nombre" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Descripcion: </label>
                <input type="text" class="form-control" id="descripcion" placeholder="Ingresa la descripción de la tarea" name="descripcion" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Empleado asignado:</label>
                <select id="id_empleado" name="id_empleado" class="form-control">
                    <?php
                    $empleados = json_decode(file_get_contents($baseAPSRAPI."detalleProyecto/" . $id_proyecto));
                    foreach ($empleados as $combo) {
                        if ($combo->activo != 0) { ?>
                            <option value="<?php echo ($combo->id_empleado); ?>"><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>
                    <?php
                        }
                    }
                    ?>
                </select>
            </div>

            @endif

            <button type="submit" class="btn btn-primary">Registrar</button>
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