@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

$consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI . "consultarProyecto/" . $id_proyecto)));
$empleadosDisponibles = (json_decode(file_get_contents($baseAPSRAPI . "consultarEmpleadosDisponibles")));
$lideresDisponibles = (json_decode(file_get_contents($baseAPSRAPI . "consultarLideresDisponibles")));
$empleadosAsignados = (json_decode(file_get_contents($baseAPSRAPI . "consultarEmpleadosAsignados/" . $id_proyecto)));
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
                    <i class="fas fa-users" style="color: white; font-size: 1.5rem;"></i>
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
                    <p style="
                        color: var(--text-secondary);
                        margin: 0.25rem 0 0 0;
                        font-size: 0.9rem;
                        animation: slideInFromLeft 0.8s ease-out 0.7s both;
                    ">
                        <strong>Líder actual:</strong> 
                        <?php 
                        if(isset($consultarProyecto[0]->nombreLider) {
                            echo $consultarProyecto[0]->nombreLider . " " . $consultarProyecto[0]->ap_paternoLider;
                        } else {
                            echo "Sin líder asignado";
                        }
                        ?>
                    </p>
                </div>
            </div>
            <div class="d-flex flex-column gap-2" style="animation: slideInFromRight 0.8s ease-out 0.6s both;">
                <a type="button" 
                   class="btn btn-primary btn-lg" 
                   href="{{ route('proyecto.index')}}" 
                   onclick="cargar();"
                   style="
                       background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                       border: none !important;
                       padding: 0.875rem 2rem !important;
                       font-weight: 600 !important;
                       border-radius: var(--radius) !important;
                       box-shadow: var(--shadow-md) !important;
                       transition: var(--transition) !important;
                       display: flex;
                       align-items: center;
                       gap: 0.5rem;
                       text-align: center;
                   "
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <i class="fas fa-arrow-left"></i>
                    Regresar
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="row">
        <!-- Sección de asignación de líder -->
        <div class="col-md-6 mb-4">
            <div class="card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromLeft 0.8s ease-out 0.3s both;
                height: 100%;
            ">
                <div style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 4px;
                    background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
                "></div>
                <h3 style="
                    color: var(--text-primary);
                    font-weight: 600;
                    margin-bottom: 1.5rem;
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                ">
                    <i class="fas fa-user-shield" style="color: var(--primary-color);"></i>
                    Asignar Líder del Proyecto
                </h3>
                
                <form action="{{ route('proyecto.asignarLider', $id_proyecto) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="lider" style="
                            color: var(--text-primary);
                            font-weight: 500;
                            margin-bottom: 0.5rem;
                        ">Seleccionar Líder</label>
                        <select class="form-control" id="lider" name="lider" style="
                            background: var(--bg-card);
                            border: 1px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem 1rem;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        "
                        onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 2px rgba(59, 130, 246, 0.25)';"
                        onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                            <option value="">Seleccione un líder</option>
                            <?php foreach ($lideresDisponibles as $lider) { ?>
                                <option value="<?php echo $lider->id_empleado; ?>">
                                    <?php echo $lider->nombre . " " . $lider->ap_paterno; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" style="
                        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                        border: none !important;
                        padding: 0.75rem 1.5rem !important;
                        font-weight: 600 !important;
                        border-radius: var(--radius) !important;
                        box-shadow: var(--shadow-md) !important;
                        transition: var(--transition) !important;
                        width: 100%;
                    "
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                        <i class="fas fa-save mr-2"></i>
                        Asignar Líder
                    </button>
                </form>
            </div>
        </div>

        <!-- Sección de asignación de empleados -->
        <div class="col-md-6 mb-4">
            <div class="card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromRight 0.8s ease-out 0.3s both;
                height: 100%;
            ">
                <div style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 4px;
                    background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
                "></div>
                <h3 style="
                    color: var(--text-primary);
                    font-weight: 600;
                    margin-bottom: 1.5rem;
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                ">
                    <i class="fas fa-users" style="color: var(--primary-color);"></i>
                    Asignar Empleados al Proyecto
                </h3>
                
                <form action="{{ route('proyecto.asignarEmpleados', $id_proyecto) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="empleados" style="
                            color: var(--text-primary);
                            font-weight: 500;
                            margin-bottom: 0.5rem;
                        ">Seleccionar Empleados</label>
                        <select multiple class="form-control" id="empleados" name="empleados[]" style="
                            background: var(--bg-card);
                            border: 1px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.75rem 1rem;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                            height: auto;
                            min-height: 120px;
                        "
                        onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 2px rgba(59, 130, 246, 0.25)';"
                        onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                            <?php foreach ($empleadosDisponibles as $empleado) { ?>
                                <option value="<?php echo $empleado->id_empleado; ?>">
                                    <?php echo $empleado->nombre . " " . $empleado->ap_paterno; ?>
                                    <?php if ($empleado->activo == 0) { ?>
                                        (Deshabilitado)
                                    <?php } ?>
                                </option>
                            <?php } ?>
                        </select>
                        <small class="form-text text-muted" style="color: var(--text-muted) !important;">
                            Mantén presionada la tecla Ctrl (Windows) o Comando (Mac) para seleccionar múltiples empleados.
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" style="
                        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                        border: none !important;
                        padding: 0.75rem 1.5rem !important;
                        font-weight: 600 !important;
                        border-radius: var(--radius) !important;
                        box-shadow: var(--shadow-md) !important;
                        transition: var(--transition) !important;
                        width: 100%;
                    "
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                        <i class="fas fa-user-plus mr-2"></i>
                        Asignar Empleados
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabla de empleados asignados -->
    <div class="row">
        <div class="col-12">
            <div class="table-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.4s both;
            ">
                <div style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 4px;
                    background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
                "></div>
                <h3 style="
                    color: var(--text-primary);
                    font-weight: 600;
                    margin-bottom: 1.5rem;
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                ">
                    <i class="fas fa-user-check" style="color: var(--primary-color);"></i>
                    Empleados Asignados al Proyecto
                </h3>
                
                <div class="table-responsive">
                    <table id="empleadosTable" class="table table-hover" style="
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
                                ">Puesto</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Rol</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                    text-align: center;
                                ">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $contador = 1;
                            foreach ($empleadosAsignados as $empleado) { ?>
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
                                ">
                                    <?php echo ($empleado->nombre . " " . $empleado->ap_paterno); ?>
                                    <?php if ($empleado->activo == 0) { ?>
                                        <span style="
                                            background: var(--accent-red);
                                            color: white;
                                            padding: 0.25rem 0.5rem;
                                            border-radius: var(--radius);
                                            font-size: 0.75rem;
                                            font-weight: 500;
                                            display: inline-block;
                                            margin-left: 0.5rem;
                                        ">Deshabilitado</span>
                                    <?php } ?>
                                </td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                "><?php echo ($empleado->puesto); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                ">
                                    <span style="
                                        background: <?php echo ($empleado->id_rol == 1 ? 'var(--accent-blue)' : 'var(--accent-teal)'); ?>;
                                        color: white;
                                        padding: 0.375rem 0.75rem;
                                        border-radius: var(--radius);
                                        font-size: 0.875rem;
                                        font-weight: 500;
                                    ">
                                        <?php echo ($empleado->id_rol == 1 ? 'Líder' : 'Empleado'); ?>
                                    </span>
                                </td>
                                <td style="padding: 1.25rem 1rem; text-align: center;">
                                    <div class="buttonContainer">
                                        <form action="{{ route('proyecto.eliminarEmpleado', ['id_proyecto' => $id_proyecto, 'id_empleado' => $empleado->id_empleado]) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                   class="action-btn"
                                                   title="Eliminar del proyecto"
                                                   onclick="return confirm('¿Estás seguro de eliminar a este empleado del proyecto?')"
                                                   onmouseover="bigImg(this)" 
                                                   onmouseout="normalImg(this)"
                                                   style="
                                                       background: var(--accent-red);
                                                       border: none;
                                                       color: white;
                                                       padding: 0.5rem;
                                                       border-radius: var(--radius);
                                                       cursor: pointer;
                                                       transition: var(--transition);
                                                       text-decoration: none;
                                                       width: 40px;
                                                       height: 40px;
                                                       display: inline-flex;
                                                       align-items: center;
                                                       justify-content: center;
                                                       box-shadow: var(--shadow-sm);
                                                   ">
                                                <i class="fas fa-user-minus" style="color: white; font-size: 1rem;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php $contador++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

<script type="text/javascript">
    var f = new Date();
    $(document).ready(function() {
        // Configuración de DataTable para empleados
        $('#empleadosTable').DataTable({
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
            responsive: true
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
    });

    function bigImg(x) {
        x.style.transform = "scale(1.1)";
        x.style.boxShadow = "var(--shadow-md)";
    }

    function normalImg(x) {
        x.style.transform = "scale(1)";
        x.style.boxShadow = "var(--shadow-sm)";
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

<!-- Incluye los mismos estilos CSS que en la página de tareas -->
<style>
    /* Todos los estilos CSS de la página de tareas */
    /* ... (incluye aquí todos los estilos CSS que mostraste en la página de tareas) ... */
</style>

</body>
</html>