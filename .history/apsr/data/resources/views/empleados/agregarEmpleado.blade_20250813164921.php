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
    <i class="fas fa-exclamation-circle" style="margin-right: 0.5rem;"></i>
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
            background: linear-gradient(90deg, #059669, #10b981, #34d399);
        "></div>
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <div style="
                    background: linear-gradient(135deg, var(--accent-emerald), #059669);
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
            <a href="javascript:history.back()" 
               class="btn btn-outline-secondary btn-lg"
               style="
                   background: var(--bg-hover) !important;
                   border: 1px solid var(--border-color) !important;
                   color: var(--text-primary) !important;
                   padding: 0.875rem 2rem !important;
                   font-weight: 600 !important;
                   border-radius: var(--radius) !important;
                   box-shadow: var(--shadow-sm) !important;
                   transition: var(--transition) !important;
                   animation: slideInFromRight 0.8s ease-out 0.6s both;
                   display: flex;
                   align-items: center;
                   gap: 0.5rem;
                   text-decoration: none;
               "
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)'; this.style.background='var(--bg-card)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)'; this.style.background='var(--bg-hover)';">
                <i class="fas fa-arrow-left"></i>
                Volver a Empleados
            </a>
        </div>
    </div>

    <!-- Formulario de registro -->
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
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
                    background: linear-gradient(90deg, #059669, #10b981, #34d399);
                    background-size: 200% 100%;
                    animation: shimmer 3s infinite;
                "></div>

                <form action="{{URL::to('/registrarEmpleado')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}

                    <!-- Información Personal -->
                    <div class="form-section" style="
                        background: var(--bg-hover);
                        border-radius: var(--radius-lg);
                        padding: 1.5rem;
                        margin-bottom: 2rem;
                        border: 1px solid var(--border-color);
                        animation: slideInFromLeft 0.6s ease-out 0.4s both;
                    ">
                        <h5 style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 1.5rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-user" style="color: var(--accent-emerald);"></i>
                            Información Personal
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="nombre" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-user" style="color: var(--accent-blue); margin-right: 0.5rem;"></i>
                                        Nombre:
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="nombre" 
                                           placeholder="Ingresa nombre" 
                                           name="nombre" 
                                           required 
                                           @if(isset($data)) value="{{$data['nombre']}}" @endif
                                           style="
                                               background: var(--bg-card);
                                               border: 1px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.75rem 1rem;
                                               transition: var(--transition);
                                               font-size: 0.95rem;
                                           "
                                           onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="apPaterno" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-user-tag" style="color: var(--accent-teal); margin-right: 0.5rem;"></i>
                                        Ap. Paterno:
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="apPaterno" 
                                           placeholder="Ingresa apellido paterno" 
                                           name="apPaterno" 
                                           required 
                                           @if(isset($data)) value="{{$data['apPaterno']}}" @endif
                                           style="
                                               background: var(--bg-card);
                                               border: 1px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.75rem 1rem;
                                               transition: var(--transition);
                                               font-size: 0.95rem;
                                           "
                                           onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="apMaterno" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-user-tag" style="color: var(--accent-purple); margin-right: 0.5rem;"></i>
                                        Ap. Materno:
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="apMaterno" 
                                           placeholder="Ingresa apellido materno" 
                                           name="apMaterno" 
                                           required 
                                           @if(isset($data)) value="{{$data['apMaterno']}}" @endif
                                           style="
                                               background: var(--bg-card);
                                               border: 1px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.75rem 1rem;
                                               transition: var(--transition);
                                               font-size: 0.95rem;
                                           "
                                           onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Contacto -->
                    <div class="form-section" style="
                        background: var(--bg-hover);
                        border-radius: var(--radius-lg);
                        padding: 1.5rem;
                        margin-bottom: 2rem;
                        border: 1px solid var(--border-color);
                        animation: slideInFromRight 0.6s ease-out 0.5s both;
                    ">
                        <h5 style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 1.5rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-address-card" style="color: var(--accent-blue);"></i>
                            Información de Contacto
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="correo" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-envelope" style="color: var(--accent-blue); margin-right: 0.5rem;"></i>
                                        Correo:
                                    </label>
                                    <input type="email" 
                                           class="form-control" 
                                           id="correo" 
                                           placeholder="Ingresa correo electrónico" 
                                           name="correo" 
                                           required 
                                           @if(isset($data)) value="{{$data['correo']}}" @endif
                                           style="
                                               background: var(--bg-card);
                                               border: 1px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.75rem 1rem;
                                               transition: var(--transition);
                                               font-size: 0.95rem;
                                           "
                                           onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="telefono" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-phone" style="color: var(--accent-teal); margin-right: 0.5rem;"></i>
                                        Teléfono:
                                    </label>
                                    <input type="tel" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                           maxlength="10"
                                           pattern="[0-9]{10}" 
                                           class="form-control" 
                                           id="telefono" 
                                           placeholder="Ingresa teléfono celular" 
                                           name="telefono" 
                                           required 
                                           @if(isset($data)) value="{{$data['telefono']}}" @endif
                                           style="
                                               background: var(--bg-card);
                                               border: 1px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.75rem 1rem;
                                               transition: var(--transition);
                                               font-size: 0.95rem;
                                           "
                                           onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información Laboral -->
                    <div class="form-section" style="
                        background: var(--bg-hover);
                        border-radius: var(--radius-lg);
                        padding: 1.5rem;
                        margin-bottom: 2rem;
                        border: 1px solid var(--border-color);
                        animation: slideInFromLeft 0.6s ease-out 0.6s both;
                    ">
                        <h5 style="
                            color: var(--text-primary);
                            font-weight: 600;
                            margin-bottom: 1.5rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-briefcase" style="color: var(--accent-purple);"></i>
                            Información Laboral
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="costoHr" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-dollar-sign" style="color: var(--accent-emerald); margin-right: 0.5rem;"></i>
                                        Costo X Hr:
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                           id="costoHr" 
                                           placeholder="Ingresa el costo por hora" 
                                           name="costoHr" 
                                           required 
                                           @if(isset($data)) value="{{$data['costoHr']}}" @endif
                                           style="
                                               background: var(--bg-card);
                                               border: 1px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.75rem 1rem;
                                               transition: var(--transition);
                                               font-size: 0.95rem;
                                           "
                                           onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="puesto" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-user-tie" style="color: var(--accent-purple); margin-right: 0.5rem;"></i>
                                        Puesto:
                                    </label>
                                    <select id="puesto" 
                                            class="form-control" 
                                            name="puesto"
                                            style="
                                                background: var(--bg-card);
                                                border: 1px solid var(--border-color);
                                                color: var(--text-primary);
                                                border-radius: var(--radius);
                                                padding: 0.75rem 1rem;
                                                transition: var(--transition);
                                                font-size: 0.95rem;
                                            "
                                            onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                            onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                        <?php 
                                        $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                                        foreach($puestos as $select) { 
                                            if(isset($data) && $data['puesto'] == $select->id_puesto){ ?>
                                                <option value="<?php echo($select->id_puesto);?>" selected><?php echo($select->puesto);?></option>
                                            <?php }else{ ?>  
                                                <option value="<?php echo($select->id_puesto);?>"><?php echo($select->puesto);?></option>
                                        <?php } } ?>
                                    </select>
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="area" style="
                                        color: var(--text-primary);
                                        font-weight: 500;
                                        margin-bottom: 0.5rem;
                                        display: block;
                                    ">
                                        <i class="fas fa-building" style="color: var(--accent-orange); margin-right: 0.5rem;"></i>
                                        Área:
                                    </label>
                                    <select id="area" 
                                            class="form-control" 
                                            name="area"
                                            style="
                                                background: var(--bg-card);
                                                border: 1px solid var(--border-color);
                                                color: var(--text-primary);
                                                border-radius: var(--radius);
                                                padding: 0.75rem 1rem;
                                                transition: var(--transition);
                                                font-size: 0.95rem;
                                            "
                                            onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 0.2rem rgba(5, 150, 105, 0.25)';"
                                            onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                        <?php 
                                        $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                                        foreach($areas as $select) { 
                                            if(isset($data) && $data['area'] == $select->id_area){ ?>
                                                <option value="<?php echo($select->id_area);?>" selected><?php echo($select->area);?></option>
                                            <?php }else{ ?>  
                                                <option value="<?php echo($select->id_area);?>"><?php echo($select->area);?></option>
                                        <?php } } ?>
                                    </select>
                                    <div class="valid-feedback" style="color: var(--accent-emerald);">Correcto.</div>
                                    <div class="invalid-feedback" style="color: var(--accent-red);">Este campo es obligatorio.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="d-flex justify-content-center gap-3" style="
                        animation: slideInFromBottom 0.6s ease-out 0.7s both;
                        margin-top: 2rem;
                    ">
                        <button type="submit" 
                                class="btn btn-primary btn-lg"
                                style="
                                    background: linear-gradient(135deg, var(--accent-emerald), #059669) !important;
                                    border: none !important;
                                    padding: 0.875rem 2.5rem !important;
                                    font-weight: 600 !important;
                                    border-radius: var(--radius) !important;
                                    box-shadow: var(--shadow-md) !important;
                                    transition: var(--transition) !important;
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    font-size: 1rem;
                                "
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                            <i class="fas fa-save"></i>
                            Registrar Empleado
                        </button>
                        
                        <button type="reset" 
                                class="btn btn-outline-secondary btn-lg"
                                style="
                                    background: var(--bg-hover) !important;
                                    border: 1px solid var(--border-color) !important;
                                    color: var(--text-primary) !important;
                                    padding: 0.875rem 2rem !important;
                                    font-weight: 600 !important;
                                    border-radius: var(--radius) !important;
                                    box-shadow: var(--shadow-sm) !important;
                                    transition: var(--transition) !important;
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    font-size: 1rem;
                                "
                                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='var(--shadow-md)'; this.style.background='var(--bg-card)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)'; this.style.background='var(--bg-hover)';">
                            <i class="fas fa-redo"></i>
                            Limpiar Formulario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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
                        // Mostrar loading
                        const submitBtn = form.querySelector('button[type="submit"]');
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registrando...';
                        submitBtn.disabled = true;
                    }
                    form.classList.add('was-validated');
                }, false);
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
        background: linear-gradient(135deg, rgba(5, 150, 105, 0.02), rgba(16, 185, 129, 0.02));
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
        height: 100%;
        background: linear-gradient(135deg, rgba(5, 150, 105, 0.01), rgba(52, 211, 153, 0.01));
        pointer-events: none;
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

    /* Efectos hover para las secciones del formulario */
    .form-section {
        transition: var(--transition);
    }

    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    /* Estilos mejorados para los campos de formulario */
    .form-control:focus {
        border-color: var(--accent-emerald) !important;
        box-shadow: 0 0 0 0.2rem rgba(5, 150, 105, 0.25) !important;
    }

    .form-control.is-valid {
        border-color: var(--accent-emerald) !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23059669' d='m2.3 6.73.5-.04L4.7 4.74l1.49-1.49.7-.04.04-.7L5.45 3.99 3.99 5.45l-.72-.72-.04.7z'/%3e%3c/svg%3e") !important;
    }

    .form-control.is-invalid {
        border-color: var(--accent-red) !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6 2.4 2.4M8.2 4.6l-2.4 2.4'/%3e%3c/svg%3e") !important;
    }

    /* Estilos para los select */
    select.form-control {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'%3e%3cpath fill='%23667eea' d='M2 0L0 2h4zm0 5L0 3h4z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
    }

    /* Efectos para los botones */
    .btn {
        position: relative;
        overflow: hidden;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.3s, height 0.3s;
    }

    .btn:hover::before {
        width: 300px;
        height: 300px;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem !important;
        }
        
        .page-header .d-flex {
            flex-direction: column !important;
            gap: 1rem;
            text-align: center;
        }
        
        .form-card {
            padding: 1.5rem !important;
            margin: 0 1rem;
        }

        .form-section {
            padding: 1rem !important;
            margin-bottom: 1.5rem !important;
        }

        .d-flex.justify-content-center {
            flex-direction: column !important;
            gap: 1rem !important;
        }

        .btn-lg {
            width: 100% !important;
            justify-content: center !important;
        }
    }

    @media (max-width: 576px) {
        .col-md-4,
        .col-md-6 {
            margin-bottom: 1rem;
        }

        .form-section h5 {
            font-size: 1.1rem !important;
            text-align: center;
        }

        .page-header h2 {
            font-size: 1.5rem !important;
        }

        .page-header p {
            font-size: 0.9rem !important;
        }
    }

    /* Animación de carga para el formulario */
    .form-section {
        opacity: 0;
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .form-section:nth-child(1) { animation-delay: 0.1s; }
    .form-section:nth-child(2) { animation-delay: 0.2s; }
    .form-section:nth-child(3) { animation-delay: 0.3s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Estilos mejorados para los iconos */
    .form-section h5 i,
    label i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
    }

    /* Efecto de pulsación en los botones */
    .btn:active {
        transform: scale(0.98) !important;
    }

    /* Mejora visual para el estado disabled del botón */
    .btn:disabled {
        opacity: 0.6;
        transform: none !important;
        box-shadow: none !important;
    }

    /* Estilos para los mensajes de validación */
    .valid-feedback,
    .invalid-feedback {
        font-size: 0.875rem;
        font-weight: 500;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .valid-feedback::before {
        content: "✓";
        font-weight: bold;
    }

    .invalid-feedback::before {
        content: "⚠";
        font-weight: bold;
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--bg-hover);
        border-radius: var(--radius);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--border-light);
        border-radius: var(--radius);
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }

    /* Efecto de focus mejorado para los campos */
    .form-group {
        position: relative;
    }

    .form-control:focus + label,
    .form-control:not(:placeholder-shown) + label {
        transform: translateY(-1px);
        font-size: 0.875rem;
        color: var(--accent-emerald);
    }

    /* Estilo para campos requeridos */
    label[for] {
        position: relative;
    }

    input[required] + .valid-feedback::after,
    select[required] + .valid-feedback::after {
        content: "*";
        color: var(--accent-red);
        margin-left: 0.25rem;
    }
</style>

</body>
</html>        }, false);
    })();

    // Animación para los campos cuando reciben focus
    document.querySelectorAll('.form-control').forEach(function(element) {
        element.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
            this.parentElement.style.transition = 'var(--transition)';
        });
        
        element.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });

    // Validación en tiempo real
    document.querySelectorAll('input[required], select[required]').forEach(function(element) {
        element.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
    });

    // Efecto de escritura en los placeholders
    function typeWriter(element, text, speed = 100) {
        let i = 0;
        element.placeholder = '';
        function typing() {
            if (i < text.length) {
                element.placeholder += text.charAt(i);
                i++;
                setTimeout(typing, speed);
            }
        }
        typing();
    }

    // Aplicar efecto de escritura a los placeholders después de un delay
    setTimeout(function() {
        const placeholders = [
            { element: document.getElementById('nombre'), text: 'Ingresa nombre' },
            { element: document.getElementById('apPaterno'), text: 'Ingresa apellido paterno' },
            { element: document.getElementById('apMaterno'), text: 'Ingresa apellido materno' },
            { element: document.getElementById('correo'), text: 'Ingresa correo electrónico' },
            { element: document.getElementById('telefono'), text: 'Ingresa teléfono celular' },
            { element: document.getElementById('costoHr'), text: 'Ingresa el costo por hora' }
        ];

        placeholders.forEach(function(item, index) {
            if (item.element && item.element.value === '') {
                setTimeout(function() {
                    typeWriter(item.element, item.text, 80);
                }, index * 200);
            }
        });
    }, 1000);

    // Formato automático para el teléfono
    document.getElementById('telefono').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 6) {
            value = value.replace(/(\d{3})(\d{3})(\d{0,4})/, '$1-$2-$3');
        } else if (value.length >= 3) {
            value = value.replace(/(\d{3})(\d{0,3})/, '$1-$2');
        }
        // Restaurar solo números para el envío
        setTimeout(() => {
            e.target.value = e.target.value.replace(/\D/g, '');
        }, 1000);
    });

    // Formato automático para el costo por hora
    document.getElementById('costoHr').addEventListener('input', function(e) {
        let value = parseFloat(e.target.value);
        if (!isNaN(value)) {
            this.style.color = 'var(--accent-emerald)';
            this.style.fontWeight = '600';
        } else {
            this.style.color = 'var(--text-primary)';
            this.style.fontWeight = 'normal';
        }
    });