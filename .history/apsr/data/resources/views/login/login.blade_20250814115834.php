@include('includes.headerPublic')

<!-- Fondo animado con Vanta.Net -->
<!-- Fondo animado -->
<div id="vanta-bg" style="position: fixed; width: 100%; height: 100%; top: 0; left: 0; z-index: -2;"></div>

<!-- Imagen de fondo profesional -->
<img style="position: fixed; width: 100%; height: 100%; top: 0; left: 0; z-index: -3; object-fit: cover; opacity: 0.5;" 
     src="https://images.unsplash.com/photo-1601597117746-8e69a118f3c2?auto=format&fit=crop&w=1470&q=80" 
     alt="Fondo profesional">

<style>
    html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

</style>
<div class="contener">
    <div class="row text-center justify-content-center">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="mt-4" style="width: 20rem;">Iniciar Sesión</h3>
                <div class="form mx-5 my-4">
                    <form action="{{URL::to('/login')}}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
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
<!-- Three.js y Vanta.Net -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta/dist/vanta.net.min.js"></script>

<script>
  VANTA.NET({
    el: "#vanta-bg",
    mouseControls: true,
    touchControls: true,
    gyroControls: false,
    minHeight: 200.00,
    minWidth: 200.00,
    scale: 1.00,
    scaleMobile: 1.00,
    color: 0x5f3fff,       // Color principal de las líneas
    backgroundColor: 0x000000 // Fondo de la animación (negro para overlay)
  });
</script>
