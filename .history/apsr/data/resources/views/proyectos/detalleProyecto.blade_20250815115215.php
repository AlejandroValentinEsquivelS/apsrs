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
                            <?php if (count((array)$consultarDetalleLider) == 0 || $valorLider == 0) { ?>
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
                                                            background: #059669;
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
                                                            background: #059669;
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
            <div class="project-details-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromRight 0.8s ease-out 0.5s both;
                text-align: center;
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
                    border: