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

    /* Efectos para botones */
    .btn-primary:hover .btn-shine {
        left: 100% !important;
    }

    /* Estilos para el header de la página */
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

    /* Estilos para la tarjeta del formulario */
    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.01), rgba(147, 51, 234, 0.01));
        pointer-events: none;
    }

    /* Estilos para los inputs */
    .form-control:focus {
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }

    .form-control::placeholder {
        color: var(--text-muted) !important;
        opacity: 0.7 !important;
    }

    /* Estilos para las secciones del formulario */
    .form-section {
        position: relative;
    }

    .section-header {
        position: relative;
    }

    .section-header::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, var(--primary-color), var(--accent-purple), transparent);
        opacity: 0.3;
    }

    /* Estilos para labels */
    .form-group label {
        transition: var(--transition);
    }

    .form-group:hover label {
        color: var(--primary-color) !important;
    }

    /* Estilos responsive */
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
        }

        .form-actions {
            flex-direction: column !important;
            gap: 1rem !important;
            text-align: center;
        }

        .button-group {
            flex-direction: column !important;
            width: 100%;
        }

        .button-group .btn {
            width: 100% !important;
        }

        .action-info {
            justify-content: center !important;
        }
    }

    /* Mejoras visuales para selects */
    select.form-control {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e") !important;
        background-position: right 0.75rem center !important;
        background-repeat: no-repeat !important;
        background-size: 1.5em 1.5em !important;
        padding-right: 2.5rem !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
    }

    /* Estilos para feedback de validación */
    .valid-feedback, .invalid-feedback {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .form-control.is-valid {
        border-color: var(--accent-emerald) !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
    }

    .form-control.is-invalid {
        border-color: var(--accent-red) !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
    }

    /* Efectos de hover para las secciones */
    .form-section:hover .section-header h4 {
        color: var(--primary-color) !important;
        transition: var(--transition);
    }

    /* Estilos adicionales para mejorar la experiencia */
    .form-group {
        position: relative;
    }

    .form-group input:focus + .valid-feedback,
    .form-group input:focus + .invalid-feedback,
    .form-group select:focus + .valid-feedback,
    .form-group select:focus + .invalid-feedback {
        opacity: 1;
        transform: translateY(0);
        transition: all 0.3s ease;
    }

    /* Animación de carga para el botón de submit */
    .btn-primary:active {
        transform: scale(0.98) !important;
        transition: transform 0.1s ease !important;
    }

    /* Mejoras en la tipografía */
    .form-card h4 {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        font-weight: 600;
        letter-spacing: -0.025em;
    }

    .form-control {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        letter-spacing: 0.025em;
    }

    /* Efectos de gradiente sutil para inputs */
    .form-control:focus {
        background: linear-gradient(135deg, var(--bg-hover), var(--bg-card)) !important;
    }

    /* Estilo para el shimmer del header */
    .form-card > div:first-child {
        background-size: 200% 100% !important;
    }
</style>

<script>
    // Validación del formulario mejorada
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                        
                        // Encontrar el primer campo inválido y hacer scroll hacia él
                        const firstInvalidField = form.querySelector(':invalid');
                        if (firstInvalidField) {
                            firstInvalidField.scrollIntoView({ 
                                behavior: 'smooth', 
                                block: 'center' 
                            });
                            firstInvalidField.focus();
                        }
                    } else {
                        // Mostrar indicador de carga
                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.innerHTML = `
                                <i class="fas fa-spinner fa-spin"></i>
                                Registrando...
                            `;
                            submitBtn.disabled = true;
                        }
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

    // Animaciones de entrada para los elementos del formulario
    document.addEventListener('DOMContentLoaded', function() {
        // Animar las secciones del formulario
        const sections = document.querySelectorAll('.form-section');
        sections.forEach((section, index) => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                section.style.transition = 'all 0.6s ease-out';
                section.style.opacity = '1';
                section.style.transform = 'translateY(0)';
            }, (index + 1) * 200);
        });

        // Efecto de focus mejorado para inputs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
                this.parentElement.style.transition = 'transform 0.2s ease';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Validación en tiempo real
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });
    });

    // Función para prevenir el envío duplicado del formulario
    let isSubmitting = false;
    document.getElementById('frmTarget').addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return false;
        }
        isSubmitting = true;
    });

    // Formatear el costo por hora mientras se escribe
    document.getElementById('costoHr').addEventListener('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value.length > 0) {
            this.style.color = 'var(--accent-emerald)';
            this.style.fontWeight = '600';
        } else {
            this.style.color = 'var(--text-primary)';
            this.style.fontWeight = '500';
        }
    });

    // Formatear el teléfono mientras se escribe
    document.getElementById('telefono').addEventListener('input', function() {
        let value = this.value;
        if (value.length === 10) {
            this.style.color = 'var(--accent-emerald)';
            this.style.fontWeight = '600';
        } else {
            this.style.color = 'var(--text-primary)';
            this.style.fontWeight = '500';
        }
    });

    // Validación del email en tiempo real
    document.getElementById('correo').addEventListener('input', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailRegex.test(this.value)) {
            this.style.color = 'var(--accent-emerald)';
            this.style.fontWeight = '600';
        } else {
            this.style.color = 'var(--text-primary)';
            this.style.fontWeight = '500';
        }
    });
</script>

</body>
</html>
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
                    ">Completa la información para agregar un nuevo empleado</p>
                </div>
            </div>
            <a href="{{ url()->previous() }}" 
               class="btn btn-outline-secondary btn-lg"
               style="
                   border: 2px solid var(--border-color) !important;
                   color: var(--text-primary) !important;
                   background: transparent !important;
                   padding: 0.875rem 2rem !important;
                   font-weight: 600 !important;
                   border-radius: var(--radius) !important;
                   transition: var(--transition) !important;
                   animation: slideInFromRight 0.8s ease-out 0.6s both;
                   display: flex;
                   align-items: center;
                   gap: 0.5rem;
                   text-decoration: none;
               "
               onmouseover="this.style.transform='translateY(-2px)'; this.style.borderColor='var(--primary-color)'; this.style.color='var(--primary-color)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='var(--border-color)'; this.style.color='var(--text-primary)';">
                <i class="fas fa-arrow-left"></i>
                Volver
            </a>
        </div>
    </div>

    <!-- Formulario -->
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
                    background: linear-gradient(90deg, #1E3A8A, #3B82F6, #60A5FA);
                    background-size: 200% 100%;
                    animation: shimmer 3s infinite;
                "></div>

                <form action="{{URL::to('/registrarEmpleado')}}" 
                      class="needs-validation" 
                      name="frmTarget" 
                      id="frmTarget" 
                      method="post" 
                      enctype="multipart/form-data" 
                      novalidate>
                    {{csrf_field()}}

                    <!-- Información Personal -->
                    <div class="form-section" style="margin-bottom: 2.5rem;">
                        <div class="section-header" style="
                            display: flex;
                            align-items: center;
                            margin-bottom: 1.5rem;
                            padding-bottom: 1rem;
                            border-bottom: 2px solid var(--border-color);
                        ">
                            <div style="
                                background: linear-gradient(135deg, var(--accent-blue), #2563eb);
                                width: 40px;
                                height: 40px;
                                border-radius: var(--radius);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                margin-right: 1rem;
                                box-shadow: var(--shadow-sm);
                            ">
                                <i class="fas fa-user" style="color: white; font-size: 1rem;"></i>
                            </div>
                            <h4 style="
                                color: var(--text-primary);
                                font-weight: 600;
                                margin: 0;
                                font-size: 1.25rem;
                            ">Información Personal</h4>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="nombre" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-user" style="color: var(--primary-color); font-size: 0.75rem;"></i>
                                        Nombre
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="nombre" 
                                           placeholder="Ingresa nombre" 
                                           name="nombre" 
                                           required 
                                           value="{{ isset($data) ? $data['nombre'] : '' }}"
                                           style="
                                               background: var(--bg-hover);
                                               border: 2px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.875rem 1rem;
                                               font-weight: 500;
                                               transition: var(--transition);
                                           "
                                           onfocus="this.style.borderColor='var(--primary-color)'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="apPaterno" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-user-tag" style="color: var(--accent-teal); font-size: 0.75rem;"></i>
                                        Ap. Paterno
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="apPaterno" 
                                           placeholder="Ingresa apellido paterno" 
                                           name="apPaterno" 
                                           required 
                                           value="{{ isset($data) ? $data['apPaterno'] : '' }}"
                                           style="
                                               background: var(--bg-hover);
                                               border: 2px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.875rem 1rem;
                                               font-weight: 500;
                                               transition: var(--transition);
                                           "
                                           onfocus="this.style.borderColor='var(--accent-teal)'; this.style.boxShadow='0 0 0 3px rgba(20, 184, 166, 0.1)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="apMaterno" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-user-tag" style="color: var(--accent-purple); font-size: 0.75rem;"></i>
                                        Ap. Materno
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="apMaterno" 
                                           placeholder="Ingresa apellido materno" 
                                           name="apMaterno" 
                                           required 
                                           value="{{ isset($data) ? $data['apMaterno'] : '' }}"
                                           style="
                                               background: var(--bg-hover);
                                               border: 2px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.875rem 1rem;
                                               font-weight: 500;
                                               transition: var(--transition);
                                           "
                                           onfocus="this.style.borderColor='var(--accent-purple)'; this.style.boxShadow='0 0 0 3px rgba(147, 51, 234, 0.1)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="form-actions" style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding-top: 2rem;
                        border-top: 2px solid var(--border-color);
                        margin-top: 1rem;
                    ">
                        <div class="action-info" style="
                            color: var(--text-secondary);
                            font-size: 0.875rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-info-circle" style="color: var(--primary-color);"></i>
                            Todos los campos son obligatorios
                        </div>
                        
                        <div class="button-group" style="display: flex; gap: 1rem; align-items: center;">
                            <button type="button" 
                                    class="btn btn-outline-secondary btn-lg"
                                    onclick="window.location.href='{{ url()->previous() }}'"
                                    style="
                                        border: 2px solid var(--border-color) !important;
                                        color: var(--text-secondary) !important;
                                        background: transparent !important;
                                        padding: 0.875rem 2rem !important;
                                        font-weight: 600 !important;
                                        border-radius: var(--radius) !important;
                                        transition: var(--transition) !important;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    "
                                    onmouseover="this.style.borderColor='var(--accent-red)'; this.style.color='var(--accent-red)'; this.style.transform='translateY(-1px)';"
                                    onmouseout="this.style.borderColor='var(--border-color)'; this.style.color='var(--text-secondary)'; this.style.transform='translateY(0)';">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </button>
                            
                            <button type="submit" 
                                    class="btn btn-primary btn-lg"
                                    style="
                                        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                                        border: none !important;
                                        color: white !important;
                                        padding: 0.875rem 2.5rem !important;
                                        font-weight: 600 !important;
                                        border-radius: var(--radius) !important;
                                        box-shadow: var(--shadow-md) !important;
                                        transition: var(--transition) !important;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                        position: relative;
                                        overflow: hidden;
                                    "
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                                <i class="fas fa-save"></i>
                                Registrar Empleado
                                <div style="
                                    position: absolute;
                                    top: 0;
                                    left: -100%;
                                    width: 100%;
                                    height: 100%;
                                    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                                    transition: left 0.5s;
                                " class="btn-shine"></div>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="form-actions" style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding-top: 2rem;
                        border-top: 2px solid var(--border-color);
                        margin-top: 1rem;
                    ">
                        <div class="action-info" style="
                            color: var(--text-secondary);
                            font-size: 0.875rem;
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        ">
                            <i class="fas fa-info-circle" style="color: var(--primary-color);"></i>
                            Todos los campos son obligatorios
                        </div>
                        
                        <div class="button-group" style="display: flex; gap: 1rem; align-items: center;">
                            <button type="button" 
                                    class="btn btn-outline-secondary btn-lg"
                                    onclick="window.location.href='{{ url()->previous() }}'"
                                    style="
                                        border: 2px solid var(--border-color) !important;
                                        color: var(--text-secondary) !important;
                                        background: transparent !important;
                                        padding: 0.875rem 2rem !important;
                                        font-weight: 600 !important;
                                        border-radius: var(--radius) !important;
                                        transition: var(--transition) !important;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    "
                                    onmouseover="this.style.borderColor='var(--accent-red)'; this.style.color='var(--accent-red)'; this.style.transform='translateY(-1px)';"
                                    onmouseout="this.style.borderColor='var(--border-color)'; this.style.color='var(--text-secondary)'; this.style.transform='translateY(0)';">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </button>
                            
                            <button type="submit" 
                                    class="btn btn-primary btn-lg"
                                    style="
                                        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                                        border: none !important;
                                        color: white !important;
                                        padding: 0.875rem 2.5rem !important;
                                        font-weight: 600 !important;
                                        border-radius: var(--radius) !important;
                                        box-shadow: var(--shadow-md) !important;
                                        transition: var(--transition) !important;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                        position: relative;
                                        overflow: hidden;
                                    "
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                                <i class="fas fa-save"></i>
                                Registrar Empleado
                                <div style="
                                    position: absolute;
                                    top: 0;
                                    left: -100%;
                                    width: 100%;
                                    height: 100%;
                                    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                                    transition: left 0.5s;
                                " class="btn-shine"></div>
                            </button>
                        </div>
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

    /* Efectos para botones */
    .btn-primary:hover .btn-shine {
        left: 100% !important;
    }

    /* Estilos para el header de la página */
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

    /* Estilos para la tarjeta del formulario */
    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.01), rgba(147, 51, 234, 0.01));
        pointer-events: none;
    }

    /* Estilos para los inputs */
    .form-control:focus {
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    }

    .form-control::placeholder {
        color: var(--text-muted) !important;
        opacity: 0.7 !important;
    }

    /* Estilos para las secciones del formulario */
    .form-section {
        position: relative;
    }

    .section-header {
        position: relative;
    }

    .section-header::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, var(--primary-color), var(--accent-purple), transparent);
        opacity: 0.3;
    }

    /* Estilos para labels */
    .form-group label {
        transition: var(--transition);
    }

    .form-group:hover label {
        color: var(--primary-color) !important;
    }

    /* Estilos responsive */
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
        }

        .form-actions {
            flex-direction: column !important;
            gap: 1rem !important;
            text-align: center;
        }

        .button-group {
            flex-direction: column !important;
            width: 100%;
        }

        .button-group .btn {
            width: 100% !important;
        }

        .action-info {
            justify-content: center !important;
        }
    }

    /* Mejoras visuales para selects */
    select.form-control {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e") !important;
        background-position: right 0.75rem center !important;
        background-repeat: no-repeat !important;
        background-size: 1.5em 1.5em !important;
        padding-right: 2.5rem !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
    }

    /* Estilos para feedback de validación */
    .valid-feedback, .invalid-feedback {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .form-control.is-valid {
        border-color: var(--accent-emerald) !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
    }

    .form-control.is-invalid {
        border-color: var(--accent-red) !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
    }

    /* Efectos de hover para las secciones */
    .form-section:hover .section-header h4 {
        color: var(--primary-color) !important;
        transition: var(--transition);
    }

    /* Estilos adicionales para mejorar la experiencia */
    .form-group {
        position: relative;
    }

    .form-group input:focus + .valid-feedback,
    .form-group input:focus + .invalid-feedback,
    .form-group select:focus + .valid-feedback,
    .form-group select:focus + .invalid-feedback {
        opacity: 1;
        transform: translateY(0);
        transition: all 0.3s ease;
    }

    /* Animación de carga para el botón de submit */
    .btn-primary:active {
        transform: scale(0.98) !important;
        transition: transform 0.1s ease !important;
    }

    /* Mejoras en la tipografía */
    .form-card h4 {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        font-weight: 600;
        letter-spacing: -0.025em;
    }

    .form-control {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        letter-spacing: 0.025em;
    }

    /* Efectos de gradiente sutil para inputs */
    .form-control:focus {
        background: linear-gradient(135deg, var(--bg-hover), var(--bg-card)) !important;
    }

    /* Estilo para el shimmer del header */
    .form-card > div:first-child {
        background-size: 200% 100% !important;
    }
</style>

<script>
    // Validación del formulario mejorada
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                        
                        // Encontrar el primer campo inválido y hacer scroll hacia él
                        const firstInvalidField = form.querySelector(':invalid');
                        if (firstInvalidField) {
                            firstInvalidField.scrollIntoView({ 
                                behavior: 'smooth', 
                                block: 'center' 
                            });
                            firstInvalidField.focus();
                        }
                    } else {
                        // Mostrar indicador de carga
                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.innerHTML = `
                                <i class="fas fa-spinner fa-spin"></i>
                                Registrando...
                            `;
                            submitBtn.disabled = true;
                        }
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

    // Animaciones de entrada para los elementos del formulario
    document.addEventListener('DOMContentLoaded', function() {
        // Animar las secciones del formulario
        const sections = document.querySelectorAll('.form-section');
        sections.forEach((section, index) => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                section.style.transition = 'all 0.6s ease-out';
                section.style.opacity = '1';
                section.style.transform = 'translateY(0)';
            }, (index + 1) * 200);
        });

        // Efecto de focus mejorado para inputs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
                this.parentElement.style.transition = 'transform 0.2s ease';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Validación en tiempo real
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });
    });

    // Función para prevenir el envío duplicado del formulario
    let isSubmitting = false;
    document.getElementById('frmTarget').addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return false;
        }
        isSubmitting = true;
    });

    // Formatear el costo por hora mientras se escribe
    document.getElementById('costoHr').addEventListener('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value.length > 0) {
            this.style.color = 'var(--accent-emerald)';
            this.style.fontWeight = '600';
        } else {
            this.style.color = 'var(--text-primary)';
            this.style.fontWeight = '500';
        }
    });

    // Formatear el teléfono mientras se escribe
    document.getElementById('telefono').addEventListener('input', function() {
        let value = this.value;
        if (value.length === 10) {
            this.style.color = 'var(--accent-emerald)';
            this.style.fontWeight = '600';
        } else {
            this.style.color = 'var(--text-primary)';
            this.style.fontWeight = '500';
        }
    });

    // Validación del email en tiempo real
    document.getElementById('correo').addEventListener('input', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailRegex.test(this.value)) {
            this.style.color = 'var(--accent-emerald)';
            this.style.fontWeight = '600';
        } else {
            this.style.color = 'var(--text-primary)';
            this.style.fontWeight = '500';
        }
    });
</script>

</body>
</html>

                    <!-- Información de Contacto -->
                    <div class="form-section" style="margin-bottom: 2.5rem;">
                        <div class="section-header" style="
                            display: flex;
                            align-items: center;
                            margin-bottom: 1.5rem;
                            padding-bottom: 1rem;
                            border-bottom: 2px solid var(--border-color);
                        ">
                            <div style="
                                background: linear-gradient(135deg, var(--accent-teal), #0d9488);
                                width: 40px;
                                height: 40px;
                                border-radius: var(--radius);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                margin-right: 1rem;
                                box-shadow: var(--shadow-sm);
                            ">
                                <i class="fas fa-address-book" style="color: white; font-size: 1rem;"></i>
                            </div>
                            <h4 style="
                                color: var(--text-primary);
                                font-weight: 600;
                                margin: 0;
                                font-size: 1.25rem;
                            ">Información de Contacto</h4>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="correo" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-envelope" style="color: var(--accent-blue); font-size: 0.75rem;"></i>
                                        Correo Electrónico
                                    </label>
                                    <input type="email" 
                                           class="form-control" 
                                           id="correo" 
                                           placeholder="ejemplo@correo.com" 
                                           name="correo" 
                                           required 
                                           value="{{ isset($data) ? $data['correo'] : '' }}"
                                           style="
                                               background: var(--bg-hover);
                                               border: 2px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.875rem 1rem;
                                               font-weight: 500;
                                               transition: var(--transition);
                                           "
                                           onfocus="this.style.borderColor='var(--accent-blue)'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="telefono" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-phone" style="color: var(--accent-teal); font-size: 0.75rem;"></i>
                                        Teléfono
                                    </label>
                                    <input type="tel" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                           maxlength="10"
                                           pattern="[0-9]{10}" 
                                           class="form-control" 
                                           id="telefono" 
                                           placeholder="1234567890" 
                                           name="telefono" 
                                           required 
                                           value="{{ isset($data) ? $data['telefono'] : '' }}"
                                           style="
                                               background: var(--bg-hover);
                                               border: 2px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.875rem 1rem;
                                               font-weight: 500;
                                               transition: var(--transition);
                                           "
                                           onfocus="this.style.borderColor='var(--accent-teal)'; this.style.boxShadow='0 0 0 3px rgba(20, 184, 166, 0.1)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información Laboral -->
                    <div class="form-section" style="margin-bottom: 2.5rem;">
                        <div class="section-header" style="
                            display: flex;
                            align-items: center;
                            margin-bottom: 1.5rem;
                            padding-bottom: 1rem;
                            border-bottom: 2px solid var(--border-color);
                        ">
                            <div style="
                                background: linear-gradient(135deg, var(--accent-purple), #7c3aed);
                                width: 40px;
                                height: 40px;
                                border-radius: var(--radius);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                margin-right: 1rem;
                                box-shadow: var(--shadow-sm);
                            ">
                                <i class="fas fa-briefcase" style="color: white; font-size: 1rem;"></i>
                            </div>
                            <h4 style="
                                color: var(--text-primary);
                                font-weight: 600;
                                margin: 0;
                                font-size: 1.25rem;
                            ">Información Laboral</h4>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="costoHr" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-dollar-sign" style="color: var(--accent-emerald); font-size: 0.75rem;"></i>
                                        Costo por Hora
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                           id="costoHr" 
                                           placeholder="100" 
                                           name="costoHr" 
                                           required 
                                           value="{{ isset($data) ? $data['costoHr'] : '' }}"
                                           style="
                                               background: var(--bg-hover);
                                               border: 2px solid var(--border-color);
                                               color: var(--text-primary);
                                               border-radius: var(--radius);
                                               padding: 0.875rem 1rem;
                                               font-weight: 500;
                                               transition: var(--transition);
                                           "
                                           onfocus="this.style.borderColor='var(--accent-emerald)'; this.style.boxShadow='0 0 0 3px rgba(16, 185, 129, 0.1)';"
                                           onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="puesto" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-user-tie" style="color: var(--accent-orange); font-size: 0.75rem;"></i>
                                        Puesto
                                    </label>
                                    <select id="puesto" 
                                            class="form-control" 
                                            name="puesto" 
                                            required
                                            style="
                                                background: var(--bg-hover);
                                                border: 2px solid var(--border-color);
                                                color: var(--text-primary);
                                                border-radius: var(--radius);
                                                padding: 0.875rem 1rem;
                                                font-weight: 500;
                                                transition: var(--transition);
                                                cursor: pointer;
                                            "
                                            onfocus="this.style.borderColor='var(--accent-orange)'; this.style.boxShadow='0 0 0 3px rgba(251, 146, 60, 0.1)';"
                                            onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                        <?php 
                                        $puestos = json_decode(file_get_contents($baseAPSRAPI.'puestos'));
                                        foreach($puestos as $select) { 
                                            $selected = '';
                                            if(isset($data) && $data['puesto'] == $select->id_puesto) {
                                                $selected = 'selected';
                                            }
                                        ?>
                                            <option value="<?php echo($select->id_puesto);?>" <?php echo $selected; ?>>
                                                <?php echo($select->puesto);?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom: 1.5rem;">
                                    <label for="area" style="
                                        color: var(--text-primary);
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                        font-size: 0.875rem;
                                        text-transform: uppercase;
                                        letter-spacing: 0.05em;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.5rem;
                                    ">
                                        <i class="fas fa-building" style="color: var(--accent-blue); font-size: 0.75rem;"></i>
                                        Área
                                    </label>
                                    <select id="area" 
                                            class="form-control" 
                                            name="area" 
                                            required
                                            style="
                                                background: var(--bg-hover);
                                                border: 2px solid var(--border-color);
                                                color: var(--text-primary);
                                                border-radius: var(--radius);
                                                padding: 0.875rem 1rem;
                                                font-weight: 500;
                                                transition: var(--transition);
                                                cursor: pointer;
                                            "
                                            onfocus="this.style.borderColor='var(--accent-blue)'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)';"
                                            onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none';">
                                        <?php 
                                        $areas = json_decode(file_get_contents($baseAPSRAPI.'areas'));
                                        foreach($areas as $select) { 
                                            $selected = '';
                                            if(isset($data) && $data['area'] == $select->id_area) {
                                                $selected = 'selected';
                                            }
                                        ?>
                                            <option value="<?php echo($select->id_area);?>" <?php echo $selected; ?>>
                                                <?php echo($select->area);?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <div class="valid-feedback" style="color: var(--accent-emerald); font-weight: 500;">
                                        <i class="fas fa-check-circle"></i> Correcto
                                    </div>
                                    <div class="invalid-feedback" style="color: var(--accent-red); font-weight: 500;">
                                        <i class="fas fa-exclamation-circle"></i> Este campo es obligatorio
                                    </div>
                                </div>
                            </div>
                        </div>