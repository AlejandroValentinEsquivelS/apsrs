@include('includes.header')
<?php

  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');

  use SebastianBergmann\Environment\Console;

  $consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI."consultarProyecto/" . $id_proyecto)));
  $consultarDetalleLider = (json_decode(file_get_contents($baseAPSRAPI."consultarDetalleProyecto/" . $id_proyecto . "/Lider")));
  $consultarDetalleEmpleado = (json_decode(file_get_contents($baseAPSRAPI."consultarDetalleProyecto/" . $id_proyecto . "/Empleado")));
  $consultarEmpleados = (json_decode(file_get_contents($baseAPSRAPI."empleados")));
  $conEmpleados = (json_decode(file_get_contents($baseAPSRAPI."empleados")));
  $consultarDetalleProyecto = (json_decode(file_get_contents($baseAPSRAPI."detalleProyecto/" . $id_proyecto)));
  $valor = 0;
  $valorLider = 0;
  $i = 0;

  foreach ($consultarEmpleados as $empleado) {
      foreach ($consultarDetalleProyecto as $detalle) {
          if ($empleado->id_empleado == $detalle->id_empleado) {
              unset($consultarEmpleados[$i]);
          }
      }
      $i += 1;
  }

?>

@if(isset($mensaje))
<div class="alert alert-success alert-dismissible fade show" role="alert" style="
    background: linear-gradient(135deg, var(--accent-emerald), #059669) !important;
    color: white !important;
    border: none !important;
    border-radius: var(--radius-lg) !important;
    box-shadow: var(--shadow-md) !important;
    animation: slideInFromTop 0.5s ease-out;
">
    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
    {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: white !important; opacity: 0.8 !important;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="container-fluid" style="animation: slideInFromBottom 0.6s ease-out;">
  <!-- Header con mismo estilo de Empleados -->
  <div class="page-header" style="
      background: var(--bg-card);
      border-radius: var(--radius-lg);
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: var(--shadow-md);
      border: 1px solid var(--border-color);
      animation: slideInFromTop 0.8s ease-out;
      position: relative;
      overflow: hidden;
  ">
      <div style="
          position: absolute;
          top: 0; left: 0; right: 0;
          height: 4px;
          background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
      "></div>

      <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
              <div style="
                  background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
                  width: 60px; height: 60px;
                  border-radius: var(--radius-lg);
                  display: flex; align-items: center; justify-content: center;
                  margin-right: 1.5rem; box-shadow: var(--shadow-md);
                  animation: scaleIn 1s ease-out 0.3s both;
              ">
                  <i class="fas fa-project-diagram" style="color: white; font-size: 1.5rem;"></i>
              </div>
              <div>
                  <h2 style="
                      color: var(--text-primary); font-weight: 700; margin: 0; font-size: 1.8rem;
                      animation: slideInFromLeft 0.8s ease-out 0.4s both;
                  ">
                    Proyecto: <?php echo ($consultarProyecto[0]->nombre); ?>
                  </h2>
                  <p style="
                      color: var(--text-secondary); margin: 0; font-size: 1rem;
                      animation: slideInFromLeft 0.8s ease-out 0.5s both;
                  ">
                    Descripción: <?php echo ($consultarProyecto[0]->descripcion); ?>
                  </p>
              </div>
          </div>

          <div class="d-flex" style="gap: .5rem;">
              <a type="button"
                 class="btn btn-primary btn-lg"
                 href="{{ route('detalle_Utilidad.mostrar',['id_proyecto' => $consultarProyecto[0]->id_proyecto]) }}"
                 onclick="cargar();"
                 style="
                   background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                   border: none !important; padding: 0.875rem 1.25rem !important;
                   font-weight: 600 !important; border-radius: var(--radius) !important;
                   box-shadow: var(--shadow-md) !important; transition: var(--transition) !important;
                   animation: slideInFromRight 0.8s ease-out 0.6s both; display: inline-flex;
                   align-items: center; gap: 0.5rem;
                 "
                 onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                  <img src="{{asset('/images/ver-detalles.png')}}" style="height: 20px;">
                  Ver utilidad
              </a>
          </div>
      </div>
  </div>

  <input type="text" id="id_proyecto" name="id_proyecto" value="{{$id_proyecto}}" hidden>

  <?php if ($consultarProyecto[0]->activo != 0) { ?>

  <!-- Bloque: Líder del proyecto (mismo look & feel) -->
  <div class="table-card" style="
      background: var(--bg-card);
      border-radius: var(--radius-lg);
      padding: 1.5rem;
      box-shadow: var(--shadow-md);
      border: 1px solid var(--border-color);
      animation: slideInFromBottom 0.6s ease-out 0.1s both;
      position: relative; overflow: hidden; margin-bottom: 1.5rem;
  ">
      <div class="section-title d-flex align-items-center justify-content-between" style="margin-bottom: 1rem;">
          <div class="d-flex align-items-center" style="gap:.75rem;">
              <div style="
                background: var(--bg-hover); width: 44px; height: 44px;
                border-radius: var(--radius); display:flex; align-items:center; justify-content:center;
                box-shadow: var(--shadow-sm);
              ">
                <i class="fas fa-user-tie" style="color: var(--primary-color);"></i>
              </div>
              <h5 style="margin:0; color: var(--text-primary); font-weight: 700;">Asignar líder de proyecto</h5>
          </div>

          <?php
            $valorLider = 0;
            if (count((array)$consultarDetalleLider) != 0) {
                foreach ($consultarDetalleLider as $lider) {
                    if ($lider->activo != 0) { $valorLider += 1; }
                }
            }
            if ($valorLider == 0) { ?>
              <a title="Asignar Líder" type="button" class="btn btn-primary"
                 data-toggle="modal" data-target="#agregarLider"
                 style="
                    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                    border: none !important; font-weight:600; border-radius: var(--radius);
                    box-shadow: var(--shadow-sm); transition: var(--transition);
                 "
                 onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                 <i class="fas fa-plus"></i> Agregar
              </a>
          <?php } ?>
      </div>

      <div class="list-group">
          <?php
          if (count((array)$consultarDetalleLider) != 0) {
              foreach ($consultarDetalleLider as $lider) { ?>
                  <div class="list-row d-flex align-items-center justify-content-between" style="
                      padding: 0.875rem 1rem; border-radius: var(--radius);
                      transition: var(--transition); border: 1px solid var(--border-color);
                      margin-bottom: .625rem; background: transparent;
                  "
                  onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(4px)';"
                  onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">

                      <div class="d-flex align-items-center" style="gap:.75rem; flex-wrap: wrap;">
                          <span style="
                              background: var(--accent-blue); color: #fff; padding: .25rem .5rem;
                              border-radius: var(--radius); font-size: .8rem; font-weight: 600;
                          ">Líder</span>

                          <span style="color: var(--text-primary); font-weight:600;">
                            <?php echo ($lider->nombre); ?> <?php echo ($lider->ap_paterno); ?> <?php echo ($lider->ap_materno); ?>
                          </span>

                          <?php if ($lider->activo == 0) { ?>
                              <span style="color:#fff; background: var(--accent-red); padding:.2rem .5rem; border-radius: var(--radius); font-size:.75rem; font-weight:600;">
                                  Empleado deshabilitado
                              </span>
                          <?php } ?>
                      </div>

                      <div class="d-flex align-items-center" style="gap:.5rem;">
                          <a id="<?php echo ($lider->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)"
                             title="Eliminar"
                             style="
                               display:inline-flex; align-items:center; justify-content:center;
                               width:40px; height:40px; border-radius: var(--radius);
                               background: var(--bg-hover); border:1px solid var(--border-color);
                               color: red; transition: var(--transition); cursor:pointer;
                             "
                             onmouseover="this.style.transform='scale(1.05)';"
                             onmouseout="this.style.transform='scale(1)';">
                            <i class="fa fa-minus-circle" style="font-size: 18px;"></i>
                          </a>
                      </div>
                  </div>
              <?php }
          } else { ?>
              <div style="
                  padding: 1rem; border: 1px dashed var(--border-color);
                  border-radius: var(--radius); color: var(--text-muted); text-align:center;
              ">
                No hay líder asignado aún.
              </div>
          <?php } ?>
      </div>
  </div>

  <!-- Bloque: Empleados del proyecto (mismo look & feel que la tabla/filas de empleados) -->
  <div class="table-card" style="
      background: var(--bg-card);
      border-radius: var(--radius-lg);
      padding: 1.5rem;
      box-shadow: var(--shadow-md);
      border: 1px solid var(--border-color);
      animation: slideInFromBottom 0.6s ease-out 0.2s both;
      position: relative; overflow: hidden; margin-bottom: 1.5rem;
  ">
      <div class="d-flex align-items-center justify-content-between" style="margin-bottom: 1rem;">
          <div class="d-flex align-items-center" style="gap:.75rem;">
              <div style="
                background: var(--bg-hover); width: 44px; height: 44px;
                border-radius: var(--radius); display:flex; align-items:center; justify-content:center;
                box-shadow: var(--shadow-sm);
              ">
                <i class="fas fa-users" style="color: var(--primary-color);"></i>
              </div>
              <h5 style="margin:0; color: var(--text-primary); font-weight: 700;">Asignar empleados</h5>
          </div>

          <a title="Asignar Empleado" type="button" class="btn btn-primary"
             data-toggle="modal" data-target="#agregarEmpleado"
             style="
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                border: none !important; font-weight:600; border-radius: var(--radius);
                box-shadow: var(--shadow-sm); transition: var(--transition);
             "
             onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
             <i class="fas fa-plus"></i> Agregar
          </a>
      </div>

      <div class="list-group">
          <?php foreach ($consultarDetalleEmpleado as $info) {
              if ($info->rol_empleado == "Empleado") { ?>
                  <div class="list-row d-flex align-items-center justify-content-between" style="
                      padding: 0.875rem 1rem; border-radius: var(--radius);
                      transition: var(--transition); border: 1px solid var(--border-color);
                      margin-bottom: .625rem; background: transparent;
                      animation: slideInFromLeft 0.5s ease-out both;
                  "
                  onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(4px)';"
                  onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">

                      <div class="d-flex align-items-center" style="gap:.75rem; flex-wrap: wrap;">
                          <span style="
                              background: var(--bg-hover); color: var(--text-primary); padding: .25rem .5rem;
                              border-radius: var(--radius); font-size: .8rem; font-weight: 600;
                          ">Empleado</span>

                          <span style="color: var(--text-primary); font-weight:600;">
                            <?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?>
                          </span>

                          <?php if ($info->activo == 0) { ?>
                              <span style="color:#fff; background: var(--accent-red); padding:.2rem .5rem; border-radius: var(--radius); font-size:.75rem; font-weight:600;">
                                  Empleado deshabilitado
                              </span>
                          <?php } ?>
                      </div>

                      <div class="d-flex align-items-center" style="gap:.5rem;">
                          <a id="<?php echo ($info->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)"
                             title="Eliminar"
                             style="
                               display:inline-flex; align-items:center; justify-content:center;
                               width:40px; height:40px; border-radius: var(--radius);
                               background: var(--bg-hover); border:1px solid var(--border-color);
                               color: red; transition: var(--transition); cursor:pointer;
                             "
                             onmouseover="this.style.transform='scale(1.05)';"
                             onmouseout="this.style.transform='scale(1)';">
                            <i class="fa fa-minus-circle" style="font-size: 18px;"></i>
                          </a>
                      </div>
                  </div>
          <?php } } ?>
      </div>
  </div>

  <?php } else { ?>
      <label style="color: red;">El cliente esta deshabilitado</label>
  <?php } ?>

  <!-- Tarjeta Acceso a Utilidad (mismo estilo de tarjetas) -->
  <div class="row">
    <div class="col-md-6">
      <center>
        <div class="table-card" style="
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 0;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            animation: slideInFromBottom 0.6s ease-out 0.3s both;
            position: relative; overflow: hidden;
            width: 22rem; text-align:left;
        ">
          <img class="card-img-top" src="{{asset('/images/utilidad.jpg')}}" alt="Card image cap" style="border-radius: var(--radius-lg) var(--radius-lg) 0 0;">
          <div class="card-body" style="padding:1.25rem;">
            <h5 class="card-title" style="color: var(--text-primary); font-weight:700;">Detalles</h5>
            <p class="card-text" style="color: var(--text-secondary);">
              Podrá visualizar el costo por hora invertido por cada trabajador, además de la utilidad o pérdida del proyecto.
            </p>
            <a title="ver Detalle" type="button"
               href="{{ route('detalle_Utilidad.mostrar',['id_proyecto' => $consultarProyecto[0]->id_proyecto]) }}"
               onclick="cargar();"
               style="
                 display:inline-flex; align-items:center; gap:.5rem;
                 background: var(--accent-purple); color:#fff; padding:.5rem .875rem;
                 border-radius: var(--radius); text-decoration:none; font-weight:600;
                 transition: var(--transition); box-shadow: var(--shadow-sm);
               "
               onmouseover="this.style.background='#7c3aed'; this.style.transform='translateY(-1px)'; this.style.boxShadow='var(--shadow-md)';"
               onmouseout="this.style.background='var(--accent-purple)'; this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
              <img src="{{asset('/images/ver-detalles.png')}}" style="height: 18px;">
              Ver detalles del proyecto
            </a>
          </div>
        </div>
      </center>
    </div>
  </div>
</div>

<!-- Modales (SIN cambios de lógica, sólo visual) -->
<div class="modal fade" id="agregarLider" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content" style="
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        ">
            <div class="modal-header" style="
                background: var(--bg-hover);
                border-bottom: 1px solid var(--border-color);
                border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            ">
                <h5 class="modal-title" id="agregarLiderTitle" style="
                    color: var(--text-primary); font-weight: 600; display:flex; align-items:center; gap:.5rem;
                ">
                    <i class="fas fa-user-tie" style="color: var(--primary-color);"></i> Agregar Líder de Proyecto
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: var(--text-primary);">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="background: var(--bg-card); color: var(--text-primary); padding: 1.25rem;">
                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="rol_empleado" name="rol_empleado" required value="Líder">
                    </div>
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    </div>
                    <div class="form-group">
                        <label for="id_empleado" style="font-weight:600;">Nombre del empleado:</label>
                        <select id="id_empleado" name="id_empleado" class="form-control">
                            <?php
                            foreach ($conEmpleados as $combo) {
                                if ($combo->activo == 1) { ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>"><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>
                            <?php }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                        <button type="submit" id="btnLider" class="btn btn-primary" onclick="modalLider();" style="
                            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important; border: none;
                        ">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="agregarEmpleado" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content" style="
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        ">
            <div class="modal-header" style="
                background: var(--bg-hover);
                border-bottom: 1px solid var(--border-color);
                border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            ">
                <h5 class="modal-title" id="agregarEmpleadoTitle" style="
                    color: var(--text-primary); font-weight: 600; display:flex; align-items:center; gap:.5rem;
                ">
                    <i class="fas fa-user-plus" style="color: var(--primary-color);"></i> Agregar Empleado al Proyecto
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: var(--text-primary);">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="background: var(--bg-card); color: var(--text-primary); padding: 1.25rem;">
                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="rol_empleado" name="rol_empleado" required value="Empleado">
                    </div>
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    </div>
                    <div class="form-group">
                        <label for="id_empleado" style="font-weight:600;">Nombre del empleado:</label>
                        <select id="id_empleado" name="id_empleado" class="form-control">
                            <?php
                            foreach ($consultarEmpleados as $combo) {
                                if ($combo->activo == 1) { ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>"><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>
                            <?php }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                        <button type="submit" class="btn btn-primary" id="btnEmpleado" onclick="modalEmpleado();" style="
                            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important; border: none;
                        ">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    function modalEmpleado() {
        $('#agregarEmpleado').modal('hide');
        $('#loading').modal('show');
        setTimeout(function() {
            $('#loading').modal('hide');
        }, 60000);
    }

    function modalLider() {
        $('#agregarLider').modal('hide');
        $('#loading').modal('show');
        setTimeout(function() {
            $('#loading').modal('hide');
        }, 60000);
    }

    function eliminarDetalleProyecto($id){
        var $id_proyecto = document.getElementById('id_proyecto').value;
        Swal.fire({
                title: 'Confirmación',
                text: "¿Desea eliminar este empleado del proyecto?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "{{ url('/eliminarDetalle/id/proyecto') }}".replace("id", $id).replace("proyecto", $id_proyecto);
                } else {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "/apsr/detalleProyecto/" + $id_proyecto;
                }
            })
    }
</script>

<!-- Librerías (mismas que ya usas) -->
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

<style>
  /* Reuso de estilos y animaciones de la página de Empleados */

  .page-header::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 100%;
      background: linear-gradient(135deg, rgba(59, 130, 246, 0.02), rgba(147, 51, 234, 0.02));
      pointer-events: none;
  }

  .table-card {
      position: relative;
      overflow: hidden;
  }

  /* Línea animada “cargando” en la parte superior de cada card */
  .table-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
      background-size: 200% 100%;
      animation: shimmer 3s infinite;
  }

  @keyframes shimmer {
      0% { background-position: -200% center; }
      100% { background-position: 200% center; }
  }

  @keyframes slideInFromTop {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
  }

  @keyframes slideInFromBottom {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
  }

  @keyframes slideInFromLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
  }

  @keyframes slideInFromRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
  }

  @keyframes scaleIn {
      from { opacity: 0; transform: scale(0.8); }
      to { opacity: 1; transform: scale(1); }
  }

  /* Modales */
  .modal-content { animation: slideInFromTop 0.3s ease-out; }
  .modal-backdrop { background-color: rgba(0, 0, 0, 0.7); }

  /* Hover utilitarios */
  .action-btn:hover, .detail-btn:hover { text-decoration: none !important; }

  /* Scrollbar para listas si se hace overflow */
  .list-group::-webkit-scrollbar { height: 8px; width: 8px; }
  .list-group::-webkit-scrollbar-track { background: var(--bg-hover); border-radius: var(--radius); }
  .list-group::-webkit-scrollbar-thumb { background: var(--border-light); border-radius: var(--radius); }
  .list-group::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

  /* Responsive */
  @media (max-width: 768px) {
      .page-header { padding: 1.5rem !important; }
      .page-header .d-flex { flex-direction: column !important; gap: 1rem; }
  }
</style>
