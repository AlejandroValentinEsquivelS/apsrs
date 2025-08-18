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
                    ">Completa los datos para agregar un nuevo empleado al sistema</p>
                </div>
            </div>
            <a type="button" 
               class="btn btn-secondary btn-lg" 
               href="{{ route('empleados.index')}}" 
               style="
                   background: linear-gradient(135deg, var(--text-muted), var(--text-secondary)) !important;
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
                   color: white !important;
                   text-decoration: none !important;
               "
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                <i class="fas fa-arrow-left"></i>
                Volver a Lista
            </a>
        </div>
    </div>

    <div class="row">
        <div class="Container col-md-2">
        </div>

        <div class="Container col-md-8">
            <!-- Formulario Card -->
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
                    background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
                    background-size: 200% 100%;
                    animation: shimmer 3s infinite;
                "></div>
                
                <form action="{{URL::to('/registrarEmpleado')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}

                    @if(isset($data))

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.1s both;">
                        <label for="nombre" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-user" style="color: var(--primary-color);"></i>
                            Nombre:
                        </label>
                        <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required value="{{$data['nombre']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.2s both;">
                        <label for="apPaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-id-badge" style="color: var(--accent-blue);"></i>
                            Ap. Paterno:
                        </label>
                        <input type="text" class="form-control" id="apPaterno" placeholder="Ingresa apellido paterno" name="apPaterno" required value="{{$data['apPaterno']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.3s both;">
                        <label for="apMaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-id-badge" style="color: var(--accent-teal);"></i>
                            Ap. Materno:
                        </label>
                        <input type="text" class="form-control" id="apMaterno" placeholder="Ingresa apellido materno" name="apMaterno" required value="{{$data['apMaterno']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.4s both;">
                        <label for="correo" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-envelope" style="color: var(--accent-purple);"></i>
                            Correo:
                        </label>
                        <input type="email" class="form-control" id="correo" placeholder="Ingresa correo electrónico" name="correo" required value="{{$data['correo']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.5s both;">
                        <label for="telefono" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-phone" style="color: var(--accent-emerald);"></i>
                            Teléfono:
                        </label>
                        <input type="tel" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                         maxlength="10"
                         pattern="[0-9]{10}" class="form-control" id="telefono" placeholder="Ingresa teléfono celular" name="telefono" required value="{{$data['telefono']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.6s both;">
                        <label for="costoHr" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-dollar-sign" style="color: var(--accent-orange);"></i>
                            Costo X Hr:
                        </label>
                        <input type="number" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        id="costoHr" placeholder="Ingresa el costo por hora" name="costoHr" required value="{{$data['costoHr']}}" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.7s both;">
                        <label for="puesto" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-briefcase" style="color: var(--accent-red);"></i>
                            Puesto:
                        </label>
                        <select id="puesto" class="form-control" name="puesto" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                            cursor: pointer;
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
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
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 2rem; animation: slideInFromLeft 0.6s ease-out 0.8s both;">
                        <label for="area" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-building" style="color: var(--accent-yellow);"></i>
                            Área:
                        </label>
                        <select id="area" class="form-control" name="area" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                            cursor: pointer;
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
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
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    @else

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.1s both;">
                        <label for="nombre" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-user" style="color: var(--primary-color);"></i>
                            Nombre:
                        </label>
                        <input type="text" class="form-control" id="nombre" placeholder="Ingresa nombre" name="nombre" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.2s both;">
                        <label for="apPaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-id-badge" style="color: var(--accent-blue);"></i>
                            Ap. Paterno:
                        </label>
                        <input type="text" class="form-control" id="apPaterno" placeholder="Ingresa apellido paterno" name="apPaterno" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.3s both;">
                        <label for="apMaterno" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-id-badge" style="color: var(--accent-teal);"></i>
                            Ap. Materno:
                        </label>
                        <input type="text" class="form-control" id="apMaterno" placeholder="Ingresa apellido materno" name="apMaterno" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.4s both;">
                        <label for="correo" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-envelope" style="color: var(--accent-purple);"></i>
                            Correo:
                        </label>
                        <input type="email" class="form-control" id="correo" placeholder="Ingresa correo electrónico" name="correo" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.5s both;">
                        <label for="telefono" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-phone" style="color: var(--accent-emerald);"></i>
                            Teléfono:
                        </label>
                        <input type="tel"  oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        maxlength="10"
                        pattern="[0-9]{10}" class="form-control" id="telefono" placeholder="Ingresa teléfono celular" name="telefono" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.6s both;">
                        <label for="costoHr" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-dollar-sign" style="color: var(--accent-orange);"></i>
                            Costo X Hr:
                        </label>
                        <input type="number" class="form-control"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                        id="costoHr" placeholder="Ingresa el costo por hora" name="costoHr" required style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 1.5rem; animation: slideInFromLeft 0.6s ease-out 0.7s both;">
                        <label for="puesto" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-briefcase" style="color: var(--accent-red);"></i>
                            Puesto:
                        </label>
                        <select id="puesto" class="form-control" name="puesto" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                            cursor: pointer;
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                            <?php 
                            $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                            foreach($puestos as $select) { ?>
                                <option value="<?php echo($select->id_puesto);?>"><?php echo($select->puesto);?></option>
                            <?php } ?>
                        </select>
                        <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 2rem; animation: slideInFromLeft 0.6s ease-out 0.8s both;">
                        <label for="area" style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            font-size: 0.875rem;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        ">
                            <i class="fas fa-building" style="color: var(--accent-yellow);"></i>
                            Área:
                        </label>
                        <select id="area" class="form-control" name="area" style="
                            background: var(--bg-hover);
                            border: 2px solid var(--border-color);
                            color: var(--text-primary);
                            border-radius: var(--radius);
                            padding: 0.875rem 1rem;
                            font-size: 1rem;
                            font-weight: 500;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                            cursor: pointer;
                        " onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 0.2rem rgba(59, 130, 246, 0.25)';" onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                            <?php 
                            $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                            foreach($areas as $select) { ?>
                                <option value="<?php echo($select->id_area);?>"><?php echo($select->area);?></option>
                            <?php } ?>
                        </select><div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Correcto.
                        </div>
                        <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                            <i class="fas fa-exclamation-triangle"></i> Este campo es obligatorio.
                        </div>
                    </div>

                    @endif

                    <!-- Botón de registro -->
                    <div style="text-align: center; margin-top: 2rem; animation: slideInFromBottom 0.6s ease-out 0.9s both;">
                        <button type="submit" class="btn btn-primary btn-lg" style="
                            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                            border: none !important;
                            padding: 1rem 3rem !important;
                            font-weight: 700 !important;
                            font-size: 1.125rem !important;
                            border-radius: var(--radius-lg) !important;
                            box-shadow: var(--shadow-lg) !important;
                            transition: var(--transition) !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.05em !important;
                            display: inline-flex;
                            align-items: center;
                            gap: 0.75rem;
                            color: white !important;
                        " onmouseover="this.style.transform='translateY(-3px) scale(1.02)'; this.style.boxShadow='var(--shadow-xl)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='var(--shadow-lg)';">
                            <i class="fas fa-user-plus"></i>
                            Registrar Empleado
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animaciones */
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

    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    /* Efectos adicionales para el formulario */
    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.01), rgba(147, 51, 234, 0.01));
        pointer-events: none;
        z-index: 0;
    }

    .form-card > form {
        position: relative;
        z-index: 1;
    }

    /* Estilos para inputs con focus mejorado */
    .form-control:focus {
        outline: none !important;
    }

    .form-control::placeholder {
        color: var(--text-muted) !important;
        opacity: 0.7;
    }

    /* Mejoras para select */
    select.form-control option {
        background: var(--bg-card);
        color: var(--text-primary);
        padding: 0.5rem;
    }

    /* Estilos responsivos */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem !important;
        }
        
        .page-header .d-flex {
            flex-direction: column !important;
            gap: 1rem;
        }
        
        .form-card {
            padding: 1.5rem !important;
            margin: 1rem !important;
        }

        .Container.col-md-8 {
            padding: 0 !important;
        }

        .form-group label {
            font-size: 0.8rem !important;
        }

        .form-control {
            padding: 0.75rem 1rem !important;
            font-size: 0.9rem !important;
        }

        button[type="submit"] {
            padding: 0.875rem 2rem !important;
            font-size: 1rem !important;
        }
    }

    /* Mejoras visuales para la validación */
    .was-validated .form-control:valid {
        border-color: var(--accent-emerald) !important;
        background-image: none !important;
    }

    .was-validated .form-control:invalid {
        border-color: var(--accent-red) !important;
        background-image: none !important;
    }

    .valid-feedback,
    .invalid-feedback {
        display: flex !important;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    /* Efectos hover para labels */
    .form-group label:hover {
        color: var(--primary-color) !important;
        transition: var(--transition);
    }

    /* Mejora visual para el botón */
    button[type="submit"]:active {
        transform: translateY(-1px) scale(0.98) !important;
    }

    /* Estilos para el header de página */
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

    /* Efecto de glow sutil en inputs focus */
    .form-control:focus {
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        50% {
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
        }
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
                    }
                    form.classList.add('was-validated');
                }, false);
            });

            // Agregar animación de entrada progresiva para los campos
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateX(-30px)';
                setTimeout(() => {
                    group.style.transition = 'all 0.6s ease-out';
                    group.style.opacity = '1';
                    group.style.transform = 'translateX(0)';
                }, (index + 1) * 100);
            });

            // Efecto de focus mejorado
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.01)';
                    this.parentElement.style.transition = 'transform 0.3s ease';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        }, false);
    })();
</script>

</body>
</html>