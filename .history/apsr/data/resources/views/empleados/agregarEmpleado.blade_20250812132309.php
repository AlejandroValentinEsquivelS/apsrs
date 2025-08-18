@include('includes.header')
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
        
        <form action="{{URL::to('/registrarEmpleado')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
            {{csrf_field()}}

            @if(isset($data))

            <div class="form-group">
                <h2>Registrar Empleado</h2>
                <label for="uname">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required value="{{$data['nombre']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Ap. Paterno: </label>
                <input type="text" class="form-control" id="apPaterno" placeholder="Ingresa apellido paterno" name="apPaterno" required value="{{$data['apPaterno']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Ap. Materno: </label>
                <input type="text" class="form-control" id="apMaterno" placeholder="Ingresa apellido materno" name="apMaterno" required value="{{$data['apMaterno']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Correo: </label>
                <input type="email" class="form-control" id="correo" placeholder="Ingresa correo electrónico" name="correo" required value="{{$data['correo']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Teléfono:</label>
                <input type="tel" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                 maxlength="10"
                 pattern="[0-9]{10}" class="form-control" id="telefono" placeholder="Ingresa teléfono celular" name="telefono" required value="{{$data['telefono']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="usuario">Usuario: </label>
                <input type="text" class="form-control" id="usuario" placeholder="Ingresa nombre de usuario" name="usuario" required 
                value="{{ isset($data['usuario']) ? $data['usuario'] : old('usuario') }}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="password">Contraseña: </label>
                <input type="password" class="form-control" id="password" placeholder="Ingresa contraseña" name="password" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña: </label>
                <input type="password" class="form-control" id="confirm_password" placeholder="Confirma la contraseña" name="confirm_password" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Las contraseñas deben coincidir.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Costo X Hr: </label>
                <input type="number" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                id="costoHr" placeholder="Ingresa el costo por hora" name="costoHr" required value="{{$data['costoHr']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Puesto: </label>
                <select id="puesto" class="form-control" name="puesto">
                    <?php 
                    $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                    foreach($puestos as $select) { 
                        if($data['puesto'] == $select->id_puesto){ ?>
                            <option value="<?php echo($select->id_puesto);?>" selected><?php echo($select->puesto);?></option>
                        <?php }else{ ?>  
                            <option value="<?php echo($select->id_puesto);?>"><?php echo($select->puesto);?></option>
                    <?php } } ?>
                </select>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Área: </label>
                <select id="area" class="form-control" name="area">
                    <?php 
                    $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                    foreach($areas as $select) { 
                        if($data['area'] == $select->id_area){ ?>
                            <option value="<?php echo($select->id_area);?>" selected><?php echo($select->area);?></option>
                        <?php }else{ ?>  
                            <option value="<?php echo($select->id_area);?>"><?php echo($select->area);?></option>
                    <?php } } ?>
                </select><div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>

            @else

            <div class="form-group">
                <h2>Registrar Empleado</h2>
                <label for="uname">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Ap. Paterno: </label>
                <input type="text" class="form-control" id="apPaterno" placeholder="Ingresa apellido paterno" name="apPaterno" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Ap. Materno: </label>
                <input type="text" class="form-control" id="apMaterno" placeholder="Ingresa apellido materno" name="apMaterno" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Correo: </label>
                <input type="email" class="form-control" id="correo" placeholder="Ingresa correo electrónico" name="correo" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            
            <div class="form-group">
                <label for="nombre">Teléfono:</label>
                <input type="tel"  oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                maxlength="10"
                pattern="[0-9]{10}" class="form-control" id="telefono" placeholder="Ingresa teléfono celular" name="telefono" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Usuario: </label>
                <input type="text" class="form-control" id="usuario" placeholder="Ingresa el usuario" name="usuario" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            public function registrarEmpleado(Request $request)
{
    $baseAPSRAPI = config('constants.baseAPRSAPI');
    $data = $request->validate([
        'nombre' => 'required',
        'apPaterno' => 'required',
        'apMaterno' => 'required',
        'correo' => 'required|email',
        'telefono' => 'required',
        'costoHr' => 'required|numeric',
        'puesto' => 'required',
        'area' => 'required',
        'usuario' => 'required',
        'password' => 'required|confirmed'
    ]);

    // Verificar si el correo ya existe
    $empleados = json_decode(file_get_contents($baseAPSRAPI.'empleados'));
    foreach ($empleados as $empleado) {
        if ($empleado->correo == $data['correo']) {
            return back()->with('error', 'El correo ya está registrado')->withInput();
        }
    }

    // Construir parámetros
    $params = [
        'nombre' => str_replace(' ', '_', $data['nombre']),
        'apPaterno' => str_replace(' ', '_', $data['apPaterno']),
        'apMaterno' => str_replace(' ', '_', $data['apMaterno']),
        'correo' => urlencode($data['correo']),
        'telefono' => $data['telefono'],
        'costoHr' => $data['costoHr'],
        'id_puesto' => $data['puesto'],
        'id_area' => $data['area'],
        'usuario' => urlencode($data['usuario']),
        'password' => urlencode(base64_encode($data['password']))
    ];

    try {
        $url = $baseAPSRAPI.'registrarEmpleado/'.implode('/', $params);
        $response = file_get_contents($url);
        
        return redirect()->route('empleado.inicio')->with('success', 'Empleado registrado correctamente');
    } catch (\Exception $e) {
        \Log::error("Error al registrar empleado: ".$e->getMessage());
        return back()->with('error', 'Error al conectar con el servidor')->withInput();
    }
}
            <div class="form-group">
                <label for="nombre">Costo X Hr: </label>
                <input type="number" class="form-control"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                id="costoHr" placeholder="Ingresa el costo por hora" name="costoHr" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Puesto: </label>
                <select id="puesto" class="form-control" name="puesto">
                    <?php 
                    $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                    foreach($puestos as $select) { ?>
                        <option value="<?php echo($select->id_puesto);?>"><?php echo($select->puesto);?></option>
                    <?php } ?>
                </select>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            
            <div class="form-group">
                <label for="nombre">Área: </label>
                <select id="area" class="form-control" name="area">
                    <?php 
                    $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                    foreach($areas as $select) { ?>
                        <option value="<?php echo($select->id_area);?>"><?php echo($select->area);?></option>
                    <?php } ?>
                </select><div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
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
                    } else if(form.checkValidity() === true){
                    }
                    form.classList.add('was-validated');
                }, false);
            });
            // Agrega esto a tu script de validación
            var usuario = document.getElementById("usuario");
            usuario.addEventListener('input', function() {
                if(usuario.value.trim() === '') {
                    usuario.setCustomValidity("El usuario no puede estar vacío");
                } else {
                    usuario.setCustomValidity('');
                }
            });
        }, false);
    })();

</script>

<script>
    // Validación de contraseñas coincidentes
    var password = document.getElementById("password");
    var confirm_password = document.getElementById("confirm_password");

    function validatePassword(){
        if(password.value != confirm_password.value) {
            confirm_password.setCustomValidity("Las contraseñas no coinciden");
        } else {
            confirm_password.setCustomValidity('');
        }
    }

    password.onchange = validatePassword;
    confirm_password.onkeyup = validatePassword;
</script>