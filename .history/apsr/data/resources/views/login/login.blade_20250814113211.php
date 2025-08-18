@include('includes.headerPublic')
<script src="{{ asset('data/resources/js/login/login.js') }}"></script>

<img style="width: 100%; height: 100%;"id="bg" src="{{asset('/images/recuperar_contrasena5.jpg')}}"></img>
<div class="contener">
    <div class="row  text-center justify-content-center">
        <div class="card shadow">
        <div class="card-body">
                <h3 class="mt-4" style="width: 20rem;">Iniciar Sesión</h3>
                <div class="form mx-5 my-4 ">
                    <form action="{{URL::to('/login')}}" method="POST" enctype= "multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                        <div class="form-group">
                            <label>Usuario</label>
                            <i class="fa fa-user-circle-o" aria-hidden="true"></i>
                            <input type="text" class="form-control" id="usuario" name="usuario" autocomplete="off" required>
                            <div class="valid-feedback">Válido</div>
                            <div class="invalid-feedback">Ingrese usuario</div>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <i class="fa fa-key" aria-hidden="true"></i>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" autocomplete="off" required>
                                <span class="input-group-addon"><i class="fa fa-eye input-group-addon mt-2" aria-hidden="true" onclick="mostrarContrasena()" id="show"></i></span>
                                <span class="input-group-addon"><i class="fa fa-eye-slash mt-2" aria-hidden="true" onclick="ocultarContrasena()" id="hide"></i></span>
                                <div class="valid-feedback">Válido</div>
                                <div class="invalid-feedback">Ingrese contraseña</div> 
                            </div>                          
                        </div>
                        <div class="form-group mt-5">
                            <button type="submit" class="btn gradient" id="inicioSesion">Iniciar Sesión</button>
                        </div>
                        <div class="mt-4">
                            <a href="{{ url('/recuperarPassword') }}">Recuperar Contraseña</a>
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
<script src="three.r134.min.js"></script>
<script src="vanta.net.min.js"></script>
<script>
VANTA.NET({
  el: "#your-element-selector",
  mouseControls: true,
  touchControls: true,
  gyroControls: false,
  minHeight: 200.00,
  minWidth: 200.00,
  scale: 1.00,
  scaleMobile: 1.00,
  color: 0xe5e5e5,
  backgroundColor: 0x120127,
  showDots: false
})
</script>