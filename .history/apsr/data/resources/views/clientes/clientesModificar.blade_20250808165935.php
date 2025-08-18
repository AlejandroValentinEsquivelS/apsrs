@include('includes.header')

<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 
?>
<?php 

$clienteModificar = (json_decode(file_get_contents($baseAPSRAPI."modificarClientes/".$id_cliente)));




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
<div class="Container col-md-2" >
</div>


<div class="Container col-md-8" >
	

<form action="{{URL::to('/actualizarClientes')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype= "multipart/form-data" novalidate>
	 {{csrf_field()}}

  <div class="form-group">
  	<h2>Actualizar Clientes</h2>
        <input type="hidden" class="form-control" id="id_cliente"  name="id_cliente" required value="{{$clienteModificar[0]->id_cliente}}">
    <label for="nombre">Nombre:</label>
    <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required value="{{$clienteModificar[0]->nombre}}">
     <div class="valid-feedback">Correcto.</div>
    <div class="invalid-feedback">Este campo es obligatorio.</div>
  </div>
  <div class="form-group">
    <label for="razonSocial">Razón social:</label>
    <input type="text" class="form-control" id="razonSocial" placeholder="Ingresa Razón Social" name="razonSocial" required value="{{$clienteModificar[0]->razon_social}}">

    <div class="form-group">
                <label for="nombre">Periodicidad:</label>
                <select id="pertenece" name="pertenece" class="form-control">
                    <?php if ($clienteModificar[0]->pertenece == "Cuitlahuac_Soria") { ?>
                    <option value="Cuitlahuac_Soria" selected>Cuitlahuac Soria</option>
                    <option value="Fernando_Roldan">Fernando Roldan</option>


                    <?php } else { ?>
                    <option value="Cuitlahuac_Soria">Cuitlahuac Soria</option>
                    <option value="Fernando_Roldan" selected>Fernando Roldan</option>
                    
                    <?php } ?>
                </select>
            </div>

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
        } else if(form.checkValidity() === true){
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();

</script>