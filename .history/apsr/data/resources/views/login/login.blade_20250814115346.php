@include('includes.headerPublic')

<!-- Contenedor de partículas -->
<div id="particles-js" style="position: fixed; width: 100%; height: 100%; top: 0; left: 0; z-index: -1;"></div>

<!-- Fondo de la imagen -->
<img style="position:absolute; width:100%; height:100%; top:0; left:0; z-index:-2;" id="bg" src="{{asset('/images/recuperar_contrasena5.jpg')}}">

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

<!-- Scripts -->
<script src="{{ asset('data/resources/js/login/login.js') }}"></script>
<script src="{{ asset('data/resources/js/login/particles.js') }}"></script>
<script>
  var count_particles, stats, update;
  stats = new Stats;
  stats.setMode(0);
  stats.domElement.style.position = 'absolute';
  stats.domElement.style.left = '0px';
  stats.domElement.style.top = '0px';
  document.body.appendChild(stats.domElement);
  count_particles = document.querySelector('.js-count-particles');
  update = function() {
    stats.begin();
    stats.end();
    if (window.pJSDom[0].pJS.particles && window.pJSDom[0].pJS.particles.array) {
      count_particles.innerText = window.pJSDom[0].pJS.particles.array.length;
    }
    requestAnimationFrame(update);
  };
  requestAnimationFrame(update);
</script>

