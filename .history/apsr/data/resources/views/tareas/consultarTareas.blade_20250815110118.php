@include('includes.headerEmpleado')
<?php

$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');


$consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI . "consultarProyecto/" . $id_proyecto)));
$consultarTareas = (json_decode(file_get_contents($baseAPSRAPI . "consultarTarea/" . $id_proyecto)));

?>
@if(isset($mensaje))


<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>


@endif

<div class="container">
    <label>Proyecto: <?php echo ($consultarProyecto[0]->nombre); ?></label><br>
    <label>Descripción: <?php echo ($consultarProyecto[0]->descripcion); ?></label></br>
    <a type="button" class="btn btn-outline-info" href="{{ route('tarea.agregar.lider', $id_proyecto)}}">+ </a>
    <label>
        <h4>&nbsp;&nbsp;Agregar Tarea</h4>
    </label><br><br>
    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Proyecto</th>
                            <th>Empleado</th>
                            <th>Estatus</th>
                            <th>Estatus Revisión</th>
                            <th>Acciones</th>@include('includes.header')
<?php

$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');
$mes = date("m");
$dia = date("d");
$año = date("Y");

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
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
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
                    <i class="fas fa-users" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h2 style="
                        color: var(--text-primary);
                        font-weight: 700;
                        margin: 0;
                        font-size: 1.8rem;
                        animation: slideInFromLeft 0.8s ease-out 0.4s both;
                    ">Gestión de Empleados</h2>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0;
                        font-size: 1rem;
                        animation: slideInFromLeft 0.8s ease-out 0.5s both;
                    ">Administra y controla todos los empleados del sistema</p>
                </div>
            </div>
            <a type="button" 
               class="btn btn-primary btn-lg" 
               href="{{ route('empleado.agregar')}}" 
               onclick="cargar();"
               style="
                   background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                   border: none !important;
                   padding: 0.875rem 2rem !important;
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
                <i class="fas fa-plus"></i>
                Agregar Empleado
            </a>
        </div>
    </div>

    <!-- Tabla de empleados -->
    <div class="row">
        <div class="col-12">
            <div class="table-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.3s both;
            ">
                <div class="table-responsive">
                    <table id="example" class="table table-hover" style="
                        color: var(--text-primary);
                        background: transparent;
                        border-radius: var(--radius);
                        overflow: hidden;
                        width: 100%;
                    ">
                        <thead style="
                            background: var(--bg-hover);
                            border-bottom: 2px solid var(--border-color);
                        ">
                            <tr>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">#</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Nombre</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Ap. Paterno</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Ap. Materno</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Correo</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Teléfono</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Costo x Hora</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Puesto</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Área</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Activo</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">Acciones</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">H/D Empleado</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $empleado = json_decode(file_get_contents($baseAPSRAPI . 'empleados'));
                            $contador = 1;
                            foreach ($empleado as $key) { 
                            ?>
                            <tr style="
                                border-bottom: 1px solid var(--border-color);
                                transition: var(--transition);
                                animation: slideInFromLeft 0.5s ease-out both;
                                animation-delay: <?php echo ($contador * 0.05); ?>s;
                            " 
                            onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(5px)';"
                            onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-secondary);
                                "><?php echo ($contador); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 500;
                                    color: var(--text-primary);
                                "><?php echo ($key->nombre); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                "><?php echo ($key->ap_paterno); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                "><?php echo ($key->ap_materno); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                "><?php echo ($key->correo); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                "><?php echo ($key->telefono); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                    font-weight: 600;
                                ">$<?php echo number_format($key->costoHr, 2); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <span style="
                                        background: var(--bg-hover);
                                        padding: 0.375rem 0.75rem;
                                        border-radius: var(--radius);
                                        font-size: 0.875rem;
                                        font-weight: 500;
                                        color: var(--text-primary);
                                    "><?php echo ($key->puesto); ?></span>
                                </td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <span style="
                                        background: var(--accent-blue);
                                        color: white;
                                        padding: 0.375rem 0.75rem;
                                        border-radius: var(--radius);
                                        font-size: 0.875rem;
                                        font-weight: 500;
                                    "><?php echo ($key->area); ?></span>
                                </td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    text-align: center;
                                ">
                                    <?php if ($key->activo == 0) { ?>
                                        <span style="
                                            background: var(--accent-red);
                                            color: white;
                                            padding: 0.375rem 0.75rem;
                                            border-radius: var(--radius);
                                            font-size: 0.875rem;
                                            font-weight: 500;
                                        ">No</span>
                                    <?php } else { ?>
                                        <span style="
                                            background: var(--accent-emerald);
                                            color: white;
                                            padding: 0.375rem 0.75rem;
                                            border-radius: var(--radius);
                                            font-size: 0.875rem;
                                            font-weight: 500;
                                        ">Sí</span>
                                    <?php } ?>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <div class="buttonContainer">
                                        <?php if ($key->activo == 0) { ?>
                                            <button class="action-btn disabled" 
                                                    title="Empleado deshabilitado"
                                                    style="
                                                        background: var(--bg-hover);
                                                        border: 1px solid var(--border-color);
                                                        color: var(--text-muted);
                                                        padding: 0.5rem;
                                                        border-radius: var(--radius);
                                                        cursor: not-allowed;
                                                        opacity: 0.5;
                                                        transition: var(--transition);
                                                        width: 40px;
                                                        height: 40px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                    ">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        <?php } else { ?>
                                            <a href="{{ route('empleado.modificar',['id_empleado' => $key->id_empleado]) }}" 
                                               onclick="cargar();"
                                               class="action-btn"
                                               title="Actualizar empleado"
                                               style="
                                                   background: var(--primary-color);
                                                   border: none;
                                                   color: white;
                                                   padding: 0.5rem;
                                                   border-radius: var(--radius);
                                                   cursor: pointer;
                                                   transition: var(--transition);
                                                   text-decoration: none;
                                                   width: 40px;
                                                   height: 40px;
                                                   display: flex;
                                                   align-items: center;
                                                   justify-content: center;
                                                   box-shadow: var(--shadow-sm);
                                               "
                                               onmouseover="this.style.background='var(--primary-dark)'; this.style.transform='scale(1.1)'; this.style.boxShadow='var(--shadow-md)';"
                                               onmouseout="this.style.background='var(--primary-color)'; this.style.transform='scale(1)'; this.style.boxShadow='var(--shadow-sm)';">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <?php if ($key->activo == 1) { ?>
                                        <input type="checkbox" checked id="<?php echo ($key->id_empleado); ?>" 
                                               data-toggle="toggle" data-on="Sí" data-off="No" 
                                               data-onstyle="success" data-offstyle="danger" 
                                               onchange="cambioOpcion(this.id, this.checked)">
                                    <?php } else { ?>
                                        <input type="checkbox" id="<?php echo ($key->id_empleado); ?>" 
                                               data-toggle="toggle" data-on="Sí" data-off="No" 
                                               data-onstyle="success" data-offstyle="danger" 
                                               onchange="cambioOpcion(this.id, this.checked)">
                                    <?php } ?>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <button type="button" 
                                            data-toggle="modal" 
                                            data-target="#empleado<?php echo ($key->id_empleado); ?>"
                                            class="detail-btn"
                                            title="Ver detalles"
                                            style="
                                                background: var(--accent-purple);
                                                color: white;
                                                padding: 0.5rem 1rem;
                                                border: none;
                                                border-radius: var(--radius);
                                                font-weight: 500;
                                                font-size: 0.875rem;
                                                transition: var(--transition);
                                                display: inline-flex;
                                                align-items: center;
                                                gap: 0.375rem;
                                                box-shadow: var(--shadow-sm);
                                                cursor: pointer;
                                            "
                                            onmouseover="this.style.background='#7c3aed'; this.style.transform='translateY(-1px)'; this.style.boxShadow='var(--shadow-md)';"
                                            onmouseout="this.style.background='var(--accent-purple)'; this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                                        <i class="fas fa-eye"></i>
                                        Detalles
                                    </button>
                                </td>
                            </tr>
                            <?php $contador++; } ?>
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 1rem;">
                    <label style="
                        color: var(--text-muted); 
                        font-size: 0.875rem;
                        background: var(--bg-hover);
                        padding: 0.5rem 1rem;
                        border-radius: var(--radius);
                        display: inline-block;
                    ">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        H/D: Habilitar/Deshabilitar
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modales de detalles -->
<?php
foreach ($empleado as $modal) { ?>
    <div class="modal fade" id="empleado<?php echo ($modal->id_empleado); ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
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
                        color: var(--text-primary);
                        font-weight: 600;
                        display: flex;
                        align-items: center;
                        gap: 0.5rem;
                    ">
                        <i class="fas fa-user-circle" style="color: var(--primary-color);"></i>
                        Detalles del empleado
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: var(--text-primary);">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="
                    background: var(--bg-card);
                    color: var(--text-primary);
                    padding: 2rem;
                ">
                    <?php
                    $detalle = json_decode(file_get_contents($baseAPSRAPI . 'detalleEmpleadoProyecto/' . $modal->id_empleado));
                    ?>
                    <div class="employee-info" style="
                        background: var(--bg-hover);
                        padding: 1.5rem;
                        border-radius: var(--radius-lg);
                        margin-bottom: 2rem;
                        border: 1px solid var(--border-color);
                    ">
                        <div class="row">
                            <div class="col-md-6">
                                <p style="
                                    margin-bottom: 0.75rem;
                                    color: var(--text-primary);
                                    font-weight: 500;
                                ">
                                    <i class="fas fa-user" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
                                    <strong>Nombre:</strong> <?php echo ($modal->nombre); ?> <?php echo ($modal->ap_paterno); ?> <?php echo ($modal->ap_materno); ?>
                                </p>
                                <p style="
                                    margin-bottom: 0.75rem;
                                    color: var(--text-primary);
                                    font-weight: 500;
                                ">
                                    <i class="fas fa-envelope" style="color: var(--accent-blue); margin-right: 0.5rem;"></i>
                                    <strong>Correo:</strong> <?php echo ($modal->correo); ?>
                                </p>
                                <p style="
                                    margin-bottom: 0;
                                    color: var(--text-primary);
                                    font-weight: 500;
                                ">
                                    <i class="fas fa-phone" style="color: var(--accent-teal); margin-right: 0.5rem;"></i>
                                    <strong>Teléfono:</strong> <?php echo ($modal->telefono); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p style="
                                    margin-bottom: 0.75rem;
                                    color: var(--text-primary);
                                    font-weight: 500;
                                ">
                                    <i class="fas fa-briefcase" style="color: var(--accent-purple); margin-right: 0.5rem;"></i>
                                    <strong>Puesto:</strong> <?php echo ($modal->puesto); ?>
                                </p>
                                <p style="
                                    margin-bottom: 0;
                                    color: var(--text-primary);
                                    font-weight: 500;
                                ">
                                    <i class="fas fa-building" style="color: var(--accent-orange); margin-right: 0.5rem;"></i>
                                    <strong>Área:</strong> <?php echo ($modal->area); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="projects-section">
                        <h5 style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 1.5rem;
                            text-align: center;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-project-diagram" style="color: var(--primary-color);"></i>
                            Últimos 5 proyectos
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover" style="
                                color: var(--text-primary);
                                background: transparent;
                                border-radius: var(--radius);
                                overflow: hidden;
                            ">
                                <thead style="
                                    background: var(--bg-hover);
                                    border-bottom: 2px solid var(--border-color);
                                ">
                                    <tr>
                                        <th style="
                                            padding: 1rem;
                                            font-weight: 600;
                                            color: var(--text-primary);
                                            font-size: 0.875rem;
                                        ">Proyecto</th>
                                        <th style="
                                            padding: 1rem;
                                            font-weight: 600;
                                            color: var(--text-primary);
                                            font-size: 0.875rem;
                                        ">Rol del proyecto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (count((array)$detalle) != 0) {
                                        foreach ($detalle as $detalle) {
                                            $consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI . "consultarProyecto/" . $detalle->id_proyecto)));
                                    ?>
                                        <tr style="
                                            border-bottom: 1px solid var(--border-color);
                                            transition: var(--transition);
                                        "
                                        onmouseover="this.style.background='var(--bg-hover)';"
                                        onmouseout="this.style.background='transparent';">
                                            <td style="
                                                padding: 1rem;
                                                color: var(--text-primary);
                                                font-weight: 500;
                                            "><?php echo ($consultarProyecto[0]->nombre); ?></td>
                                            <td style="
                                                padding: 1rem;
                                                color: var(--text-secondary);
                                            ">
                                                <span style="
                                                    background: var(--accent-blue);
                                                    color: white;
                                                    padding: 0.375rem 0.75rem;
                                                    border-radius: var(--radius);
                                                    font-size: 0.875rem;
                                                    font-weight: 500;
                                                "><?php echo ($detalle->rol_empleado); ?></span>
                                            </td>
                                        </tr>
                                    <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="2" style="
                                                text-align: center; 
                                                color: var(--text-muted);
                                                padding: 2rem;
                                                font-style: italic;
                                            ">
                                                <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                                                No ha participado en proyectos
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<!-- Enlaces CSS -->
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

<script type="text/javascript">
    var f = new Date();
    $(document).ready(function() {
        // Configuración de DataTable con estilos actualizados
        $('#example').DataTable({
            "columnDefs": [{
                    "targets": [4],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [5],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [7],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [8],
                    "visible": false,
                    "searchable": false
                },
                {
                    "targets": [9],
                    "visible": false,
                    "searchable": false
                },
            ],
            language: {
                "lengthMenu": "Mostrar _MENU_ registros",
                "zeroRecords": "No se encontraron resultados",
                "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sSearch": "Buscar:",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": ">",
                    "sPrevious": "<"
                },
                "sProcessing": "Procesando...",
            },
            responsive: true,
            dom: 'Bfrtilp',
            buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    titleAttr: 'Exportar a Excel',
                    className: 'btn btn-success btn-sm',
                    title: 'Empleados',
                    filename: "Empleados " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Empleados',
                    filename: "Empleados " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Imprimir',
                    titleAttr: 'Imprimir',
                    className: 'btn btn-info btn-sm'
                }
            ]
        });

        // Estilos para DataTables
        $('.dataTables_wrapper .dataTables_length select, .dataTables_wrapper .dataTables_filter input').css({
            'background': 'var(--bg-card)',
            'border': '1px solid var(--border-color)',
            'color': 'var(--text-primary)',
            'border-radius': 'var(--radius)',
            'padding': '0.375rem 0.75rem'
        });

        $('.dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate').css({
            'color': 'var(--text-primary)'
        });

        // Estilos para botones de paginación
        $('.page-link').css({
            'background': 'var(--bg-card)',
            'border-color': 'var(--border-color)',
            'color': 'var(--text-primary)'
        });

        // Animación de entrada para las filas
        $('#example tbody tr').each(function(index) {
            $(this).css({
                'opacity': '0',
                'transform': 'translateY(20px)'
            }).delay(index * 50).animate({
                'opacity': 1
            }, 300, function() {
                $(this).css('transform', 'translateY(0)');
            });
        });
    });

    function cambioOpcion($id, $checked) {
        if ($checked) {
            Swal.fire({
                title: 'Confirmación',
                text: "¿Desea habilitar este empleado?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: 'var(--primary-color)',
                cancelButtonColor: 'var(--accent-red)',
                confirmButtonText: 'Sí, habilitar',
                cancelButtonText: 'Cancelar',
                background: 'var(--bg-card)',
                color: 'var(--text-primary)'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/habilitarEmpleado/id') }}".replace("id", $id);
                } else {
                    window.location.href = "/apsr/empleados";
                }
            })
        } else {
            Swal.fire({
                title: 'Confirmación',
                text: "¿Desea deshabilitar este empleado?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: 'var(--accent-red)',
                cancelButtonColor: 'var(--text-muted)',
                confirmButtonText: 'Sí, deshabilitar',
                cancelButtonText: 'Cancelar',
                background: 'var(--bg-card)',
                color: 'var(--text-primary)'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/deshabilitarEmpleado/id') }}".replace("id", $id);
                } else {
                    window.location.href = "/apsr/empleados";
                }
            })
        }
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

    .table-card {
        position: relative;
        overflow: hidden;
    }

    .table-card::before {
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

    /* Mejoras para botones de DataTable */
    .dt-buttons .btn {
        margin-right: 0.5rem !important;
        margin-bottom: 0.5rem !important;
        border-radius: var(--radius) !important;
        font-weight: 500 !important;
        transition: var(--transition) !important;
    }

    .dt-buttons .btn:hover {
        transform: translateY(-1px) !important;
        box-shadow: var(--shadow-md) !important;
    }

    /* Estilos para los toggles */
    .toggle.btn {
        border-radius: var(--radius) !important;
        font-weight: 500 !important;
    }

    .toggle-group .btn {
        padding: 0.375rem 0.75rem !important;
        font-size: 0.875rem !important;
    }

    /* Estilos para modales */
    .modal-content {
        animation: slideInFromTop 0.3s ease-out;
    }

    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.7);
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
        
        .table-card {
            padding: 1rem !important;
        }

        .modal-dialog {
            margin: 1rem !important;
        }

        .employee-info .row {
            flex-direction: column !important;
        }

        .employee-info .col-md-6 {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
    }

    /* Scrollbar personalizado para la tabla */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: var(--bg-hover);
        border-radius: var(--radius);
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: var(--border-light);
        border-radius: var(--radius);
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }

    /* Estilos mejorados para las acciones */
    .action-btn:hover,
    .detail-btn:hover {
        text-decoration: none !important;
    }

    /* Mejoras visuales para la información del empleado */
    .employee-info p {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }

    .employee-info p i {
        flex-shrink: 0;
    }

    /* Estilos para las etiquetas de estado */
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 60px;
        text-align: center;
    }

    /* Animaciones hover para las filas de la tabla */
    #example tbody tr {
        cursor: pointer;
    }

    /* Mejoras para la tabla de proyectos en el modal */
    .projects-section .table th {
        background: var(--bg-hover) !important;
        border-bottom: 2px solid var(--border-color) !important;
        color: var(--text-primary) !important;
        font-weight: 600 !important;
    }

    .projects-section .table td {
        border-bottom: 1px solid var(--border-color) !important;
        vertical-align: middle !important;
    }

    /* Estilos para iconos en la información del empleado */
    .employee-info i {
        width: 20px;
        text-align: center;
    }

    /* Mejora visual para el botón de cerrar modal */
    .modal-header .close {
        font-size: 1.5rem;
        font-weight: 300;
        opacity: 0.7;
        transition: var(--transition);
    }

    .modal-header .close:hover {
        opacity: 1;
        transform: scale(1.1);
    }
</style>

</body>
</html>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        foreach ($consultarTareas as $key) { ?>


                            <tr>
                                <td><?php echo ($key->id_tarea); ?></td>
                                <td><?php echo ($key->nombre); ?></td>
                                <td><?php echo ($key->descripcion); ?></td>
                                <td><?php echo ($key->nombreProyecto); ?></td>
                                <td><?php echo ($key->nombreEmpleado); ?> <?php echo ($key->ap_paterno);
                                                                            if ($key->activo == 0) { ?>
                                        <br><label style="font-size: 10px; color: red;">Empleado Deshabilitado</label>
                                    <?php } ?></td>
                                <td><?php echo ($key->nombreEstatus); ?></td>
                                <td><?php echo ($key->estatusRevision); ?></td>

                                <td>


                                    <div class="buttonContainer">

                                        <center>


                                            <a title="Actualizar Tarea" type="button" href="{{ route('tarea.modificar.lider',['id_tarea' => $key->id_tarea]) }}" onmouseover="bigImg(this)" onmouseout="normalImg(this)"><img src="{{asset('/images/icono_actualizar.png')}}"></a>

                                        </center>

                                    </div>

                                </td>
                            <?php } ?>

                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

<!-- Links para el estilo de las datatables -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">


<!-- Links para el uso de botones de datatable -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

<!--font awesome con CDN-->
<!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous"> -->

<script type="text/javascript">
    var f = new Date();
    $(document).ready(function() {
        $('#example').DataTable({
            language: {
                "lengthMenu": "Mostrar _MENU_ registros",
                "zeroRecords": "No se encontraron resultados",
                "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sSearch": "Buscar:",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": ">",
                    "sPrevious": "<"
                },
                "sProcessing": "Procesando...",
            },
            //para usar los botones   
            responsive: "true",
            dom: 'Bfrtilp',
            buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i> ',
                    titleAttr: 'Exportar a Excel',
                    className: 'btn btn-success',
                    title: 'Tareas',
                    filename: "Tareas " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    title: 'Tareas',
                    filename: "Tareas " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> ',
                    titleAttr: 'Imprimir',
                    className: 'btn btn-info'
                },
            ]
        });
    });

    function bigImg(x) {
        x.style.height = "54px";
        x.style.width = "54px";
    }

    function normalImg(x) {
        x.style.height = "32px";
        x.style.width = "32px";
    }
</script>


</body>


</html>