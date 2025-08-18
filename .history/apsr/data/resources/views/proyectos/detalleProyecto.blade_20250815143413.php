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
    background: linear-gradient(135deg, #10B981, #059669) !important;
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
            background: linear-gradient(90deg, #3B82F6, #60A5FA, #93C5FD);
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
                    ">Gestión de Equipo</h2>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0.25rem 0 0 0;
                        font-size: 1rem;
                        animation: slideInFromLeft 0.8s ease-out 0.5s both;
                    ">
                        <strong>Proyecto:</strong> <span><?php echo ($consultarProyecto[0]->nombre); ?></span>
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
        </div>
    </div>

    <input type="text" id="id_proyecto" name="id_proyecto" value="{{$id_proyecto}}" hidden>
    
    <div class="row">
        <!-- Panel de Gestión de Equipo -->
        <div class="col-lg-8 col-md-12">
            <div class="team-management-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromLeft 0.8s ease-out 0.3s both;
                margin-bottom: 2rem;
            ">
                <?php if ($consultarProyecto[0]->activo != 0) { ?>
                    <!-- Sección de Líderes -->
                    <div class="leader-section" style="
                        margin-bottom: 3rem;
                        padding-bottom: 2rem;
                        border-bottom: 2px solid var(--border-color);
                    ">
                        <div class="section-header" style="
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            margin-bottom: 1.5rem;
                        ">
                            <div class="d-flex align-items-center">
                                <div style="
                                    background: linear-gradient(135deg, #DC2626, #EF4444);
                                    width: 48px;
                                    height: 48px;
                                    border-radius: var(--radius-lg);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin-right: 1rem;
                                    box-shadow: var(--shadow-sm);
                                ">
                                    <i class="fas fa-crown" style="color: white; font-size: 1.2rem;"></i>
                                </div>
                                <h4 style="
                                    color: var(--text-primary);
                                    font-weight: 600;
                                    margin: 0;
                                    font-size: 1.3rem;
                                ">Líder de Proyecto</h4>
                            </div>
                            <?php 
                            // Verificar si hay líderes activos
                            $tienelidersActivos = false;
                            if (count((array)$consultarDetalleLider) > 0) {
                                foreach ($consultarDetalleLider as $lider) {
                                    if ($lider->activo != 0) {
                                        $tienelidersActivos = true;
                                        break;
                                    }
                                }
                            }
                            
                            // Solo mostrar el botón si no hay líderes activos
                            if (!$tienelidersActivos) { ?>
                                <button type="button" 
                                        class="btn btn-primary btn-modern" 
                                        data-toggle="modal" 
                                        data-target="#agregarLider"
                                        style="
                                            background: linear-gradient(135deg, #DC2626, #EF4444) !important;
                                            border: none !important;
                                            padding: 0.75rem 1.5rem !important;
                                            font-weight: 600 !important;
                                            border-radius: var(--radius) !important;
                                            box-shadow: var(--shadow-md) !important;
                                            transition: var(--transition) !important;
                                            display: flex;
                                            align-items: center;
                                            gap: 0.5rem;
                                        ">
                                    <i class="fas fa-plus"></i>
                                    Asignar Líder
                                </button>
                            <?php } ?>
                        </div>
                        
                        <div class="team-members">
                            <?php
                            if (count((array)$consultarDetalleLider) != 0) {
                                foreach ($consultarDetalleLider as $lider) { ?>
                                    <div class="member-card leader-card" style="
                                        background: var(--bg-hover);
                                        border: 2px solid <?php echo ($lider->activo != 0) ? '#DC2626' : '#EF4444'; ?>;
                                        border-radius: var(--radius-lg);
                                        padding: 1.5rem;
                                        margin-bottom: 1rem;
                                        transition: var(--transition);
                                        animation: slideInFromLeft 0.5s ease-out both;
                                        position: relative;
                                        overflow: hidden;
                                    " onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='var(--shadow-lg)';"
                                    onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='var(--shadow-md)';">
                                        
                                        <div style="
                                            position: absolute;
                                            top: 0;
                                            left: 0;
                                            width: 4px;
                                            height: 100%;
                                            background: linear-gradient(135deg, #DC2626, #EF4444);
                                        "></div>
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div style="
                                                    background: linear-gradient(135deg, #DC2626, #EF4444);
                                                    width: 40px;
                                                    height: 40px;
                                                    border-radius: 50%;
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: center;
                                                    margin-right: 1rem;
                                                    box-shadow: var(--shadow-sm);
                                                ">
                                                    <i class="fas fa-user" style="color: white; font-size: 1rem;"></i>
                                                </div>
                                                <div>
                                                    <h6 style="
                                                        color: var(--text-primary);
                                                        font-weight: 600;
                                                        margin: 0;
                                                        font-size: 1.1rem;
                                                    "><?php echo ($lider->nombre); ?> <?php echo ($lider->ap_paterno); ?> <?php echo ($lider->ap_materno); ?></h6>
                                                    <?php if ($lider->activo == 0) { ?>
                                                        <span style="
                                                            background: var(--accent-red);
                                                            color: white;
                                                            padding: 0.25rem 0.5rem;
                                                            border-radius: var(--radius);
                                                            font-size: 0.75rem;
                                                            font-weight: 500;
                                                            margin-top: 0.25rem;
                                                            display: inline-block;
                                                            animation: pulse 2s infinite;
                                                        ">Empleado Deshabilitado</span>
                                                    <?php } else { ?>
                                                        <span style="
                                                            background: #10B981;
                                                            color: white;
                                                            padding: 0.25rem 0.5rem;
                                                            border-radius: var(--radius);
                                                            font-size: 0.75rem;
                                                            font-weight: 500;
                                                            margin-top: 0.25rem;
                                                            display: inline-block;
                                                        ">Líder Activo</span>
                                                        <?php $valorLider += 1; ?>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <button class="btn btn-danger btn-sm remove-member" 
                                                    id="<?php echo ($lider->id_detalle_proyecto); ?>" 
                                                    onclick="eliminarDetalleProyecto(this.id)"
                                                    title="Remover del proyecto"
                                                    style="
                                                        border-radius: 50% !important;
                                                        width: 36px;
                                                        height: 36px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        transition: var(--transition) !important;
                                                    ">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php }
                            } else { ?>
                                <div class="empty-state" style="
                                    text-align: center;
                                    padding: 3rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <i class="fas fa-user-plus" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                    <p style="font-size: 1.1rem; margin: 0;">No hay líderes asignados al proyecto</p>
                                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">Asigna un líder para comenzar la gestión del equipo</p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Sección de Empleados -->
                    <div class="employee-section">
                        <div class="section-header" style="
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            margin-bottom: 1.5rem;
                        ">
                            <div class="d-flex align-items-center">
                                <div style="
                                    background: linear-gradient(135deg, var(--accent-blue), #2563EB);
                                    width: 48px;
                                    height: 48px;
                                    border-radius: var(--radius-lg);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin-right: 1rem;
                                    box-shadow: var(--shadow-sm);
                                ">
                                    <i class="fas fa-users" style="color: white; font-size: 1.2rem;"></i>
                                </div>
                                <h4 style="
                                    color: var(--text-primary);
                                    font-weight: 600;
                                    margin: 0;
                                    font-size: 1.3rem;
                                ">Empleados del Proyecto</h4>
                            </div>
                            <button type="button" 
                                    class="btn btn-primary btn-modern" 
                                    data-toggle="modal" 
                                    data-target="#agregarEmpleado"
                                    style="
                                        background: linear-gradient(135deg, var(--accent-blue), #2563EB) !important;
                                        border: none !important;
                                        padding: 0.75rem 1.5rem !important;
                                        font-weight: 600 !important;
                                        border-radius: var(--radius) !important;
                                        box-shadow: var(--shadow-md) !important;
                                        transition: var(--transition) !important;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                <i class="fas fa-plus"></i>
                                Agregar Empleado
                            </button>
                        </div>
                        
                        <div class="team-members">
                            <?php
                            $hasEmployees = false;
                            foreach ($consultarDetalleEmpleado as $info) {
                                if ($info->rol_empleado == "Empleado") {
                                    $hasEmployees = true; ?>
                                    <div class="member-card employee-card" style="
                                        background: var(--bg-hover);
                                        border: 2px solid <?php echo ($info->activo != 0) ? 'var(--accent-blue)' : '#EF4444'; ?>;
                                        border-radius: var(--radius-lg);
                                        padding: 1.5rem;
                                        margin-bottom: 1rem;
                                        transition: var(--transition);
                                        animation: slideInFromRight 0.5s ease-out both;
                                        position: relative;
                                        overflow: hidden;
                                    " onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='var(--shadow-lg)';"
                                    onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='var(--shadow-md)';">
                                        
                                        <div style="
                                            position: absolute;
                                            top: 0;
                                            left: 0;
                                            width: 4px;
                                            height: 100%;
                                            background: linear-gradient(135deg, var(--accent-blue), #2563EB);
                                        "></div>
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div style="
                                                    background: linear-gradient(135deg, var(--accent-blue), #2563EB);
                                                    width: 40px;
                                                    height: 40px;
                                                    border-radius: 50%;
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: center;
                                                    margin-right: 1rem;
                                                    box-shadow: var(--shadow-sm);
                                                ">
                                                    <i class="fas fa-user" style="color: white; font-size: 1rem;"></i>
                                                </div>
                                                <div>
                                                    <h6 style="
                                                        color: var(--text-primary);
                                                        font-weight: 600;
                                                        margin: 0;
                                                        font-size: 1.1rem;
                                                    "><?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?></h6>
                                                    <?php if ($info->activo == 0) { ?>
                                                        <span style="
                                                            background: var(--accent-red);
                                                            color: white;
                                                            padding: 0.25rem 0.5rem;
                                                            border-radius: var(--radius);
                                                            font-size: 0.75rem;
                                                            font-weight: 500;
                                                            margin-top: 0.25rem;
                                                            display: inline-block;
                                                            animation: pulse 2s infinite;
                                                        ">Empleado Deshabilitado</span>
                                                    <?php } else { ?>
                                                        <span style="
                                                            background: #10B981;
                                                            color: white;
                                                            padding: 0.25rem 0.5rem;
                                                            border-radius: var(--radius);
                                                            font-size: 0.75rem;
                                                            font-weight: 500;
                                                            margin-top: 0.25rem;
                                                            display: inline-block;
                                                        ">Empleado Activo</span>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <button class="btn btn-danger btn-sm remove-member" 
                                                    id="<?php echo ($info->id_detalle_proyecto); ?>" 
                                                    onclick="eliminarDetalleProyecto(this.id)"
                                                    title="Remover del proyecto"
                                                    style="
                                                        border-radius: 50% !important;
                                                        width: 36px;
                                                        height: 36px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        transition: var(--transition) !important;
                                                    ">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php }
                            }
                            
                            if (!$hasEmployees) { ?>
                                <div class="empty-state" style="
                                    text-align: center;
                                    padding: 3rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <i class="fas fa-users" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                    <p style="font-size: 1.1rem; margin: 0;">No hay empleados asignados al proyecto</p>
                                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">Agrega empleados para formar tu equipo de trabajo</p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-warning" style="
                        background: linear-gradient(135deg, #F59E0B, #D97706);
                        color: white;
                        border: none;
                        border-radius: var(--radius-lg);
                        padding: 2rem;
                        text-align: center;
                        animation: pulse 2s infinite;
                    ">
                        <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <h5 style="margin: 0; font-weight: 600;">Proyecto Deshabilitado</h5>
                        <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">El proyecto está actualmente deshabilitado y no se pueden asignar empleados</p>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Panel de Detalles del Proyecto -->
        <div class="col-lg-4 col-md-12">
            <div class="team-management-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromLeft 0.8s ease-out 0.3s both;
                margin-bottom: 2rem;
            ">
                <div class="card-icon" style="
                    background: linear-gradient(135deg, var(--accent-emerald), #059669);
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 1.5rem auto;
                    box-shadow: var(--shadow-lg);
                    animation: scaleIn 1s ease-out 0.8s both;
                ">
                    <i class="fas fa-chart-line" style="color: white; font-size: 2rem;"></i>
                </div>
                
                <h5 style="
                    color: var(--text-primary);
                    font-weight: 700;
                    margin-bottom: 1rem;
                    font-size: 1.3rem;
                ">Análisis de Proyecto</h5>
                
                <p style="
                    color: var(--text-secondary);
                    margin-bottom: 2rem;
                    line-height: 1.6;
                ">Visualiza el costo por hora invertido por cada trabajador, además de la utilidad o pérdida del proyecto.</p>
                
                <a href="{{ route('detalle_Utilidad.mostrar',['id_proyecto' => $consultarProyecto[0]->id_proyecto]) }}" 
                   onclick="cargar();"
                   class="btn btn-primary btn-lg btn-block"
                   style="
                       background: linear-gradient(135deg, var(--accent-emerald), #059669) !important;
                       border: none !important;
                       padding: 1rem 2rem !important;
                       font-weight: 600 !important;
                       border-radius: var(--radius) !important;
                       box-shadow: var(--shadow-md) !important;
                       transition: var(--transition) !important;
                       display: flex;
                       align-items: center;
                       justify-content: center;
                       gap: 0.5rem;
                       text-decoration: none !important;
                   ">
                    <i class="fas fa-eye"></i>
                    Ver Detalles del Proyecto
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Agregar Líder -->
<div class="modal fade" id="agregarLider" tabindex="-1" role="dialog" aria-labelledby="agregarLiderTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content" style="
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg);
        ">
            <div class="modal-header" style="
                background: linear-gradient(135deg, #DC2626, #EF4444);
                color: white;
                border-bottom: none;
                border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            ">
                <h5 class="modal-title d-flex align-items-center gap-2" id="agregarLiderTitle">
                    <i class="fas fa-crown"></i>
                    Agregar Líder de Proyecto
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="
                background: var(--bg-card);
                padding: 2rem;
            ">
                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}
                    
                    <input type="hidden" class="form-control" id="rol_empleado" name="rol_empleado" required value="Líder">
                    <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    
                    <div class="form-group">
                        <label for="id_empleado" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-user"></i>
                            Seleccionar Empleado:
                        </label>
                        <select id="id_empleado" name="id_empleado" class="form-control" style="
                            background: var(--bg-card);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem;
                            transition: var(--transition);
                        ">
                            <?php foreach ($conEmpleados as $combo) {
                                if ($combo->activo == 1) { ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>">
                                        <?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?>
                                    </option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="
                background: var(--bg-hover);
                border-top: 1px solid var(--border-color);
                border-radius: 0 0 var(--radius-lg) var(--radius-lg);
                gap: 1rem;
            ">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="
                    background: var(--bg-card);
                    border: 2px solid var(--border-color);
                    color: var(--text-primary);
                    border-radius: var(--radius);
                    padding: 0.75rem 1.5rem;
                    font-weight: 500;
                    transition: var(--transition);
                ">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
                <button type="submit" form="frmTarget" class="btn btn-primary" onclick="modalLider();" style="
                    background: linear-gradient(135deg, #DC2626, #EF4444);
                    border: none;
                    color: white;
                    border-radius: var(--radius);
                    padding: 0.75rem 1.5rem;
                    font-weight: 600;
                    transition: var(--transition);
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                ">
                    <i class="fas fa-save"></i>
                    Guardar Líder
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Agregar Empleado -->
<div class="modal fade" id="agregarEmpleado" tabindex="-1" role="dialog" aria-labelledby="agregarEmpleadoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content" style="
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-lg);
        ">
            <div class="modal-header" style="
                background: linear-gradient(135deg, var(--accent-blue), #2563EB);
                color: white;
                border-bottom: none;
                border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            ">
                <h5 class="modal-title d-flex align-items-center gap-2" id="agregarEmpleadoTitle">
                    <i class="fas fa-user-plus"></i>
                    Agregar Empleado al Proyecto
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="
                background: var(--bg-card);
                padding: 2rem;
            ">
                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTargetEmpleado" id="frmTargetEmpleado" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}
                    
                    <input type="hidden" class="form-control" id="rol_empleado" name="rol_empleado" required value="Empleado">
                    <input type="hidden" class="form-control" id="id_proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    
                    <div class="form-group">
                        <label for="id_empleado" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-user"></i>
                            Seleccionar Empleado:
                        </label>
                        <select id="id_empleado" name="id_empleado" class="form-control" style="
                            background: var(--bg-card);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem;
                            transition: var(--transition);
                        ">
                            <?php foreach ($consultarEmpleados as $combo) {
                                if ($combo->activo == 1) { ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>">
                                        <?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?>
                                    </option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="
                background: var(--bg-hover);
                border-top: 1px solid var(--border-color);
                border-radius: 0 0 var(--radius-lg) var(--radius-lg);
                gap: 1rem;
            ">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="
                    background: var(--bg-card);
                    border: 2px solid var(--border-color);
                    color: var(--text-primary);
                    border-radius: var(--radius);
                    padding: 0.75rem 1.5rem;
                    font-weight: 500;
                    transition: var(--transition);
                ">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
                <button type="submit" form="frmTargetEmpleado" class="btn btn-primary" onclick="modalEmpleado();" style="
                    background: linear-gradient(135deg, var(--accent-blue), #2563EB);
                    border: none;
                    color: white;
                    border-radius: var(--radius);
                    padding: 0.75rem 1.5rem;
                    font-weight: 600;
                    transition: var(--transition);
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                ">
                    <i class="fas fa-save"></i>
                    Guardar Empleado
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
    function modalEmpleado() {
        $('#agregarEmpleado').modal('hide');
        showLoadingModal();
    }

    function modalLider() {
        $('#agregarLider').modal('hide');
        showLoadingModal();
    }

    function showLoadingModal() {
        $('#content').html(`
            <div class="loading-overlay" style="
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
            ">
                <div class="loading-content" style="
                    background: var(--bg-card);
                    border-radius: var(--radius-lg);
                    padding: 3rem;
                    text-align: center;
                    box-shadow: var(--shadow-lg);
                    border: 1px solid var(--border-color);
                    max-width: 400px;
                    width: 90%;
                ">
                    <div class="spinner-border text-primary" role="status" style="
                        width: 4rem;
                        height: 4rem;
                        margin-bottom: 2rem;
                        animation: spin 1s linear infinite;
                    ">
                        <span class="sr-only">Cargando...</span>
                    </div>
                    <h5 style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin: 0 0 1rem 0;
                    ">Procesando Solicitud</h5>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0;
                        font-size: 0.9rem;
                    ">Un momento por favor, estamos actualizando el equipo del proyecto...</p>
                </div>
            </div>
        `);
        
        setTimeout(function() {
            $('.loading-overlay').fadeOut();
        }, 60000);
    }

    function eliminarDetalleProyecto($id) {
        var $id_proyecto = document.getElementById('id_proyecto').value;
        Swal.fire({
            title: '¿Confirmar Eliminación?',
            text: "¿Estás seguro de que deseas remover este miembro del proyecto?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: '<i class="fas fa-check"></i> Sí, Remover',
            cancelButtonText: '<i class="fas fa-times"></i> Cancelar',
            customClass: {
                popup: 'swal-modern-popup',
                title: 'swal-modern-title',
                content: 'swal-modern-content',
                confirmButton: 'swal-modern-confirm',
                cancelButton: 'swal-modern-cancel'
            },
            background: 'var(--bg-card)',
            color: 'var(--text-primary)',
            showClass: {
                popup: 'animate__animated animate__zoomIn animate__faster'
            },
            hideClass: {
                popup: 'animate__animated animate__zoomOut animate__faster'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                showLoadingModal();
                window.location.href = "{{ url('/eliminarDetalle/id/proyecto') }}".replace("id", $id).replace("proyecto", $id_proyecto);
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

    // Efectos hover para botones
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.btn-modern');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = 'var(--shadow-lg)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'var(--shadow-md)';
            });
        });

        // Efectos para los selects de los modales
        const selects = document.querySelectorAll('select.form-control');
        selects.forEach(select => {
            select.addEventListener('focus', function() {
                this.style.borderColor = 'var(--primary-color)';
                this.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.1)';
            });
            
            select.addEventListener('blur', function() {
                this.style.borderColor = 'var(--border-color)';
                this.style.boxShadow = 'none';
            });
        });

        // Animaciones de entrada para las tarjetas de miembros
        const memberCards = document.querySelectorAll('.member-card');
        memberCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
    });
</script>

<!-- Enlaces CSS y Scripts -->
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

<style>
    /* Variables CSS para tema claro */
    :root {
        --primary-color: #3B82F6;
        --primary-light: #60A5FA;
        --primary-dark: #2563EB;
        --accent-blue: #3B82F6;
        --accent-emerald: #10B981;
        --accent-red: #EF4444;
        --accent-purple: #8B5CF6;
        --accent-orange: #F97316;
        --accent-teal: #14B8A6;
        --bg-card: #FFFFFF;
        --bg-hover: #F8FAFC;
        --text-primary: #1F2937;
        --text-secondary: #6B7280;
        --text-muted: #9CA3AF;
        --border-color: #E5E7EB;
        --border-light: #F3F4F6;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --radius: 8px;
        --radius-lg: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Animaciones personalizadas */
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

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Estilos para el contenedor principal */
    .container-fluid {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.02), rgba(16, 185, 129, 0.02));
        min-height: 100vh;
    }

    /* Estilos mejorados para las tarjetas de miembros */
    .member-card {
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .member-card:hover {
        background: var(--bg-hover) !important;
    }

    /* Estilos para botones de remoción */
    .remove-member:hover {
        background: #DC2626 !important;
        transform: scale(1.1) !important;
    }

    /* Estilos mejorados para modales */
    .modal-content {
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }

    .modal-header {
        position: relative;
        overflow: hidden;
    }

    .modal-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.1), transparent);
        pointer-events: none;
    }

    /* Estilos para SweetAlert2 */
    .swal-modern-popup {
        border-radius: var(--radius-lg) !important;
        border: 1px solid var(--border-color) !important;
    }

    .swal-modern-title {
        color: var(--text-primary) !important;
        font-weight: 600 !important;
    }

    .swal-modern-content {
        color: var(--text-secondary) !important;
    }

    .swal-modern-confirm {
        background: linear-gradient(135deg, #DC2626, #EF4444) !important;
        border: none !important;
        border-radius: var(--radius) !important;
        font-weight: 600 !important;
        padding: 0.75rem 1.5rem !important;
    }

    .swal-modern-cancel {
        background: var(--bg-card) !important;
        border: 2px solid var(--border-color) !important;
        color: var(--text-primary) !important;
        border-radius: var(--radius) !important;
        font-weight: 500 !important;
        padding: 0.75rem 1.5rem !important;
    }

    /* Efectos hover para enlaces de utilidad */
    .project-details-card a:hover {
        transform: translateY(-2px) !important;
        box-shadow: var(--shadow-lg) !important;
        text-decoration: none !important;
    }

    /* Mejoras responsivas */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem !important;
        }
        
        .team-management-card,
        .project-details-card {
            padding: 1.5rem !important;
            margin-bottom: 1.5rem !important;
        }
        
        .member-card {
            padding: 1rem !important;
        }
        
        .section-header {
            flex-direction: column !important;
            gap: 1rem;
            align-items: stretch !important;
        }
        
        .section-header .d-flex {
            justify-content: center !important;
        }
        
        .btn-modern {
            width: 100% !important;
            justify-content: center !important;
        }

        .page-header .d-flex {
            flex-direction: column !important;
            align-items: stretch !important;
        }

        .page-header h2 {
            font-size: 1.5rem !important;
        }
    }

    @media (max-width: 576px) {
        .member-card .d-flex {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 1rem;
        }
        
        .member-card .d-flex:first-child {
            flex-direction: row !important;
        }
        
        .remove-member {
            align-self: flex-end !important;
        }
    }

    /* Mejoras para accesibilidad */
    .btn:focus,
    .remove-member:focus,
    .modal .close:focus {
        outline: 2px solid var(--primary-color) !important;
        outline-offset: 2px !important;
    }

    /* Efectos de transición suaves */
    * {
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    /* Mejoras tipográficas */
    .page-header h2,
    .section-header h4,
    .member-card h6 {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Estilos para estados vacíos */
    .empty-state {
        opacity: 0;
        animation: fadeIn 1s ease-out 0.5s forwards;
    }

    @keyframes fadeIn {
        to { opacity: 1; }
    }

    /* Mejoras para la experiencia de carga */
    .loading-content {
        animation: scaleIn 0.3s ease-out;
    }

    .spinner-border {
        border-color: var(--primary-color);
        border-right-color: transparent;
    }

    /* Efectos de profundidad mejorados */
    .page-header,
    .team-management-card,
    .project-details-card {
        position: relative;
    }

    .page-header::before,
    .team-management-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #3B82F6, #60A5FA, #93C5FD);
        background-size: 200% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    /* Mejoras para formularios */
    .form-control:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }

    /* Estilos para etiquetas de estado */
    .member-card span {
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* Optimizaciones de rendimiento */
    .member-card,
    .modal-content {
        will-change: transform;
    }

    /* Mejoras para la selección de texto */
    ::selection {
        background-color: rgba(59, 130, 246, 0.2);
    }

    /* Efectos adicionales para botones */
    .btn-modern {
        position: relative;
        overflow: hidden;
    }

    .btn-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn-modern:hover::before {
        left: 100%;
    }

    /* Fondo general claro */
    body {
        background-color: #F9FAFB;
        color: var(--text-primary);
    }
</style>

</body>
</html>