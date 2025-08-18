@include('includes.header')
<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 
?>
@if(isset($mensaje))

<div class="alert alert-danger alert-dismissible fade show" role="alert" style="
    background: linear-gradient(135deg, var(--accent-red), #dc2626) !important;
    color: white !important;
    border: none !important;
    border-radius: var(--radius-lg) !important;
    box-shadow: var(--shadow-md) !important;
    animation: slideInFromTop 0.5s ease-out;
">
    <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
    <strong>Error!</strong> {{$mensaje}}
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
                <i class="fas fa-user-plus" style="color: white; font-size: 1.5rem;"></i>
            </div>
            <div>
                <h2 style="
                    color: var(--text-primary);
                    font-weight: 700;
                    margin: 0;
                    font-size: 1.8rem;
                    animation: slideInFromLeft 0.8s ease-out 0.4s both;
                ">Registrar Empleado</h2>
                <p style="
                    color: var(--text-secondary);
                    margin: 0;
                    font-size: 1rem;
                    animation: slideInFromLeft 0.8s ease-out 0.5s both;
                ">Agrega un nuevo empleado al sistema</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="Container col-md-2">
        </div>

        <div class="Container col-md-8">
            <!-- Formulario con diseño moderno -->
            <div class="form-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2.5rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.3s both;
                position: relative;
                overflow: hidden;
            ">
                <div style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 2px;
                    background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA,);
                    background-size: 200% 100%;
                    animation: shimmer 3s infinite;
                "></div>
                
                <!-- Header del formulario con más detalles -->
                <div style="
                    text-align: center;
                    margin-bottom: 3rem;
                    position: relative;
                ">
                    <div style="
                        background: linear-gradient(135deg, var(--primary-color), var(--accent-purple));
                        width: 80px;
                        height: 80px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 1.5rem auto;
                        box-shadow: var(--shadow-lg);
                        animation: scaleIn 1s ease-out 0.3s both;
                        position: relative;
                        overflow: hidden;
                    ">
                        <!-- Efecto brillante en el círculo -->
                        <span style="
                            position: absolute;
                            top: -50%;
                            left: -50%;
                            width: 200%;
                            height: 200%;
                            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
                            animation: rotate 3s linear infinite;
                        "></span>
                        <i class="fas fa-user-plus" style="color: white; font-size: 2rem; z-index: 1;"></i>
                    </div>
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 700;
                        margin-bottom: 0.5rem;
                        font-size: 1.75rem;
                        text-align: center;
                    ">Información del Empleado</h3>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0;
                        font-size: 1rem;
                        text-align: center;
                        opacity: 0.8;
                    ">Completa todos los campos requeridos para registrar un nuevo empleado</p>
                    
                    <!-- Indicadores de progreso -->
                    <div  style="
                         position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 2px;
                    background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA,);
                    background-size: 200% 100%;
                    animation: shimmer 3s infinite;
                        display: flex;
                        justify-content: center;
                        gap: 0.5rem;
                        margin-top: 1.5rem;
                    ">
                        <div class="progress-dot active" style="
                            width: 12px;
                            height: 12px;
                            border-radius: 50%;
                            background: var(--primary-color);
                            transition: var(--transition);
                            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
                        "></div>
                        <div class="progress-dot" style="
                            width: 12px;
                            height: 12px;
                            border-radius: 50%;
                            background: var(--border-color);
                            transition: var(--transition);
                        "></div>
                        <div class="progress-dot" style="
                            width: 12px;
                            height: 12px;
                            border-radius: 50%;
                            background: var(--border-color);
                            transition: var(--transition);
                        "></div>
                    </div>
                </div>
                
                <form action="{{URL::to('/registrarEmpleado')}}" class="needs-validation modern-form" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}

                    @if(isset($data))

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.1s both;">
                        <label for="nombre" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-user" style="color: var(--primary-color);"></i>
                            Nombre:
                        </label>
                        <input type="text" class="form-control modern-input" id="nombre" placeholder="Ingresa nombre" name="nombre" required value="{{$data['nombre']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.2s both;">
                        <label for="apPaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-id-card" style="color: var(--accent-blue);"></i>
                            Ap. Paterno:
                        </label>
                        <input type="text" class="form-control modern-input" id="apPaterno" placeholder="Ingresa apellido paterno" name="apPaterno" required value="{{$data['apPaterno']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.3s both;">
                        <label for="apMaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-id-card" style="color: var(--accent-teal);"></i>
                            Ap. Materno:
                        </label>
                        <input type="text" class="form-control modern-input" id="apMaterno" placeholder="Ingresa apellido materno" name="apMaterno" required value="{{$data['apMaterno']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.4s both;">
                        <label for="correo" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-envelope" style="color: var(--accent-orange);"></i>
                            Correo:
                        </label>
                        <input type="email" class="form-control modern-input" id="correo" placeholder="Ingresa correo electrónico" name="correo" required value="{{$data['correo']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.5s both;">
                        <label for="telefono" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-phone" style="color: var(--accent-purple);"></i>
                            Teléfono:
                        </label>
                        <input type="tel" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                         maxlength="10"
                         pattern="[0-9]{10}" class="form-control modern-input" id="telefono" placeholder="Ingresa teléfono celular" name="telefono" required value="{{$data['telefono']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.6s both;">
                        <label for="costoHr" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-dollar-sign" style="color: var(--accent-emerald);"></i>
                            Costo X Hr:
                        </label>
                        <input type="number" class="form-control modern-input" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        id="costoHr" placeholder="Ingresa el costo por hora" name="costoHr" required value="{{$data['costoHr']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.7s both;">
                        <label for="puesto" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-briefcase" style="color: var(--accent-indigo);"></i>
                            Puesto:
                        </label>
                        <select id="puesto" class="form-control modern-select" name="puesto" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                            <?php 
                            $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                            foreach($puestos as $select) { 
                                if($data['puesto'] == $select->id_puesto){ ?>
                                    <option value="<?php echo($select->id_puesto);?>" selected><?php echo($select->puesto);?></option>
                                <?php }else{ ?>  
                                    <option value="<?php echo($select->id_puesto);?>"><?php echo($select->puesto);?></option>
                            <?php } } ?>
                        </select>
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.8s both;">
                        <label for="area" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-building" style="color: var(--accent-pink);"></i>
                            Área:
                        </label>
                        <select id="area" class="form-control modern-select" name="area" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                            <?php 
                            $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                            foreach($areas as $select) { 
                                if($data['area'] == $select->id_area){ ?>
                                    <option value="<?php echo($select->id_area);?>" selected><?php echo($select->area);?></option>
                                <?php }else{ ?>  
                                    <option value="<?php echo($select->id_area);?>"><?php echo($select->area);?></option>
                            <?php } } ?>
                        </select>
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    @else

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.1s both;">
                        <label for="nombre" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-user" style="color: var(--primary-color);"></i>
                            Nombre:
                        </label>
                        <input type="text" class="form-control modern-input" id="nombre" placeholder="Ingresa nombre" name="nombre" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.2s both;">
                        <label for="apPaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-id-card" style="color: var(--accent-blue);"></i>
                            Ap. Paterno:
                        </label>
                        <input type="text" class="form-control modern-input" id="apPaterno" placeholder="Ingresa apellido paterno" name="apPaterno" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.3s both;">
                        <label for="apMaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-id-card" style="color: var(--accent-teal);"></i>
                            Ap. Materno:
                        </label>
                        <input type="text" class="form-control modern-input" id="apMaterno" placeholder="Ingresa apellido materno" name="apMaterno" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.4s both;">
                        <label for="correo" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-envelope" style="color: var(--accent-orange);"></i>
                            Correo:
                        </label>
                        <input type="email" class="form-control modern-input" id="correo" placeholder="Ingresa correo electrónico" name="correo" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.5s both;">
                        <label for="telefono" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-phone" style="color: var(--accent-purple);"></i>
                            Teléfono:
                        </label>
                        <input type="tel"  oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        maxlength="10"
                        pattern="[0-9]{10}" class="form-control modern-input" id="telefono" placeholder="Ingresa teléfono celular" name="telefono" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.6s both;">
                        <label for="costoHr" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-dollar-sign" style="color: var(--accent-emerald);"></i>
                            Costo X Hr:
                        </label>
                        <input type="number" class="form-control modern-input"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        id="costoHr" placeholder="Ingresa el costo por hora" name="costoHr" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.7s both;">
                        <label for="puesto" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-briefcase" style="color: var(--accent-indigo);"></i>
                            Puesto:
                        </label>
                        <select id="puesto" class="form-control modern-select" name="puesto" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                            <?php 
                            $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                            foreach($puestos as $select) { ?>
                                <option value="<?php echo($select->id_puesto);?>"><?php echo($select->puesto);?></option>
                            <?php } ?>
                        </select>
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group modern-form-group" style="animation: slideInFromLeft 0.6s ease-out 0.8s both;">
                        <label for="area" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.95rem;
                        ">
                            <i class="fas fa-building" style="color: var(--accent-pink);"></i>
                            Área:
                        </label>
                        <select id="area" class="form-control modern-select" name="area" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        ">
                            <?php 
                            $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                            foreach($areas as $select) { ?>
                                <option value="<?php echo($select->id_area);?>"><?php echo($select->area);?></option>
                            <?php } ?>
                        </select>
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>Este campo es obligatorio.
                        </div>
                    </div>

                    @endif

                    <!-- Botón de envío con diseño moderno -->
                    <div class="form-group" style="
                        margin-top: 3rem;
                        text-align: center;
                        animation: slideInFromBottom 0.6s ease-out 0.9s both;
                        position: relative;
                    ">
                        <!-- Línea decorativa superior -->
                        <div style="
                            width: 100px;
                            height: 2px;
                            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
                            margin: 0 auto 2rem auto;
                            animation: shimmer 2s infinite;
                        "></div>
                        
                        <button type="submit" class="btn btn-primary btn-lg modern-submit-btn" style="
                            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                            border: none !important;
                            padding: 1.25rem 3.5rem !important;
                            font-weight: 600 !important;
                            border-radius: var(--radius-lg) !important;
                            box-shadow: var(--shadow-lg) !important;
                            transition: var(--transition) !important;
                            display: inline-flex;
                            align-items: center;
                            gap: 0.75rem;
                            font-size: 1.1rem;
                            text-transform: uppercase;
                            letter-spacing: 0.025em;
                            position: relative;
                            overflow: hidden;
                        "
                        onmouseover="this.style.transform='translateY(-3px) scale(1.02)'; this.style.boxShadow='0 20px 40px rgba(59, 130, 246, 0.3)';"
                        onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='var(--shadow-lg)';">
                            <!-- Efecto brillante en el botón -->
                            <span style="
                                position: absolute;
                                top: 0;
                                left: -100%;
                                width: 100%;
                                height: 100%;
                                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                                transition: left 0.5s;
                            "></span>
                            <i class="fas fa-save" style="font-size: 1.2rem;"></i>
                            Registrar Empleado
                        </button>
                        
                        <!-- Elementos decorativos -->
                        <div style="
                            position: absolute;
                            top: -10px;
                            left: 50%;
                            transform: translateX(-50%);
                            width: 20px;
                            height: 20px;
                            background: var(--primary-color);
                            border-radius: 50%;
                            opacity: 0.3;
                            animation: pulse 2s infinite;
                        "></div>
                        <div style="
                            position: absolute;
                            bottom: -10px;
                            left: 50%;
                            transform: translateX(-50%);
                            width: 15px;
                            height: 15px;
                            background: var(--accent-blue);
                            border-radius: 50%;
                            opacity: 0.4;
                            animation: pulse 2s infinite 0.5s;
                        "></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos principales del diseño moderno */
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

    .form-card {
        position: relative;
        overflow: hidden;
    }

    .form-card::before {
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

    /* Animaciones */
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

    /* Estilos para formularios modernos */
    .modern-form-group {
        margin-bottom: 2rem;
        position: relative;
        padding: 1.25rem;
        border-radius: var(--radius-lg);
        transition: var(--transition);
        border: 1px solid transparent;
    }

    .modern-form-group:hover {
        background: rgba(59, 130, 246, 0.02);
        border-color: rgba(59, 130, 246, 0.1);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .modern-form-group::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 0;
        background: var(--primary-color);
        border-radius: 0 2px 2px 0;
        transition: var(--transition);
    }

    .modern-form-group:hover::before,
    .modern-form-group:focus-within::before {
        height: 60%;
    }

    .modern-input:focus,
    .modern-select:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
        background: var(--bg-card) !important;
        transform: translateY(-1px);
    }

    .modern-input:hover,
    .modern-select:hover {
        border-color: var(--primary-light) !important;
        transform: translateY(-1px);
        box-shadow: var(--shadow-md) !important;
    }

    /* Efectos de validación mejorados */
    .modern-form .was-validated .form-control:valid,
    .modern-form .form-control.is-valid {
        border-color: var(--accent-emerald) !important;
        background: var(--bg-card) !important;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25) !important;
    }

    .modern-form .was-validated .form-control:invalid,
    .modern-form .form-control.is-invalid {
        border-color: var(--accent-red) !important;
        background: var(--bg-card) !important;
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.25) !important;
    }

    /* Estilos para select moderno */
    .modern-select {
        height: auto !important;
        min-height: 52px !important;
        line-height: 1.5 !important;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23666' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px;
        padding-right: 3rem !important;
    }

    .modern-select:focus {
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23007bff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E");
    }

    .modern-select option {
        background: var(--bg-card);
        color: var(--text-primary);
        padding: 1rem 0.75rem;
        font-weight: 500;
        border: none;
        height: auto;
        line-height: 1.5;
    }

    /* Mejoras para el botón de envío */
    .modern-submit-btn:active {
        transform: translateY(-1px) !important;
    }

    .modern-submit-btn:focus {
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.5) !important;
    }

    /* Mejoras para placeholders */
    .modern-input::placeholder,
    .modern-select::placeholder {
        color: var(--text-muted);
        opacity: 0.7;
        font-weight: 400;
    }

    /* Estilos responsivos */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem !important;
        }
        
        .page-header .d-flex {
            flex-direction: column !important;
            text-align: center;
            gap: 1rem;
        }
        
        .form-card {
            padding: 1.5rem !important;
            margin: 0 1rem;
        }

        .modern-form-group {
            margin-bottom: 1.5rem;
        }

        .modern-submit-btn {
            width: 100% !important;
            padding: 1rem 2rem !important;
        }
    }

    @media (max-width: 576px) {
        .Container.col-md-8 {
            padding: 0;
        }
        
        .form-card {
            border-radius: var(--radius) !important;
            margin: 0;
        }
    }

    /* Efectos adicionales para mejorar la experiencia */
    .modern-input,
    .modern-select {
        position: relative;
    }

    .modern-input:focus + .valid-feedback,
    .modern-input:focus + .invalid-feedback,
    .modern-select:focus + .valid-feedback,
    .modern-select:focus + .invalid-feedback {
        display: block !important;
        animation: slideInFromLeft 0.3s ease-out;
    }

    /* Mejoras para iconos en labels */
    .modern-form-group label i {
        width: 20px;
        text-align: center;
        transition: var(--transition);
    }

    .modern-form-group:hover label i {
        transform: scale(1.1);
    }

    /* Efectos de loading para el formulario */
    .modern-form.submitting {
        pointer-events: none;
        opacity: 0.7;
    }

    .modern-form.submitting .modern-submit-btn {
        background: linear-gradient(135deg, var(--text-muted), var(--border-color)) !important;
    }

    .modern-form.submitting .modern-submit-btn::after {
        content: '';
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid transparent;
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-left: 10px;
    }

    /* Animaciones adicionales */
    @keyframes pulse {
        0%, 100% {
            opacity: 0.4;
            transform: translateX(-50%) scale(1);
        }
        50% {
            opacity: 0.8;
            transform: translateX(-50%) scale(1.2);
        }
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    /* Efectos de brillo en hover del botón */
    .modern-submit-btn:hover span {
        left: 100% !important;
    }

    /* Efectos mejorados para labels */
    .modern-form-group label {
        position: relative;
        z-index: 2;
    }

    .modern-form-group label::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary-color);
        transition: var(--transition);
    }

    .modern-form-group:hover label::after,
    .modern-form-group:focus-within label::after {
        width: 100%;
    }

    /* Mejoras para feedback de validación */
    .valid-feedback,
    .invalid-feedback {
        display: none;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius);
        font-weight: 500;
    }

    .valid-feedback {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .invalid-feedback {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .was-validated .form-control:valid ~ .valid-feedback,
    .was-validated .form-control:invalid ~ .invalid-feedback {
        display: block;
    }

    /* Efectos de hover mejorados */
    .modern-form-group:hover {
        transform: translateX(2px);
        transition: var(--transition);
    }

    /* Personalización del scrollbar si es necesario */
    .form-card::-webkit-scrollbar {
        width: 8px;
    }

    .form-card::-webkit-scrollbar-track {
        background: var(--bg-hover);
        border-radius: var(--radius);
    }

    .form-card::-webkit-scrollbar-thumb {
        background: var(--border-light);
        border-radius: var(--radius);
    }

    .form-card::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }
</style>

<script>
    // Disable form submissions if there are invalid fields
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            // Get the forms we want to add validation styles to
            var forms = document.getElementsByClassName('needs-validation');
            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else if(form.checkValidity() === true){
                        // Añadir efecto de loading al enviar
                        form.classList.add('submitting');
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);

        // Añadir efectos visuales mejorados
        document.addEventListener('DOMContentLoaded', function() {
            // Efecto de focus mejorado para inputs
            const inputs = document.querySelectorAll('.modern-input, .modern-select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateX(5px)';
                    this.parentElement.style.background = 'rgba(59, 130, 246, 0.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateX(0)';
                    this.parentElement.style.background = 'transparent';
                });

                // Validación en tiempo real mejorada
                input.addEventListener('input', function() {
                    if (this.checkValidity()) {
                        this.style.borderColor = 'var(--accent-emerald)';
                        updateProgressDots();
                    } else {
                        this.style.borderColor = 'var(--border-color)';
                    }
                });
            });

            // Animación de entrada secuencial para elementos del formulario
            const formGroups = document.querySelectorAll('.modern-form-group');
            formGroups.forEach((group, index) => {
                group.style.animationDelay = `${(index + 1) * 0.1}s`;
            });

            // Función para actualizar los indicadores de progreso
            function updateProgressDots() {
                const totalFields = document.querySelectorAll('.modern-input, .modern-select').length;
                const validFields = document.querySelectorAll('.modern-input:valid, .modern-select:valid').length;
                const progressDots = document.querySelectorAll('.progress-dot');
                
                // Calcular progreso
                const progress = Math.floor((validFields / totalFields) * 3);
                
                progressDots.forEach((dot, index) => {
                    if (index <= progress) {
                        dot.style.background = 'var(--primary-color)';
                        dot.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.3)';
                        dot.style.transform = 'scale(1.2)';
                    } else {
                        dot.style.background = 'var(--border-color)';
                        dot.style.boxShadow = 'none';
                        dot.style.transform = 'scale(1)';
                    }
                });
            }

            // Efecto de partículas en el background del formulario
            createFloatingParticles();
            
            // Inicializar tooltips para campos requeridos
            initializeTooltips();
        });

        // Función para crear partículas flotantes
        function createFloatingParticles() {
            const formCard = document.querySelector('.form-card');
            for (let i = 0; i < 5; i++) {
                const particle = document.createElement('div');
                particle.style.cssText = `
                    position: absolute;
                    width: ${Math.random() * 6 + 4}px;
                    height: ${Math.random() * 6 + 4}px;
                    background: var(--primary-color);
                    border-radius: 50%;
                    opacity: 0.1;
                    animation: float ${Math.random() * 3 + 2}s ease-in-out infinite;
                    animation-delay: ${Math.random() * 2}s;
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    pointer-events: none;
                    z-index: 0;
                `;
                formCard.appendChild(particle);
            }
        }

        // Función para inicializar tooltips
        function initializeTooltips() {
            const inputs = document.querySelectorAll('.modern-input[required], .modern-select[required]');
            inputs.forEach(input => {
                input.setAttribute('title', 'Este campo es obligatorio');
                input.addEventListener('invalid', function() {
                    this.style.animation = 'shake 0.5s ease-in-out';
                    setTimeout(() => {
                        this.style.animation = '';
                    }, 500);
                });
            });
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    })();
</script>

</body>
</html>