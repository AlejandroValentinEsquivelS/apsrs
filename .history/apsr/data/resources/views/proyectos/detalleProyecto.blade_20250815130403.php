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
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle mr-2"></i> {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
</div>
@endif

<div class="container-fluid py-4">

    <!-- Proyecto Header -->
    <div class="project-header card shadow-sm p-4 mb-4 position-relative overflow-hidden">
        <div class="loading-line"></div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-circle">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div>
                    <h2 class="project-title"><?php echo ($consultarProyecto[0]->nombre); ?></h2>
                    <p class="project-desc"><?php echo ($consultarProyecto[0]->descripcion); ?></p>
                </div>
            </div>
            <a href="{{ route('detalle_Utilidad.mostrar',['id_proyecto' => $consultarProyecto[0]->id_proyecto]) }}"
               onclick="cargar();"
               class="btn btn-primary btn-lg d-flex align-items-center gap-2">
               <img src="{{asset('/images/ver-detalles.png')}}" class="btn-icon">
               Ver utilidad
            </a>
        </div>
    </div>

    <input type="hidden" id="id_proyecto" name="id_proyecto" value="{{$id_proyecto}}">

    <?php if ($consultarProyecto[0]->activo != 0) { ?>

    <!-- Líder del proyecto -->
    <div class="card table-card shadow-sm mb-4">
        <div class="loading-line"></div>
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-user-tie leader-icon"></i>
                <h5 class="card-title mb-0">Asignar líder de proyecto</h5>
            </div>
            <?php
                $valorLider = 0;
                if (count((array)$consultarDetalleLider) != 0) {
                    foreach ($consultarDetalleLider as $lider) {
                        if ($lider->activo != 0) { $valorLider += 1; }
                    }
                }
                if ($valorLider == 0) { ?>
                  <a data-toggle="modal" data-target="#agregarLider" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Agregar</a>
            <?php } ?>
        </div>

        <div class="card-body p-3">
            <div class="list-group">
                <?php
                if (count((array)$consultarDetalleLider) != 0) {
                    foreach ($consultarDetalleLider as $lider) { ?>
                        <div class="list-item d-flex justify-content-between align-items-center p-2 mb-2 shadow-sm rounded">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-leader">Líder</span>
                                <span class="employee-name"><?php echo ($lider->nombre); ?> <?php echo ($lider->ap_paterno); ?> <?php echo ($lider->ap_materno); ?></span>
                                <?php if ($lider->activo == 0) { ?>
                                    <span class="badge badge-danger">Deshabilitado</span>
                                <?php } ?>
                            </div>
                            <div>
                                <a id="<?php echo ($lider->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)" class="btn btn-outline-danger btn-sm">
                                    <i class="fa fa-minus-circle"></i>
                                </a>
                            </div>
                        </div>
                <?php }
                } else { ?>
                    <p class="text-muted text-center m-0">No hay líder asignado aún.</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Empleados del proyecto -->
    <div class="card table-card shadow-sm mb-4">
        <div class="loading-line"></div>
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-users employee-icon"></i>
                <h5 class="card-title mb-0">Asignar empleados</h5>
            </div>
            <a data-toggle="modal" data-target="#agregarEmpleado" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Agregar</a>
        </div>
        <div class="card-body p-3">
            <div class="list-group">
                <?php foreach ($consultarDetalleEmpleado as $info) {
                    if ($info->rol_empleado == "Empleado") { ?>
                        <div class="list-item d-flex justify-content-between align-items-center p-2 mb-2 shadow-sm rounded">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge badge-employee">Empleado</span>
                                <span class="employee-name"><?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?></span>
                                <?php if ($info->activo == 0) { ?>
                                    <span class="badge badge-danger">Deshabilitado</span>
                                <?php } ?>
                            </div>
                            <div>
                                <a id="<?php echo ($info->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)" class="btn btn-outline-danger btn-sm">
                                    <i class="fa fa-minus-circle"></i>
                                </a>
                            </div>
                        </div>
                <?php } } ?>
            </div>
        </div>
    </div>

    <?php } else { ?>
        <p class="text-danger">El cliente está deshabilitado</p>
    <?php } ?>

   <!-- Tarjeta Acceso a Utilidad -->
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm table-card mb-4 d-flex flex-row align-items-center p-4 gap-4">
            <div class="details-text flex-grow-1">
                <h5 class="card-title mb-2">Detalles del proyecto</h5>
                <p class="card-text mb-0">
                    Visualiza el costo por hora de cada trabajador, así como la utilidad o pérdida del proyecto.
                </p>
            </div>
            <div>
                <a href="{{ route('detalle_Utilidad.mostrar',['id_proyecto' => $consultarProyecto[0]->id_proyecto]) }}" 
                   onclick="cargar();" 
                   class="btn btn-primary btn-lg d-flex align-items-center gap-2">
                   <img src="{{asset('/images/ver-detalles.png')}}" class="btn-icon">
                   Ver detalles
                </a>
            </div>
        </div>
    </div>
</div>

    </div>
</div>

@include('includes.footer')

<style>
    .details-text h5 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.details-text p {
    font-size: 1rem;
    color: var(--text-secondary);
    margin-bottom: 0;
}

.table-card.d-flex {
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
}

.btn-icon { height: 22px; }

    /* --- Colores y gradientes --- */
    :root {
        --primary-color: #3B82F6;
        --primary-dark: #1E40AF;
        --primary-light: #60A5FA;
        --accent-purple: #7C3AED;
        --accent-red: #EF4444;
        --accent-blue: #3B82F6;
        --bg-card: #ffffff;
        --bg-hover: #F3F4F6;
        --border-color: #E5E7EB;
        --text-primary: #111827;
        --text-secondary: #6B7280;
        --text-muted: #9CA3AF;
        --radius: .5rem;
        --radius-lg: 1rem;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
        --shadow-lg: 0 10px 15px rgba(0,0,0,0.15);
        --transition: all 0.3s ease;
    }

    body {
        background: #F9FAFB;
    }

    .project-header {
        border-radius: var(--radius-lg);
        background: var(--bg-card);
        box-shadow: var(--shadow-md);
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .loading-line {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
        background-size: 200% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 1.5rem;
        box-shadow: var(--shadow-md);
    }

    .project-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .project-desc {
        font-size: 1rem;
        color: var(--text-secondary);
        margin: 0;
    }

    .btn-icon { height: 20px; }

    .table-card { border-radius: var(--radius-lg); position: relative; overflow: hidden; margin-bottom: 1.5rem; }
    .card-header { background: var(--bg-hover); border-bottom: 1px solid var(--border-color); border-radius: var(--radius-lg) var(--radius-lg) 0 0; }

    .list-item { transition: var(--transition); }
    .list-item:hover { background: var(--bg-hover); transform: translateX(4px); }

    .badge-leader { background: var(--accent-blue); color: #fff; font-size:.8rem; padding:.2rem .5rem; border-radius: var(--radius);}
    .badge-employee { background: var(--primary-color); color: #fff; font-size:.8rem; padding:.2rem .5rem; border-radius: var(--radius);}
</style>
