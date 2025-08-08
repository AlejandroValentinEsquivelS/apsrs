@include('includes.headerPublic')
<script src="{{ asset('data/resources/js/login/recuperarContrasena.js') }}"></script>

<img style="width: 100%; height: 100%;" id="bg" src="{{asset('/images/recuperar_contrasena5.jpg')}}"></img>
<div class="contener">
    <div class="row  text-center justify-content-center">
        <div class="card shadow">
        <div class="card-body">
            <h3 class="mt-4">Recuperar Contraseña</h3>
                <div class="form mx-5 my-5 ">
                    <form action="{{URL::to('/recuperarPassword')}}" method="POST" enctype= "multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                        <div class="form-group">
                            <label>Email</label>
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                            <input type="text" class="form-control" id="correo" name="correo" required pattern="[a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*@[a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{1,5}">
                            <div class="valid-feedback">Válido</div>
                            <div class="invalid-feedback">Ingrese un correo electrónico válido</div>
                        </div>
                        <div class="form-group mt-4">
                            <button type="submit" class="btn gradient" id="inicioSesion">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
            @if(session('mensaje'))
                <div class="alert alert-success">
                    {{ session('mensaje') }}
                </div>
            @endif
        </div>
    </div>
</div>