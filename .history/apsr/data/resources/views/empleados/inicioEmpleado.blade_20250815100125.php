@include('includes.header')
<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

//Cambios en grafica 2
$CTotal = 0;
$UFinal = 0;
?>

<?php
// Grafica uno, detalle de utilidad
$grafica_uno = json_decode(file_get_contents($baseAPSRAPI . 'grafica/detalle/utilidad/' . $idProyecto));
?>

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
        <div class="d-flex align-items-center justify-content-center">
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
                    <i class="fas fa-chart-line" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h2 style="
                        color: var(--text-primary);
                        font-weight: 700;
                        margin: 0;
                        font-size: 1.8rem;
                        animation: slideInFromLeft 0.8s ease-out 0.4s both;
                    ">Análisis de Utilidad del Proyecto</h2>
                    <p style="
                        color: var(--text-secondary);
                        margin: 0;
                        font-size: 1rem;
                        animation: slideInFromLeft 0.8s ease-out 0.5s both;
                    ">Detalle completo de costos, tiempos y rentabilidad</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de tiempo total por empleado -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="table-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.3s both;
            ">
                <div class="section-header" style="
                    text-align: center;
                    margin-bottom: 2rem;
                    padding-bottom: 1rem;
                    border-bottom: 2px solid var(--border-color);
                ">
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 0.5rem;
                    ">
                        <i class="fas fa-clock" style="color: var(--accent-blue);"></i>
                        Tiempo total por empleado
                    </h3>
                </div>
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
                                ">Descripción</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Empleado</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Tiempo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $utilidad = json_decode(file_get_contents($baseAPSRAPI . 'detalleUtilidad/' . $idProyecto));
                            $ingresoProyecto = 0;
                            $sumah = 0;
                            $sumam = 0;
                            $sumas = 0;
                            $id[] = "";
                            $idpuente = 0;
                            $cont = 1;
                            foreach ($utilidad as $key) {
                                $tiempo = $key->tiempo;
                                $tiempoSin_ = str_replace("-", " ", $tiempo);
                                $cadena = explode("-", $tiempo);
                                if (isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])) {
                                    $horas = $cadena[0];
                                    $min = $cadena[2];
                                    $seg = $cadena[4];
                                    $sumah = $sumah + $horas;
                                    $sumam = $sumam + $min;
                                    $sumas = $sumas + $seg;
                                    $nombre = $key->empleado;
                                    $apellido = $key->apellido;
                                    $nombreCompleto = $nombre . " " . $apellido;
                                    $ingresoProyecto = $key->costo;
                                    $id[] = $key->id_empleado;
                                } else {
                                    continue;
                                }
                            ?>
                            <tr style="
                                border-bottom: 1px solid var(--border-color);
                                transition: var(--transition);
                                animation: slideInFromLeft 0.5s ease-out both;
                                animation-delay: <?php echo ($cont * 0.05); ?>s;
                            " 
                            onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(5px)';"
                            onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-secondary);
                                "><?php echo ($cont); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 500;
                                    color: var(--text-primary);
                                "><?php echo ($key->nombre); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                "><?php echo ($key->descripcion); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                "><?php echo ($nombreCompleto); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                    font-family: 'Monaco', 'Courier New', monospace;
                                "><?php echo ($tiempoSin_); ?></td>
                            </tr>
                            <?php
                                $cont++;
                            } ?>
                        </tbody>
                        <tfoot style="
                            background: var(--bg-hover);
                            border-top: 2px solid var(--border-color);
                        ">
                            <tr>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-primary);
                                    font-weight: 700;
                                ">Total</th>
                                <th style="padding: 1.25rem 1rem;"></th>
                                <th style="padding: 1.25rem 1rem;"></th>
                                <th style="padding: 1.25rem 1rem;"></th>
                                <th style="padding: 1.25rem 1rem;">
                                    <?php
                                    if ($sumas >= 60) {
                                        $division = $sumas / 60;
                                        $divEntera = floor($division);
                                        $residuo = $sumas % 60;
                                        $sumas = $residuo;
                                        $sumam = $sumam + $divEntera;
                                    }
                                    if ($sumam >= 60) {
                                        $divisionm = $sumam / 60;
                                        $divEnteram = floor($divisionm);
                                        $residuom = $sumam % 60;
                                        $sumam = $residuom;
                                        $sumah = $sumah + $divEnteram;
                                    }
                                    ?>
                                    <p style="
                                        color: var(--accent-emerald);
                                        font-weight: 700;
                                        margin: 0;
                                        font-family: 'Monaco', 'Courier New', monospace;
                                    ">
                                        <?php echo ($sumah . " horas, ");
                                              echo ($sumam . " minutos, ");
                                              echo ($sumas . " segundos. "); ?>
                                    </p>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Botón para gráfica -->
                <div class="chart-actions" style="
                    margin-top: 2rem;
                    padding-top: 1rem;
                    border-top: 1px solid var(--border-color);
                    text-align: center;
                ">
                    <button type="button" 
                            class="btn btn-primary" 
                            data-toggle="modal" 
                            data-target="#graficaDetalleUtilidad"
                            style="
                                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                                border: none !important;
                                padding: 0.875rem 2rem !important;
                                font-weight: 600 !important;
                                border-radius: var(--radius) !important;
                                box-shadow: var(--shadow-md) !important;
                                transition: var(--transition) !important;
                                display: inline-flex;
                                align-items: center;
                                gap: 0.5rem;
                            "
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                        <i class="fas fa-chart-bar"></i>
                        Ver Gráfica de Costos
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de costo total -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="table-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.5s both;
            ">
                <div class="section-header" style="
                    text-align: center;
                    margin-bottom: 2rem;
                    padding-bottom: 1rem;
                    border-bottom: 2px solid var(--border-color);
                ">
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 0.5rem;
                    ">
                        <i class="fas fa-dollar-sign" style="color: var(--accent-emerald);"></i>
                        Costo Total
                    </h3>
                </div>
                <div class="table-responsive">
                    <table id="exampleDos" class="table table-hover" style="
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
                                ">Empleado</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Total Tiempo</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Horas</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Costo por Hora</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Costo total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $contador = 1;
                            $unico = array_unique($id);
                            $longitud = count($unico);
                            $costoTotalAcumulado = 0;
                            foreach ($unico as $key) {
                                $sumahe = 0;
                                $sumame = 0;
                                $sumase = 0;
                                $horastotales = 0;
                                $horastotalesm = 0;
                                $horastotales = 0;
                                $costoTotal = 0;
                                $utilidadPerdida = 0;
                                $horastotalestruncar = 0;
                                $costoPorhora = 0;
                                $idUnico = (int) $key;
                                if ($idUnico != 0) {
                                    $utilidadEmpleado = json_decode(file_get_contents($baseAPSRAPI . 'detalleUtilidadEmpleado/' . $idProyecto . '/' . $idUnico));
                                    foreach ($utilidadEmpleado as $key) {
                                        $tiempo = $key->tiempo;
                                        $tiempoSin_ = str_replace("-", " ", $tiempo);
                                        $cadena = explode("-", $tiempo);
                                        if (isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])) {
                                            $horas = $cadena[0];
                                            $min = $cadena[2];
                                            $seg = $cadena[4];
                                            $sumahe = $sumahe + $horas;
                                            $sumame = $sumame + $min;
                                            $sumase = $sumase + $seg;
                                            $nombre = $key->empleado;
                                            $apellido = $key->apellido;
                                            $nombreCompleto = $nombre . " " . $apellido;
                                            if ($sumase >= 60) {
                                                $division = $sumase / 60;
                                                $divEntera = floor($division);
                                                $residuo = $sumase % 60;
                                                $sumase = $residuo;
                                                $sumame = $sumame + $divEntera;
                                            }
                                            if ($sumame >= 60) {
                                                $divisionm = $sumame / 60;
                                                $divEnteram = floor($divisionm);
                                                $residuom = $sumame % 60;
                                                $sumame = $residuom;
                                                $sumahe = $sumahe + $divEnteram;
                                            }
                                            $horastotaless = ($sumase / 3600);
                                            $horastotalesm = ($sumame / 60);
                                            $horastotales = $sumahe + $horastotaless + $horastotalesm;
                                            $horastotalestruncar = round($horastotales, 2, PHP_ROUND_HALF_DOWN);
                                            $costoPorhora = $key->costoHr;
                                            $costoTotal = $costoPorhora * $horastotalestruncar;
                                            $costoTotalAcumulado = $costoTotalAcumulado + $costoTotal;
                                            $utilidadPerdida = $ingresoProyecto - $costoTotalAcumulado;
                                        } else {
                                            continue;
                                        }
                                    }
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
                                "><?php echo ($contador) ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 500;
                                    color: var(--text-primary);
                                "><?php echo ($nombreCompleto) ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                    font-family: 'Monaco', 'Courier New', monospace;
                                "><?php echo ($sumahe . " horas, " . $sumame . " minutos, " . $sumase . " segundos.") ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--text-secondary);
                                    font-weight: 600;
                                "><?php echo ($horastotalestruncar) ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--accent-emerald);
                                    font-weight: 600;
                                ">$<?php echo number_format($costoPorhora, 2) ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--accent-emerald);
                                    font-weight: 700;
                                    font-size: 1.1rem;
                                "><?php echo ("$ " . number_format($costoTotal)) ?></td>
                            </tr>
                            <?php
                                    $contador++;
                                }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Utilidad/Pérdida y Estatus -->
    <div class="row">
        <div class="col-md-8">
            <!-- Tabla de Utilidad/Pérdida -->
            <div class="table-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.7s both;
                margin-bottom: 2rem;
            ">
                <div class="section-header" style="
                    text-align: center;
                    margin-bottom: 2rem;
                    padding-bottom: 1rem;
                    border-bottom: 2px solid var(--border-color);
                ">
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 0.5rem;
                    ">
                        <i class="fas fa-balance-scale" style="color: var(--accent-purple);"></i>
                        Utilidad / Pérdida
                    </h3>
                </div>
                <div class="table-responsive">
                    <table id="exampleUtilidadPerdida" class="table table-hover" style="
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
                                ">Ingreso proyecto</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Costo total</th>
                                <th style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-primary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Utilidad / Pérdida</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cont = 1;
                            $utilidadFinal = json_decode(file_get_contents($baseAPSRAPI . 'consultarUtilidadProyecto/' . $idProyecto));
                            foreach ($utilidadFinal as $key) {
                                //Cambios en la grafica 2
                                $CTotal = $key->costo_total;
                                $UFinal = $key->utilidad;
                            ?>
                            <tr style="
                                border-bottom: 1px solid var(--border-color);
                                transition: var(--transition);
                            " 
                            onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(5px)';"
                            onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">
                                <td style="
                                    padding: 1.25rem 1rem;
                                    font-weight: 600;
                                    color: var(--text-secondary);
                                "><?php echo ($cont); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--accent-blue);
                                    font-weight: 700;
                                    font-size: 1.1rem;
                                "><?php echo ("$ "  . number_format($ingresoProyecto)); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: var(--accent-red);
                                    font-weight: 700;
                                    font-size: 1.1rem;
                                "><?php echo ("$ "  . number_format($CTotal)); ?></td>
                                <td style="
                                    padding: 1.25rem 1rem;
                                    color: <?php echo ($UFinal >= 0) ? 'var(--accent-emerald)' : 'var(--accent-red)'; ?>;
                                    font-weight: 700;
                                    font-size: 1.2rem;
                                "><?php echo ("$ "  . number_format($UFinal)); ?></td>
                            </tr>
                            <?php
                                $cont++;
                            } ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Botón para gráfica de utilidad -->
                <div class="chart-actions" style="
                    margin-top: 2rem;
                    padding-top: 1rem;
                    border-top: 1px solid var(--border-color);
                    text-align: center;
                ">
                    <button type="button" 
                            class="btn btn-primary" 
                            data-toggle="modal" 
                            data-target="#graficaDos"
                            style="
                                background: linear-gradient(135deg, var(--accent-purple), #7c3aed) !important;
                                border: none !important;
                                padding: 0.875rem 2rem !important;
                                font-weight: 600 !important;
                                border-radius: var(--radius) !important;
                                box-shadow: var(--shadow-md) !important;
                                transition: var(--transition) !important;
                                display: inline-flex;
                                align-items: center;
                                gap: 0.5rem;
                            "
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-lg)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                        <i class="fas fa-chart-pie"></i>
                        Ver Análisis de Utilidad
                    </button>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Estatus del Proyecto -->
            <div class="status-card" style="
                background: var(--bg-card);
                border-radius: var(--radius-lg);
                padding: 2rem;
                box-shadow: var(--shadow-md);
                border: 1px solid var(--border-color);
                animation: slideInFromBottom 0.8s ease-out 0.9s both;
                height: fit-content;
            ">
                <?php
                $contadorTarea = 0;
                $contadorTareaTerminadas = 0;
                $avance = 0;
                $procentaje = 0;
                $procentajeTruncar = 0;
                $avance = json_decode(file_get_contents($baseAPSRAPI . 'consultarAvanceProyecto/' . $idProyecto));
                foreach ($avance as $key) {
                    $terminada = $key->id_estatusRevision;
                    if ($terminada == 6) {
                        $contadorTareaTerminadas++;
                    }
                    $contadorTarea++;
                }
                if ($contadorTarea != 0) {
                    $avance = $contadorTareaTerminadas / $contadorTarea;
                    $procentaje = $avance * 100;
                    $procentajeTruncar = round($procentaje, 2, PHP_ROUND_HALF_DOWN);
                }
                ?>
                <div class="section-header" style="
                    text-align: center;
                    margin-bottom: 2rem;
                    padding-bottom: 1rem;
                    border-bottom: 2px solid var(--border-color);
                ">
                    <h3 style="
                        color: var(--text-primary);
                        font-weight: 600;
                        margin: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 0.5rem;
                    ">
                        <i class="fas fa-tasks" style="color: var(--accent-teal);"></i>
                        Estatus Proyecto
                    </h3>
                </div>
                
                <div class="progress-section" style="text-align: center;">
                    <div class="progress-circle" style="
                        width: 120px;
                        height: 120px;
                        border-radius: 50%;
                        background: conic-gradient(
                            var(--accent-emerald) 0deg,
                            var(--accent-emerald) <?php echo ($procentajeTruncar * 3.6); ?>deg,
                            var(--bg-hover) <?php echo ($procentajeTruncar * 3.6); ?>deg,
                            var(--bg-hover) 360deg
                        );
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 1.5rem;
                        position: relative;
                        animation: rotateIn 1s ease-out 1.2s both;
                    ">
                        <div style="
                            width: 90px;
                            height: 90px;
                            border-radius: 50%;
                            background: var(--bg-card);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.5rem;
                            font-weight: 700;
                            color: var(--text-primary);
                        ">
                            <?php echo ($procentajeTruncar); ?>%
                        </div>
                    </div>
                    
                    <div class="progress-details" style="
                        background: var(--bg-hover);
                        padding: 1.5rem;
                        border-radius: var(--radius-lg);
                        border: 1px solid var(--border-color);
                    ">
                        <div class="row text-center">
                            <div class="col-6">
                                <div style="
                                    color: var(--accent-emerald);
                                    font-size: 1.5rem;
                                    font-weight: 700;
                                    margin-bottom: 0.5rem;
                                "><?php echo ($contadorTareaTerminadas); ?></div>
                                <div style="
                                    color: var(--text-secondary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Terminadas</div>
                            </div>
                            <div class="col-6">
                                <div style="
                                    color: var(--text-primary);
                                    font-size: 1.5rem;
                                    font-weight: 700;
                                    margin-bottom: 0.5rem;
                                "><?php echo ($contadorTarea); ?></div>
                                <div style="
                                    color: var(--text-secondary);
                                    font-size: 0.875rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.05em;
                                ">Total</div>
                            </div>
                        </div>
                        
                        <div class="progress" style="
                            height: 10px;
                            margin-top: 1.5rem;
                            border-radius: var(--radius);
                            background: var(--border-color);
                            overflow: hidden;
                        ">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 aria-valuenow="<?php echo ($procentajeTruncar); ?>" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100" 
                                 style="
                                     width: <?php echo ($procentajeTruncar); ?>%;
                                     background: linear-gradient(90deg, var(--accent-emerald), #10b981);
                                     animation: progressFill 2s ease-out 1.5s both;
                                 "></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para mostrar la grafica de detalle de utilidad-->
<div class="modal fade" id="graficaDetalleUtilidad" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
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
                padding: 1.5rem 2rem;
            ">
                <h5 class="modal-title" id="exampleModalLabel" style="
                    color: var(--text-primary);
                    font-weight: 600;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                ">
                    <i class="fas fa-chart-bar" style="color: var(--primary-color);"></i>
                    Costo total por empleado
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="
                    color: var(--text-primary);
                    font-size: 1.5rem;
                    font-weight: 300;
                    opacity: 0.7;
                    transition: var(--transition);
                "
                onmouseover="this.style.opacity='1'; this.style.transform='scale(1.1)';"
                onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)';">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="
                background: var(--bg-card);
                color: var(--text-primary);
                padding: 2rem;
            ">
                <div class="chart-container" style="
                    background: var(--bg-hover);
                    padding: 2rem;
                    border-radius: var(--radius-lg);
                    border: 1px solid var(--border-color);
                ">
                    <canvas id="barchart_values" style="max-height: 400px;"></canvas>
                </div>
            </div>
            <div class="modal-footer" style="
                background: var(--bg-hover);
                border-top: 1px solid var(--border-color);
                border-radius: 0 0 var(--radius-lg) var(--radius-lg);
                padding: 1rem 2rem;
            ">
                <button type="button" 
                        class="btn btn-secondary" 
                        data-dismiss="modal"
                        style="
                            background: var(--text-muted) !important;
                            border: none !important;
                            color: white !important;
                            padding: 0.75rem 1.5rem !important;
                            border-radius: var(--radius) !important;
                            font-weight: 500 !important;
                            transition: var(--transition) !important;
                        "
                        onmouseover="this.style.background='var(--text-secondary) !important';"
                        onmouseout="this.style.background='var(--text-muted) !important';">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para mostrar la grafica de utilidad/pérdida-->
<div class="modal fade" id="graficaDos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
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
                padding: 1.5rem 2rem;
            ">
                <h5 class="modal-title" id="exampleModalLabel" style="
                    color: var(--text-primary);
                    font-weight: 600;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                ">
                    <i class="fas fa-chart-pie" style="color: var(--accent-purple);"></i>
                    Análisis de Utilidad/Pérdida
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="
                    color: var(--text-primary);
                    font-size: 1.5rem;
                    font-weight: 300;
                    opacity: 0.7;
                    transition: var(--transition);
                "
                onmouseover="this.style.opacity='1'; this.style.transform='scale(1.1)';"
                onmouseout="this.style.opacity='0.7'; this.style.transform='scale(1)';">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="
                background: var(--bg-card);
                color: var(--text-primary);
                padding: 2rem;
            ">
                <div class="chart-container" style="
                    background: var(--bg-hover);
                    padding: 2rem;
                    border-radius: var(--radius-lg);
                    border: 1px solid var(--border-color);
                ">
                    <canvas id="barchart_values1" style="max-height: 400px;"></canvas>
                </div>
            </div>
            <div class="modal-footer" style="
                background: var(--bg-hover);
                border-top: 1px solid var(--border-color);
                border-radius: 0 0 var(--radius-lg) var(--radius-lg);
                padding: 1rem 2rem;
            ">
                <button type="button" 
                        class="btn btn-secondary" 
                        data-dismiss="modal"
                        style="
                            background: var(--text-muted) !important;
                            border: none !important;
                            color: white !important;
                            padding: 0.75rem 1.5rem !important;
                            border-radius: var(--radius) !important;
                            font-weight: 500 !important;
                            transition: var(--transition) !important;
                        "
                        onmouseover="this.style.background='var(--text-secondary) !important';"
                        onmouseout="this.style.background='var(--text-muted) !important';">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Enlaces CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.css" />

<!-- Scripts -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.10.22/b-1.6.5/b-html5-1.6.5/b-print-1.6.5/datatables.min.js"></script>

<script type="text/javascript">
    var f = new Date();
    $(document).ready(function() {
        // Configuración de DataTable para la primera tabla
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
            responsive: true,
            dom: 'Bfrtilp',
            buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    titleAttr: 'Exportar a Excel',
                    className: 'btn btn-success btn-sm',
                    title: 'Total tiempo empleado',
                    filename: "Total tiempo empleado " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Total tiempo empleado',
                    filename: "Total tiempo empleado " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4]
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

        // Configuración de DataTable para la segunda tabla
        $('#exampleDos').DataTable({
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
                    title: 'Costo total empleado',
                    filename: "Costo total empleado " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Costo total empleado',
                    filename: "Costo total empleado " + f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear(),
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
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

        // Estilos mejorados para DataTables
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

        $('.page-link').css({
            'background': 'var(--bg-card)',
            'border-color': 'var(--border-color)',
            'color': 'var(--text-primary)'
        });
    });

    // Gráfica detalle de utilidad (Costo por empleado)
    var ctx = document.getElementById('barchart_values').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                <?php
                foreach ($grafica_uno as $row) {
                    echo "'" . $row->empleado . "',";
                }
                ?>
            ],
            datasets: [{
                label: 'Costo Total: ,
                data: [
                    <?php
                    foreach ($grafica_uno as $row) {
                        echo "'" . $row->costoTotal . "',";
                    }
                    ?>
                ],
                backgroundColor: [
                    <?php
                    foreach ($grafica_uno as $row) {
                        echo "'rgba(59, 130, 246, 0.8)',";
                    }
                    ?>
                ],
                borderColor: [
                    <?php
                    foreach ($grafica_uno as $row) {
                        echo "'rgba(59, 130, 246, 1)',";
                    }
                    ?>
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: 'var(--text-primary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 12,
                            weight: '500'
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Costo total por empleado',
                    color: 'var(--text-primary)',
                    font: {
                        family: 'system-ui, -apple-system, sans-serif',
                        size: 16,
                        weight: '600'
                    },
                    padding: 20
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: 'var(--text-secondary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 11
                        },
                        callback: function(value) {
                            return ' + value.toLocaleString();
                        }
                    },
                    title: {
                        display: true,
                        text: 'Costo Total ($)',
                        color: 'var(--text-primary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 12,
                            weight: '500'
                        }
                    },
                    grid: {
                        color: 'rgba(156, 163, 175, 0.2)'
                    }
                },
                x: {
                    ticks: {
                        color: 'var(--text-secondary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Empleado',
                        color: 'var(--text-primary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 12,
                            weight: '500'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            animation: {
                duration: 1500,
                easing: 'easeInOutQuart'
            }
        }
    });

    // Gráfica dos - Análisis de Utilidad/Pérdida
    var ctx2 = document.getElementById('barchart_values1').getContext('2d');
    var myChart2 = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Ingreso', 'Costo total', 'Utilidad/Pérdida'],
            datasets: [{
                label: 'Monto ($)',
                data: [<?php echo $ingresoProyecto ?>, <?php echo $CTotal ?>, <?php echo $UFinal ?>],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',    // Verde para ingreso
                    'rgba(239, 68, 68, 0.8)',     // Rojo para costo
                    <?php echo ($UFinal >= 0) ? "'rgba(34, 197, 94, 0.8)'" : "'rgba(239, 68, 68, 0.8)'"; ?> // Verde si utilidad, rojo si pérdida
                ],
                borderColor: [
                    'rgba(34, 197, 94, 1)',
                    'rgba(239, 68, 68, 1)',
                    <?php echo ($UFinal >= 0) ? "'rgba(34, 197, 94, 1)'" : "'rgba(239, 68, 68, 1)'"; ?>
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: 'var(--text-primary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 12,
                            weight: '500'
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Análisis Financiero del Proyecto',
                    color: 'var(--text-primary)',
                    font: {
                        family: 'system-ui, -apple-system, sans-serif',
                        size: 16,
                        weight: '600'
                    },
                    padding: 20
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: 'var(--text-secondary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 11
                        },
                        callback: function(value) {
                            return ' + value.toLocaleString();
                        }
                    },
                    title: {
                        display: true,
                        text: 'Monto ($)',
                        color: 'var(--text-primary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 12,
                            weight: '500'
                        }
                    },
                    grid: {
                        color: 'rgba(156, 163, 175, 0.2)'
                    }
                },
                x: {
                    ticks: {
                        color: 'var(--text-secondary)',
                        font: {
                            family: 'system-ui, -apple-system, sans-serif',
                            size: 11
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            animation: {
                duration: 1500,
                easing: 'easeInOutQuart'
            }
        }
    });
</script>

<style>
    /* Variables CSS personalizadas */
    :root {
        --primary-color: #3b82f6;
        --primary-light: #60a5fa;
        --primary-dark: #2563eb;
        --accent-blue: #3b82f6;
        --accent-emerald: #10b981;
        --accent-red: #ef4444;
        --accent-purple: #8b5cf6;
        --accent-teal: #14b8a6;
        --accent-orange: #f59e0b;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-card: #ffffff;
        --bg-hover: #f9fafb;
        --border-color: #e5e7eb;
        --border-light: #f3f4f6;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --radius: 0.5rem;
        --radius-lg: 0.75rem;
        --transition: all 0.2s ease-in-out;
    }

    /* Estilos para modo oscuro */
    @media (prefers-color-scheme: dark) {
        :root {
            --text-primary: #f9fafb;
            --text-secondary: #d1d5db;
            --text-muted: #9ca3af;
            --bg-card: #1f2937;
            --bg-hover: #374151;
            --border-color: #4b5563;
            --border-light: #374151;
        }
    }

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

    @keyframes rotateIn {
        from {
            opacity: 0;
            transform: rotate(-180deg) scale(0.8);
        }
        to {
            opacity: 1;
            transform: rotate(0deg) scale(1);
        }
    }

    @keyframes progressFill {
        from {
            width: 0%;
        }
        to {
            width: <?php echo ($procentajeTruncar); ?>%;
        }
    }
    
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

    /* Estilos del header */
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

    /* Estilos de las tarjetas */
    .table-card {
        position: relative;
        overflow: hidden;
    }

    .table-card::before,
    .status-card::before {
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

    /* Estilos para las secciones */
    .section-header {
        position: relative;
    }

    .section-header::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--accent-purple));
        border-radius: 2px;
    }

    /* Estilos mejorados para DataTables */
    .dt-buttons .btn {
        margin-right: 0.5rem !important;
        margin-bottom: 0.5rem !important;
        border-radius: var(--radius) !important;
        font-weight: 500 !important;
        transition: var(--transition) !important;
        border: none !important;
        padding: 0.5rem 1rem !important;
        font-size: 0.875rem !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.375rem !important;
    }

    .dt-buttons .btn:hover {
        transform: translateY(-1px) !important;
        box-shadow: var(--shadow-md) !important;
    }

    .dt-buttons .btn-success {
        background: linear-gradient(135deg, var(--accent-emerald), #059669) !important;
    }

    .dt-buttons .btn-danger {
        background: linear-gradient(135deg, var(--accent-red), #dc2626) !important;
    }

    .dt-buttons .btn-info {
        background: linear-gradient(135deg, var(--accent-blue), #2563eb) !important;
    }

    /* Estilos para las tablas */
    .table-hover tbody tr:hover {
        background-color: var(--bg-hover) !important;
        transform: translateX(5px);
        transition: var(--transition);
    }

    /* Estilos para los modales */
    .modal-content {
        animation: slideInFromTop 0.3s ease-out;
        border: none;
    }

    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.7);
    }

    .chart-container {
        position: relative;
        min-height: 400px;
    }

    /* Estilos para el progreso circular */
    .progress-circle {
        box-shadow: var(--shadow-lg);
        position: relative;
    }

    .progress-circle::before {
        content: '';
        position: absolute;
        inset: -5px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(45deg, var(--accent-emerald), var(--accent-blue), var(--accent-purple));
        mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        mask-composite: exclude;
        animation: rotate 3s linear infinite;
    }

    @keyframes rotate {
        to {
            transform: rotate(360deg);
        }
    }

    /* Mejoras responsive */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem !important;
        }
        
        .page-header .d-flex {
            flex-direction: column !important;
            text-align: center;
        }
        
        .table-card,
        .status-card {
            padding: 1rem !important;
            margin-bottom: 1rem !important;
        }

        .modal-dialog {
            margin: 1rem !important;
        }

        .section-header h3 {
            font-size: 1.25rem !important;
        }

        .progress-circle {
            width: 100px !important;
            height: 100px !important;
        }

        .progress-circle > div {
            width: 75px !important;
            height: 75px !important;
            font-size: 1.25rem !important;
        }
    }

    /* Scrollbar personalizado */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: var(--bg-hover);
        border-radius: var(--radius);
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: var(--border-color);
        border-radius: var(--radius);
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }

    /* Estilos para botones de acción */
    .chart-actions button:hover {
        text-decoration: none !important;
    }

    /* Mejoras visuales para números y montos */
    .table tbody td[style*="font-family: 'Monaco'"] {
        background: var(--bg-hover);
        padding: 0.75rem 1rem !important;
        border-radius: var(--radius);
        font-size: 0.875rem;
        border: 1px solid var(--border-color);
    }

    /* Estilos para los badges de estado */
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius);
        font-size: 0.875rem;
        font-weight: 500;
        min-width: 60px;
        text-align: center;
    }

    /* Animaciones de entrada para filas */
    .table tbody tr {
        opacity: 0;
        animation: fadeInUp 0.5s ease-out forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mejoras para el footer de la tabla */
    .table tfoot th {
        background: var(--bg-hover) !important;
        border-top: 2px solid var(--border-color) !important;
        color: var(--text-primary) !important;
        font-weight: 600 !important;
    }

    /* Estilos para los iconos */
    .section-header i,
    .page-header i {
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    }

    /* Efectos hover mejorados */
    .table tbody tr {
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    .table tbody tr:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-radius: var(--radius);
    }

    /* Estilos para los datos de progreso */
    .progress-details .col-6 {
        position: relative;
    }

    .progress-details .col-6::after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 1px;
        height: 60%;
        background: var(--border-color);
    }

    .progress-details .col-6:last-child::after {
        display: none;
    }

    /* Mejoras para el botón de cerrar modal */
    .modal-header .close:hover {
        background: rgba(239, 68, 68, 0.1);
        border-radius: 50%;
        color: var(--accent-red) !important;
    }

    /* Estilos para alertas de utilidad/pérdida */
    .utility-indicator {
        position: relative;
        overflow: hidden;
    }

    .utility-indicator::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--accent-emerald);
    }

    .loss-indicator::before {
        background: var(--accent-red);
    }

    /* Animación para los gráficos */
    .chart-container canvas {
        transition: var(--transition);
    }

    .chart-container:hover canvas {
        transform: scale(1.02);
    }

    /* Efectos de partículas para el header */
    .page-header {
        background-image: radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
                          radial-gradient(circle at 80% 20%, rgba(147, 51, 234, 0.05) 0%, transparent 50%),
                          radial-gradient(circle at 40% 80%, rgba(16, 185, 129, 0.05) 0%, transparent 50%);
    }

    /* Mejoras para el estado del proyecto */
    .status-card {
        background: linear-gradient(135deg, var(--bg-card) 0%, rgba(59, 130, 246, 0.02) 100%);
    }

    /* Estilos finales para garantizar consistencia */
    .container-fluid {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Mejoras para accesibilidad */
    .btn:focus,
    .table:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Transiciones suaves para todos los elementos interactivos */
    button,
    .btn,
    .table tbody tr,
    .modal-content {
        transition: var(--transition);
    }
</style>

