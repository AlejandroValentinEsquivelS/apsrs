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
<div class="Container col-md-2" >
</div>


<div class="Container col-md-8" >
	

<form action="{{URL::to('/registrarClientes')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype= "multipart/form-data" novalidate>
	 {{csrf_field()}}
   <h2>Registrar Cliente</h2>

   
   @if(isset($data))

   <div class="form-group">
    <label for="uname">Nombre:</label>
    <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required value="{{$data['nombre']}}"> 
     <div class="valid-feedback">Correcto.</div>
    <div class="invalid-feedback">Este campo es obligatorio.</div>
  </div>
  <div class="form-group">
    <label for="nombre">Razón social:</label>
    <input type="text" class="form-control" id="razonSocial" placeholder="Ingresa Razón Social" name="razonSocial" required value="{{$data['razonSocial']}}">
        <div class="form-group">
                <label for="nombre">Pertenece a:</label>
                <select id="pertenece" name="pertenece" class="form-control">
                    <option value="Cuitlahuac_Soria">Cuitlahuac Soria</option>
                    <option value="Fernando_Roldan">Fernando Roldan</option>
                 
                </select>
            </div>
    <div class="valid-feedback">Correcto.</div>
    <div class="invalid-feedback">Este campo es obligatorio.</div>
  </div>
   
   @else

   <div class="form-group">
    <label for="uname">Nombre:</label>
    <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required>
     <div class="valid-feedback">Correcto.</div>
    <div class="invalid-feedback">Este campo es obligatorio.</div>
  </div>
  <div class="form-group">
    <label for="nombre">Razón social:</label>
    <input type="text" class="form-control" id="razonSocial" placeholder="Ingresa Razón Social" name="razonSocial" required>
    <div class="form-group">
                <label for="nombre">Pertenece a:</label>
                <select id="pertenece" name="pertenece" class="form-control">
                    <option value="Cuitlahuac_Soria">Cuitlahuac Soria</option>
                    <option value="Fernando_Roldan">Fernando Roldan</option>
                 
                </select>
            </div>
    <div class="valid-feedback">Correcto.</div>
    <div class="invalid-feedback">Este campo es obligatorio.</div>
  </div>
   
   @endif
   
  
  <button type="submit" class="btn btn-primary" >Registrar</button>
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


