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
    <!-- Header de la página -->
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
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
        "></div>
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center mb-3 mb-md-0">
                <div style="
                    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
                    width: 60px;
                    height: 60px;
                    border-radius: var(--radius-lg);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 1.5rem;
                    box-shadow: var(--shadow-md);
                    animation: scaleIn 1s ease-out 0.3s both;
                ">
                    <i class="fas fa-users-cog" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h2 style="
                        color: var(--text-primary);
                        font-weight: 700;
                        margin: 0;
                        font-size: 1.8rem;
                        animation: slideInFromLeft 0.8s ease-out 0.4s both;
                    ">Asignación de Equipo</h2>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0.25rem 0 0 0;
                        font-size: 1rem;
                        animation: slideInFromLeft 0.8s ease-out 0.5s both;
                    ">
                        <strong>Proyecto:</strong> <span id="proyecto"><?php echo ($consultarProyecto[0]->nombre); ?></span>
                    </p>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0.25rem 0 0 0;
                        font-size: 0.9rem;
                        animation: slideInFromLeft 0.8s ease-out 0.6s both;
                    ">
                        <strong>Descripción:</strong> <?php echo ($consultarProyecto[0]->descripcion); ?>
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tarea.mostrar', $id_proyecto)}}" 
                   class="btn btn-primary btn-lg" 
                   onclick="cargar();"
                   style="
                       background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                       border: none !important;
                       padding: 0.875rem 1.5rem !important;
                       font-weight: 600 !important;
                       border-radius: var(--radius) !important;
                       box-shadow: var(--shadow-md) !important;
                       transition: var(--transition) !important;
                       animation: slideInFromRight 0.8s ease-out 0.6s both;
                       display: flex;
                       align-items: center;
                       gap: 0.5rem;
                   "
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <i class="fas fa-tasks"></i>
                    Ver Tareas
                </a>
                <a href="{{ route('detalle_Utilidad.mostrar', $id_proyecto)}}" 
                   class="btn btn-success btn-lg" 
                   onclick="cargar();"
                   style="
                       background: linear-gradient(135deg, #059669, #047857) !important;
                       border: none !important;
                       padding: 0.875rem 1.5rem !important;
                       font-weight: 600 !important;
                       border-radius: var(--radius) !important;
                       box-shadow: var(--shadow-md) !important;
                       transition: var(--transition) !important;
                       animation: slideInFromRight 0.8s ease-out 0.7s both;
                       display: flex;
                       align-items: center;
                       gap: 0.5rem;
                   "
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <i class="fas fa-chart-line"></i>
                    Ver Utilidad
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="row">
        <div class="col-md-6">
            <div class="card-container" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromLeft 0.8s ease-out 0.3s both;
                margin-bottom: 2rem;
                height: 100%;
            ">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin: 0;
                    ">
                        <i class="fas fa-user-shield mr-2"></i> Líder del Proyecto
                    </h3>
                    <?php if ($consultarProyecto[0]->activo != 0 && $valorLider == 0): ?>
                        <a title="Asignar Líder" 
                           type="button" 
                           class="btn btn-outline-primary" 
                           data-toggle="modal" 
                           data-target="#agregarLider"
                           style="
                               border-radius: var(--radius);
                               padding: 0.5rem 1rem;
                               display: flex;
                               align-items: center;
                               gap: 0.5rem;
                           ">
                            <i class="fas fa-plus"></i> Asignar
                        </a>
                    <?php endif; ?>
                </div>

                <?php if ($consultarProyecto[0]->activo != 0): ?>
                    <div class="team-list">
                        <?php if (count((array)$consultarDetalleLider) != 0): ?>
                            <?php foreach ($consultarDetalleLider as $lider): ?>
                                <div class="team-member" style="
                                    background: var(--bg-hover);
                                    border-radius: var(--radius);
                                    padding: 1rem;
                                    margin-bottom: 1rem;
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                    transition: var(--transition);
                                    border-left: 4px solid var(--primary-color);
                                ">
                                    <div>
                                        <h5 style="
                                            color: var(--text-primary);
                                            margin: 0;
                                            font-weight: 600;
                                        ">
                                            <?php echo ($lider->nombre); ?> <?php echo ($lider->ap_paterno); ?> <?php echo ($lider->ap_materno); ?>
                                        </h5>
                                        <span style="
                                            background: var(--primary-color);
                                            color: white;
                                            padding: 0.25rem 0.75rem;
                                            border-radius: var(--radius);
                                            font-size: 0.75rem;
                                            font-weight: 500;
                                        ">
                                            Líder del Proyecto
                                        </span>
                                        <?php if ($lider->activo == 0): ?>
                                            <div style="margin-top: 0.5rem;">
                                                <span style="
                                                    background: var(--accent-red);
                                                    color: white;
                                                    padding: 0.25rem 0.75rem;
                                                    border-radius: var(--radius);
                                                    font-size: 0.75rem;
                                                    font-weight: 500;
                                                ">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> Empleado deshabilitado
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <a id="<?php echo ($lider->id_detalle_proyecto); ?>" 
                                       onclick="eliminarDetalleProyecto(this.id)"
                                       style="
                                           color: var(--accent-red);
                                           cursor: pointer;
                                           font-size: 1.25rem;
                                           transition: var(--transition);
                                       "
                                       onmouseover="this.style.transform='scale(1.2)';"
                                       onmouseout="this.style.transform='scale(1)';">
                                        <i class="fas fa-times-circle"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state" style="
                                background: var(--bg-hover);
                                border-radius: var(--radius);
                                padding: 2rem;
                                text-align: center;
                                color: var(--text-secondary);
                            ">
                                <i class="fas fa-user-slash" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                                <p style="margin: 0;">No hay líder asignado a este proyecto</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger" style="
                        background: var(--accent-red);
                        color: white;
                        border: none;
                        border-radius: var(--radius);
                    ">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Este proyecto está deshabilitado
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-container" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromRight 0.8s ease-out 0.3s both;
                margin-bottom: 2rem;
                height: 100%;
            ">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin: 0;
                    ">
                        <i class="fas fa-users mr-2"></i> Equipo de Trabajo
                    </h3>
                    <?php if ($consultarProyecto[0]->activo != 0): ?>
                        <a title="Asignar Empleado" 
                           type="button" 
                           class="btn btn-outline-primary" 
                           data-toggle="modal" 
                           data-target="#agregarEmpleado"
                           style="
                               border-radius: var(--radius);
                               padding: 0.5rem 1rem;
                               display: flex;
                               align-items: center;
                               gap: 0.5rem;
                           ">
                            <i class="fas fa-plus"></i> Asignar
                        </a>
                    <?php endif; ?>
                </div>

                <?php if ($consultarProyecto[0]->activo != 0): ?>
                    <div class="team-list">
                        <?php if (count((array)$consultarDetalleEmpleado) > 0): ?>
                            <?php foreach ($consultarDetalleEmpleado as $info): ?>
                                <?php if ($info->rol_empleado == "Empleado"): ?>
                                    <div class="team-member" style="
                                        background: var(--bg-hover);
                                        border-radius: var(--radius);
                                        padding: 1rem;
                                        margin-bottom: 1rem;
                                        display: flex;
                                        justify-content: space-between;
                                        align-items: center;
                                        transition: var(--transition);
                                        border-left: 4px solid var(--accent-teal);
                                    ">
                                        <div>
                                            <h5 style="
                                                color: var(--text-primary);
                                                margin: 0;
                                                font-weight: 600;
                                            ">
                                                <?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?>
                                            </h5>
                                            <span style="
                                                background: var(--accent-teal);
                                                color: white;
                                                padding: 0.25rem 0.75rem;
                                                border-radius: var(--radius);
                                                font-size: 0.75rem;
                                                font-weight: 500;
                                            ">
                                                Miembro del Equipo
                                            </span>
                                            <?php if ($info->activo == 0): ?>
                                                <div style="margin-top: 0.5rem;">
                                                    <span style="
                                                        background: var(--accent-red);
                                                        color: white;
                                                        padding: 0.25rem 0.75rem;
                                                        border-radius: var(--radius);
                                                        font-size: 0.75rem;
                                                        font-weight: 500;
                                                    ">
                                                        <i class="fas fa-exclamation-circle mr-1"></i> Empleado deshabilitado
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <a id="<?php echo ($info->id_detalle_proyecto); ?>" 
                                           onclick="eliminarDetalleProyecto(this.id)"
                                           style="
                                               color: var(--accent-red);
                                               cursor: pointer;
                                               font-size: 1.25rem;
                                               transition: var(--transition);
                                           "
                                           onmouseover="this.style.transform='scale(1.2)';"
                                           onmouseout="this.style.transform='scale(1)';">
                                            <i class="fas fa-times-circle"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state" style="
                                background: var(--bg-hover);
                                border-radius: var(--radius);
                                padding: 2rem;
                                text-align: center;
                                color: var(--text-secondary);
                            ">
                                <i class="fas fa-user-friends" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                                <p style="margin: 0;">No hay empleados asignados a este proyecto</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger" style="
                        background: var(--accent-red);
                        color: white;
                        border: none;
                        border-radius: var(--radius);
                    ">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Este proyecto está deshabilitado
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Agregar Líder -->
<div class="modal fade" id="agregarLider" tabindex="-1" role="dialog" aria-labelledby="agregarLiderTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: none;
            box-shadow: var(--shadow-xl);
        ">
            <div class="modal-header" style="
                border-bottom: 1px solid var(--border-color);
                padding: 1.5rem;
            ">
                <h5 class="modal-title" style="
                    color: var(--text-primary);
                    font-weight: 600;
                ">
                    <i class="fas fa-user-shield mr-2"></i> Asignar Líder de Proyecto
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: var(--text-secondary);">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}
                    <input type="hidden" class="form-control" id="rol_empleado" name="rol_empleado" required value="Líder">
                    <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    
                    <div class="form-group">
                        <label for="id_empleado" style="
                            color: var(--text-primary);
                            font-weight: 500;
                            margin-bottom: 0.5rem;
                        ">Seleccionar Líder:</label>
                        <select id="id_empleado" name="id_empleado" class="form-control" style="
                            background: var(--bg-card);
                            border: 1px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem 1rem;
                        ">
                            <?php foreach ($conEmpleados as $combo): ?>
                                <?php if ($combo->activo == 1): ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>">
                                        <?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="modal-footer" style="
                        border-top: 1px solid var(--border-color);
                        padding: 1.5rem 0 0 0;
                        margin-top: 1.5rem;
                    ">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="
                            background: var(--bg-hover);
                            border: none;
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem 1.5rem;
                            font-weight: 500;
                        ">
                            Cancelar
                        </button>
                        <button type="submit" id="btnLider" class="btn btn-primary" onclick="modalLider();" style="
                            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                            border: none;
                            color: white;
                            border-radius: var(--radius);
                            padding: 0.75rem 1.5rem;
                            font-weight: 500;
                        ">
                            <i class="fas fa-save mr-2"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Agregar Empleado -->
<div class="modal fade" id="agregarEmpleado" tabindex="-1" role="dialog" aria-labelledby="agregarEmpleadoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: none;
            box-shadow: var(--shadow-xl);
        ">
            <div class="modal-header" style="
                border-bottom: 1px solid var(--border-color);
                padding: 1.5rem;
            ">
                <h5 class="modal-title" style="
                    color: var(--text-primary);
                    font-weight: 600;
                ">
                    <i class="fas fa-user-plus mr-2"></i> Asignar Empleado al Proyecto
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: var(--text-secondary);">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}
                    <input type="hidden" class="form-control" id="rol_empleado" name="rol_empleado" required value="Empleado">
                    <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    
                    <div class="form-group">
                        <label for="id_empleado" style="
                            color: var(--text-primary);
                            font-weight: 500;
                            margin-bottom: 0.5rem;
                        ">Seleccionar Empleado:</label>
                        <select id="id_empleado" name="id_empleado" class="form-control" style="
                            background: var(--bg-card);
                            border: 1px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem 1rem;
                        ">
                            <?php foreach ($consultarEmpleados as $combo): ?>
                                <?php if ($combo->activo == 1): ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>">
                                        <?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="modal-footer" style="
                        border-top: 1px solid var(--border-color);
                        padding: 1.5rem 0 0 0;
                        margin-top: 1.5rem;
                    ">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="
                            background: var(--bg-hover);
                            border: none;
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem 1.5rem;
                            font-weight: 500;
                        ">
                            Cancelar
                        </button>
                        <button type="submit" id="btnEmpleado" class="btn btn-primary" onclick="modalEmpleado();" style="
                            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                            border: none;
                            color: white;
                            border-radius: var(--radius);
                            padding: 0.75rem 1.5rem;
                            font-weight: 500;
                        ">
                            <i class="fas fa-save mr-2"></i> Guardar
                        </button>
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
            cancelButtonText: 'Cancelar',
            customClass: {
                container: 'swal-container',
                popup: 'swal-popup',
                header: 'swal-header',
                title: 'swal-title',
                closeButton: 'swal-close',
                icon: 'swal-icon',
                content: 'swal-content',
                actions: 'swal-actions',
                confirmButton: 'swal-confirm',
                cancelButton: 'swal-cancel'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $('#content').html('<div class="loading" style="background: var(--bg-card); display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 400px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); border: 1px solid var(--border-color);"><div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"><span class="sr-only">Cargando...</span></div><br/><span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem;">Un momento, por favor...</span></div>');
                window.location.href = "{{ url('/eliminarDetalle/id/proyecto') }}".replace("id", $id).replace("proyecto", $id_proyecto);
            } else {
                $('#content').html('<div class="loading" style="background: var(--bg-card); display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 400px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); border: 1px solid var(--border-color);"><div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"><span class="sr-only">Cargando...</span></div><br/><span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem;">Un momento, por favor...</span></div>');
                window.location.href = "/apsr/detalleProyecto/" + $id_proyecto;
            }
        })
    }

    function cargar() {
        $('#content').html(`
            <div class="loading" style="
                color: var(--text-primary);
                background: var(--bg-card);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-height: 400px;
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
            ">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="sr-only">Cargando...</span>
                </div>
                <br/>
                <span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem;">Un momento, por favor...</span>
            </div>
        `);
    }
</script>

<style>
    /* Estilos adicionales para mejorar la integración */
    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.02), rgba(147, 51, 234, 0.02));
        pointer-events: none;
    }

    .card-container {
        position: relative;
        overflow: hidden;
    }

    .card-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
        background-size: 200% 100%;
        animation: shimmer 3s infinite;
    }

    .team-member:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    @keyframes slideInFromTop {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInFromBottom {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInFromLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInFromRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Mejoras para SweetAlert */
    .swal-container {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .swal-popup {
        background: var(--bg-card) !important;
        border-radius: var(--radius-lg) !important;
        box-shadow: var(--shadow-xl) !important;
        border: 1px solid var(--border-color) !important;
    }

    .swal-title {
        color: var(--text-primary) !important;
        font-weight: 600 !important;
    }

    .swal-content {
        color: var(--text-secondary) !important;
    }

    .swal-confirm {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
        border: none !important;
        border-radius: var(--radius) !important;
        padding: 0.5rem 1.5rem !important;
    }

    .swal-cancel {
        background: var(--bg-hover) !important;
        border: none !important;
        color: var(--text-primary) !important;
        border-radius: var(--radius) !important;
        padding: 0.5rem 1.5rem !important;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem !important;
        }
        
        .page-header .d-flex {
            flex-direction: column !important;
            gap: 1rem;
        }
        
        .card-container {
            padding: 1rem !important;
        }

        .page-header .d-flex.align-items-center.justify-content-between {
            align-items: stretch !important;
        }
    }

    /* Mejoras para la experiencia de usuario */
    .btn, .action-btn {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    /* Efectos de transición suaves */
    * {
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    /* Mejoras para la visualización en pantallas pequeñas */
    @media (max-width: 576px) {
        .page-header h2 {
            font-size: 1.5rem !important;
        }
        
        .page-header p {
            font-size: 0.875rem !important;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem !important;
            font-size: 0.9rem !important;
        }
    }

    /* Mejoras para el contraste en modo oscuro */
    @media (prefers-color-scheme: dark) {
        .card-container::before {
            background: linear-gradient(90deg, #3B82F6, #60A5FA, #93C5FD);
        }
        
        .page-header > div:first-child {
            background: linear-gradient(90deg, #2563EB, #3B82F6, #60A5FA);
        }
    }
</style>

</body>
</html>