@include('includes.header')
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


        <form action="{{URL::to('/registrarContacto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
            {{csrf_field()}}

            @if(isset($data))

            <h2>Registrar Contacto</h2>
            <div class="form-group">
                <input type="hidden" class="form-control" id="id_cliente" name="id_cliente" value="<?php echo ($id_cliente); ?>">
            </div>
            <div class="form-group">
                <label for="nombre">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa el nombre del contacto" name="nombre" required value="{{$data['nombre']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Puesto: </label>
                <input type="text" class="form-control" id="puesto" placeholder="Ingresa el puesto del contacto" name="puesto" required value="{{$data['puesto']}}">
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
                <label for="nombre">Tel. Oficina: </label>
                <input type="text" class="form-control" id="tel_oficina" placeholder="Ingresa el teléfono de oficina" name="tel_oficina" required value="{{$data['tel_oficina']}}">
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>

            @else
            <h2>Registrar Contacto</h2>
            <div class="form-group">
                <input type="hidden" class="form-control" id="id_cliente" name="id_cliente" value="<?php echo ($id_cliente); ?>">
            </div>
            <div class="form-group">
                <label for="nombre">Nombre: </label>
                <input type="text" class="form-control" id="nombre" placeholder="Ingresa el nombre del contacto" name="nombre" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Puesto: </label>
                <input type="text" class="form-control" id="puesto" placeholder="Ingresa el puesto del contacto" name="puesto" required>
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
                <input type="tel" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                maxlength="10"
                pattern="[0-9]{10}" class="form-control" id="telefono" placeholder="Ingresa teléfono celular" name="telefono" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            <div class="form-group">
                <label for="nombre">Tel. Oficina: </label>
                <input type="text" class="form-control" id="tel_oficina" placeholder="Ingresa el teléfono de oficina" name="tel_oficina" required>
                <div class="valid-feedback">Correcto.</div>
                <div class="invalid-feedback">Este campo es obligatorio.</div>
            </div>
            @endif
            <button type="submit" class="btn btn-primary">Registrar</button>
        </form>

    </div>
</div>

</div>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/css/bootstrap.min.css" integrity="sha384-Zug+QiDoJOrZ5t4lssLdxGhVrurbmBWopoEl+M6BdEfwnCJZtKxi1KgxUyJq13dy" crossorigin="anonymous">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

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