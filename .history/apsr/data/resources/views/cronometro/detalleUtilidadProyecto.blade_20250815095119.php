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

<!DOCTYPE html>

<body>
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
                background: linear-gradient(90deg, #8B5CF6, #A78BFA, #C4B5FD);
            "></div>
            <div class="d-flex align-items-center justify-content-center">
                <div class="d-flex align-items-center">
                    <div style="
                        background: linear-gradient(135deg, #8B5CF6, #A78BFA);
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
                        <i class="fas fa-clock" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h2 style="
                            color: var(--text-primary);
                            font-weight: 700;
                            margin: 0;
                            font-size: 1.8rem;
                            animation: slideInFromLeft 0.8s ease-out 0.4s both;
                        ">Tiempo total por empleado</h2>
                        <p style="
                            color: var(--text-secondary);
                            margin: 0;
                            font-size: 1rem;
                            animation: slideInFromLeft 0.8s ease-out 0.5s both;
                        ">Análisis detallado de tiempo, costos y rentabilidad del proyecto</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de tiempo total por empleado -->
        <div class="row">
            <div class="col-12">
                <div class="table-card" style="
                    background: var(--bg-card);
                    border-radius: var(--radius-lg);
                    padding: 2rem;
                    box-shadow: var(--shadow-md);
                    border: 1px solid var(--border-color);
                    animation: slideInFromBottom 0.8s ease-out 0.3s both;
                    margin-bottom: 2rem;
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
                                            font-weight: 700;
                                            color: var(--text-primary);
                                        ">
                                            <div style="
                                                background: linear-gradient(135deg, #8B5CF6, #A78BFA);
                                                width: 32px;
                                                height: 32px;
                                                border-radius: 50%;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                color: white;
                                                font-size: 0.875rem;
                                                font-weight: 600;
                                            "><?php echo ($cont); ?></div>
                                        </td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            font-weight: 700;
                                            color: var(--text-primary);
                                        "><?php echo ($key->nombre); ?></td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-secondary);
                                            font-style: italic;
                                        "><?php echo ($key->descripcion); ?></td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            font-weight: 600;
                                            color: var(--text-primary);
                                        ">
                                            <div style="
                                                display: flex;
                                                align-items: center;
                                                gap: 0.5rem;
                                            ">
                                                <div style="
                                                    background: linear-gradient(135deg, #8B5CF6, #A78BFA);
                                                    width: 32px;
                                                    height: 32px;
                                                    border-radius: 50%;
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: center;
                                                    flex-shrink: 0;
                                                ">
                                                    <i class="fas fa-user" style="color: white; font-size: 0.75rem;"></i>
                                                </div>
                                                <span><?php echo ($nombreCompleto); ?></span>
                                            </div>
                                        </td>
                                        <td style="
                                            padding: 1.25rem 1rem;
                                            color: var(--text-primary);
                                        ">
                                            <span style="
                                                background: linear-gradient(135deg, #8B5CF6, #A78BFA);
                                                color: white;
                                                padding: 0.375rem 0.75rem;
                                                border-radius: var(--radius);
                                                font-size: 0.875rem;
                                                font-weight: 500;
                                                font-family: 'Courier New', monospace;
                                            "><?php echo ($tiempoSin_); ?></span>
                                        </td>
                                    </tr>
                                <?php $cont++; } ?>
                            </tbody>
                            <tfoot style="
                                background: var(--bg-hover);
                                border-top: 2px solid var(--border-color);
                            ">
                                <tr>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        font-weight: 700;
                                        color: var(--text-primary);
                                    ">Total</th>
                                    <th style="padding: 1.25rem 1rem;"></th>
                                    <th style="padding: 1.25rem 1rem;"></th>
                                    <th style="padding: 1.25rem 1rem;"></th>
                                    <th style="
                                        padding: 1.25rem 1rem;
                                        color: var(--text-primary);
                                    ">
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
                                        <span style="
                                            background: linear-gradient(135deg, #10B981, #34D399);
                                            color: white;
                                            padding: 0.5rem 1rem;
                                            border-radius: var(--radius);
                                            font-size: 0.875rem;
                                            font-weight: 600;
                                            font-family: 'Courier New', monospace;
                                        "><?php echo ($sumah . " horas, " . $sumam . " minutos, " . $sumas . " segundos."); ?></span>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Botón para gráfica de detalle de utilidad -->
                    <div style="margin-top: 1.5rem;">
                        <button type="button" class="btn" data-toggle="modal" data-target="#graficaDetalleUtilidad" style="
                            background: linear-gradient(135deg, #8B5CF6, #A78BFA);
                            color: white;
                            border: none;
                            padding: 0.75rem 1.5rem;
                            border-radius: var(--radius);
                            font-weight: 600;
                            transition: var(--transition);
                            box-shadow: var(--shadow-sm);
                        " 
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                            <i class="fas fa-chart-bar" style="margin-right: 0.5rem;"></i>
                            Ver Gráfica de Costos
                        </button>
                    </div>
                </div>

                <!-- Tabla de Costo Total -->
                <div class="table-card" style="
                    background: var(--bg-card);
                    border-radius: var(--radius-lg);
                    padding: 2rem;
                    box-shadow: var(--shadow-md);
                    border: 1px solid var(--border-color);
                    animation: slideInFromBottom 0.8s ease-out 0.5s both;
                    margin-bottom: 2rem;
                ">
                    <div style="
                        text-align: center;
                        margin-bottom: 2rem;
                    ">
                        <h3 style="
                            color: var(--text-primary);
                            font-weight: 700;
                            margin: 0;
                            font-size: 1.5rem;
                        ">Costo Total</h3>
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
                                                font-weight: 700;
                                                color: var(--text-primary);
                                            ">
                                                <div style="
                                                    background: linear-gradient(135deg, #EF4444, #F87171);
                                                    width: 32px;
                                                    height: 32px;
                                                    border-radius: 50%;
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: center;
                                                    color: white;
                                                    font-size: 0.875rem;
                                                    font-weight: 600;
                                                "><?php echo ($contador) ?></div>
                                            </td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                font-weight: 600;
                                                color: var(--text-primary);
                                            ">
                                                <div style="
                                                    display: flex;
                                                    align-items: center;
                                                    gap: 0.5rem;
                                                ">
                                                    <div style="
                                                        background: linear-gradient(135deg, #EF4444, #F87171);
                                                        width: 32px;
                                                        height: 32px;
                                                        border-radius: 50%;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        flex-shrink: 0;
                                                    ">
                                                        <i class="fas fa-user" style="color: white; font-size: 0.75rem;"></i>
                                                    </div>
                                                    <span><?php echo ($nombreCompleto) ?></span>
                                                </div>
                                            </td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                color: var(--text-primary);
                                                font-family: 'Courier New', monospace;
                                            ">
                                                <span style="
                                                    background: var(--bg-hover);
                                                    padding: 0.375rem 0.75rem;
                                                    border-radius: var(--radius);
                                                    font-size: 0.875rem;
                                                    font-weight: 500;
                                                "><?php echo ($sumahe . " horas, " . $sumame . " minutos, " . $sumase . " segundos.") ?></span>
                                            </td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                color: var(--text-primary);
                                                font-weight: 600;
                                            ">
                                                <span style="
                                                    background: linear-gradient(135deg, #F59E0B, #FBBF24);
                                                    color: white;
                                                    padding: 0.375rem 0.75rem;
                                                    border-radius: var(--radius);
                                                    font-size: 0.875rem;
                                                    font-weight: 500;
                                                "><?php echo ($horastotalestruncar) ?></span>
                                            </td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                color: var(--text-primary);
                                                font-weight: 600;
                                            ">
                                                <span style="
                                                    background: linear-gradient(135deg, #3B82F6, #60A5FA);
                                                    color: white;
                                                    padding: 0.375rem 0.75rem;
                                                    border-radius: var(--radius);
                                                    font-size: 0.875rem;
                                                    font-weight: 500;
                                                ">$<?php echo number_format($costoPorhora, 2) ?></span>
                                            </td>
                                            <td style="
                                                padding: 1.25rem 1rem;
                                                color: var(--text-primary);
                                                font-weight: 600;
                                            ">
                                                <span style="
                                                    background: linear-gradient(135deg, #EF4444, #F87171);
                                                    color: white;
                                                    padding: 0.375rem 0.75rem;
                                                    border-radius: var(--radius);
                                                    font-size: 0.875rem;
                                                    font-weight: 500;
                                                ">$<?php echo number_format($costoTotal, 2) ?></span>
                                            </td>
                                        </tr>
                                <?php
                                        $contador++;
                                    }
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Sección de Utilidad/Pérdida y Estatus del Proyecto -->
                <div class="row">
                    <div class="col-12">
                        <div class="table-card" style="
                            background: var(--bg-card);
                            border-radius: var(--radius-lg);
                            padding: 2rem;
                            box-shadow: var(--shadow-md);
                            border: 1px solid var(--border-color);
                            animation: slideInFromBottom 0.8s ease-out 0.7s both;
                            margin-bottom: 1.5rem;
                        ">
                            <!-- Botón para gráfica de utilidad/pérdida -->
                            <div style="margin-bottom: 2rem;">
                                <button type="button" class="btn" data-toggle="modal" data-target="#graficaDos" style="
                                    background: linear-gradient(135deg, #06B6D4, #67E8F9);
                                    color: white;
                                    border: none;
                                    padding: 0.75rem 1.5rem;
                                    border-radius: var(--radius);
                                    font-weight: 600;
                                    transition: var(--transition);
                                    box-shadow: var(--shadow-sm);
                                " 
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
                                    <i class="fas fa-chart-bar" style="margin-right: 0.5rem;"></i>
                                    Ver Gráfica de Utilidad/Pérdida
                                </button>
                            </div>

                            <div style="
                                text-align: center;
                                margin-bottom: 2rem;
                            ">
                                <h3 style="
                                    color: var(--text-primary);
                                    font-weight: 700;
                                    margin: 0;
                                    font-size: 1.5rem;
                                ">Utilidad / Pérdida</h3>
                            </div>

                            <div class="table-responsive">
                                <table id="exampleUtilidadPerdida" class="table table-hover" style="
                                    color: var(--text-primary);
                                    background: transparent;
                                    border-radius: var(--radius);
                                    overflow: hidden;
                                    width: 100%;
                                    margin-bottom: 2rem;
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
                                                animation: slideInFromLeft 0.5s ease-out both;
                                                animation-delay: 0.3s;
                                            " 
                                            onmouseover="this.style.background='var(--bg-hover)'; this.style.transform='translateX(5px)';"
                                            onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)';">
                                                <td style="
                                                    padding: 1.25rem 1rem;
                                                    font-weight: 700;
                                                    color: var(--text-primary);
                                                ">
                                                    <div style="
                                                        background: linear-gradient(135deg, #06B6D4, #67E8F9);
                                                        width: 32px;
                                                        height: 32px;
                                                        border-radius: 50%;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        color: white;
                                                        font-size: 0.875rem;
                                                        font-weight: 600;
                                                    "><?php echo ($cont); ?></div>
                                                </td>
                                                <td style="
                                                    padding: 1.25rem 1rem;
                                                    color: var(--text-primary);
                                                    font-weight: 600;
                                                ">
                                                    <span style="
                                                        background: linear-gradient(135deg, #10B981, #34D399);
                                                        color: white;
                                                        padding: 0.375rem 0.75rem;
                                                        border-radius: var(--radius);
                                                        font-size: 0.875rem;
                                                        font-weight: 500;
                                                    ">$<?php echo number_format($ingresoProyecto, 2); ?></span>
                                                </td>
                                                <td style="
                                                    padding: 1.25rem 1rem;
                                                    color: var(--text-primary);
                                                    font-weight: 600;
                                                ">
                                                    <span style="
                                                        background: linear-gradient(135deg, #EF4444, #F87171);
                                                        color: white;
                                                        padding: 0.375rem 0.75rem;
                                                        border-radius: var(--radius);
                                                        font-size: 0.875rem;
                                                        font-weight: 500;
                                                    ">$<?php echo number_format($CTotal, 2); ?></span>
                                                </td>
                                                <td style="
                                                    padding: 1.25rem 1rem;
                                                    color: var(--text-primary);
                                                    font-weight: 600;
                                                ">
                                                    <span style="
                                                        background: linear-gradient(135deg, <?php echo ($UFinal >= 0) ? '#3B82F6, #60A5FA' : '#EF4444, #F87171'; ?>);
                                                        color: white;
                                                        padding: 0.375rem 0.75rem;
                                                        border-radius: var(--radius);
                                                        font-size: 0.875rem;
                                                        font-weight: 500;
                                                    ">$<?php echo number_format($UFinal, 2); ?></span>
                                                </td>
                                            </tr>
                                        <?php $cont++; } ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Sección de Estatus del Proyecto -->
                            <div style="
                                background: var(--bg-hover);
                                border-radius: var(--radius-lg);
                                padding: 2rem;
                                margin-top: 2rem;
                                border: 1px solid var(--border-color);
                            ">
                                <div style="
                                    text-align: center;
                                    margin-bottom: 2rem;
                                ">
                                    <h3 style="
                                        color: var(--text-primary);
                                        font-weight: 700;
                                        margin: 0;
                                        font-size: 1.5rem;
                                    ">Estatus Proyecto</h3>
                                </div>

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
                                    $avanceCalculado = $contadorTareaTerminadas / $contadorTarea;
                                    $procentaje = $avanceCalculado * 100;
                                    $procentajeTruncar = round($procentaje, 2, PHP_ROUND_HALF_DOWN);
                                }
                                ?>

                                <div style="text-align: center; margin-bottom: 1.5rem;">
                                    <span style="
                                        display: inline-block;
                                        background: linear-gradient(135deg, #8B5CF6, #A78BFA);
                                        color: white;
                                        padding: 1rem 2rem;
                                        border-radius: var(--radius-lg);
                                        font-size: 1.5rem;
                                        font-weight: 700;
                                        box-shadow: var(--shadow-md);
                                    "><?php echo ($procentajeTruncar . "%"); ?></span>
                                </div>

                                <div style="
                                    background: var(--bg-card);
                                    border-radius: var(--radius);
                                    height: 20px;
                                    overflow: hidden;
                                    position: relative;
                                    margin-bottom: 1rem;
                                ">
                                    <div style="
                                        background: linear-gradient(90deg, #8B5CF6, #A78BFA, #C4B5FD);
                                        height: 100%;
                                        width: <?php echo $procentajeTruncar; ?>%;
                                        border-radius: var(--radius);
                                        transition: width 1.5s ease-out;
                                        animation: progressFill 2s ease-out 0.5s both;
                                        position: relative;
                                        overflow: hidden;
                                    ">
                                        <div style="
                                            position: absolute;
                                            top: 0;
                                            left: -100%;
                                            width: 100%;
                                            height: 100%;
                                            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
                                            animation: shimmer 2s infinite;
                                        "></div>
                                    </div>
                                </div>

                                <div style="
                                    display: flex;
                                    justify-content: space-between;
                                    color: var(--text-secondary);
                                    font-size: 0.875rem;
                                    margin-top: 0.5rem;
                                ">
                                    <span>0%</span>
                                    <span>Completado</span>
                                    <span>100%</span>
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
                    ">
                        <h5 class="modal-title" style="
                            color: var(--text-primary);
                            font-weight: 700;
                        ">Costo total por empleado</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="
                            color: var(--text-primary);
                            opacity: 0.7;
                            transition: var(--transition);
                        " onmouseover="this.style.opacity='1';" onmouseout="this.style.opacity='0.7';">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="
                        background: var(--bg-card);
                        padding: 2rem;
                    ">
                        <canvas id="barchart_values"></canvas>
                    </div>
                    <div class="modal-footer" style="
                        background: var(--bg-hover);
                        border-top: 1px solid var(--border-color);
                        border-radius: 0 0 var(--radius-lg) var(--radius-lg);
                    ">
                        <button type="button" class="btn" data-dismiss="modal" style="
                            background: var(--bg-card);
                            color: var(--text-primary);
                            border: 1px solid var(--border-color);
                            padding: 0.5rem 1rem;
                            border-radius: var(--radius);
                            transition: var(--transition);
                        " onmouseover="this.style.background='var(--bg-hover)';" onmouseout="this.style.background='var(--bg-card)';">
                            Atrás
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
                    ">
                        <h5 class="modal-title" style="
                            color: var(--text-primary);
                            font-weight: 700;
                        ">Utilidad/Pérdida</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="
                            color: var(--text-primary);
                            opacity: 0.7;
                            transition: var(--transition);
                        " onmouseover="this.style.opacity='1';" onmouseout="this.style.opacity='0.7';">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="
                        background: var(--bg-card);
                        padding: 2rem;
                    ">
                        <canvas id="barchart_values1"></canvas>
                    </div>
                    <div class="modal-footer" style="
                        background: var(--bg-hover);
                        border-top: 1px solid var(--border-color);
                        border-radius: 0 0 var(--radius-lg) var(--radius-lg);
                    ">
                        <button type="button" class="btn" data-dismiss="modal" style="
                            background: var(--bg-card);
                            color: var(--text-primary);
                            border: 1px solid var(--border-color);
                            padding: 0.5rem 1rem;
                            border-radius: var(--radius);
                            transition: var(--transition);
                        " onmouseover="this.style.background='var(--bg-hover)';" onmouseout="this.style.background='var(--bg-card)';">
                            Atrás
                        </button>
                    </div>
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
                    },
                ]
            });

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
                    },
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
            $('#example tbody tr, #exampleDos tbody tr').each(function(index) {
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

        // Gráfica detalle de utilidad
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
                    label: 'Costo Total: 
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
                                            ">#</th>
                                            <th style="
                                                padding: 1.25rem 1rem;
                                ,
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
                            echo "'rgba(139, 92, 246, 0.2)',";
                        }
                        ?>
                    ],
                    borderColor: [
                        <?php
                        foreach ($grafica_uno as $row) {
                            echo "'rgba(139, 92, 246, 1)',";
                        }
                        ?>
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'Costo Total'
                        }
                    }],
                    xAxes: [{
                        scaleLabel: {
                            display: true,
                            labelString: 'Empleado'
                        }
                    }]
                },
                title: {
                    display: true,
                    text: 'Costo total por empleado'
                }
            }
        });

        // Grafica dos detalle del proyecto
        var ctx2 = document.getElementById('barchart_values1').getContext('2d');
        var myChart2 = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['Ingreso', 'Costo total', 'Utilidad/Pérdida'],
                datasets: [{
                    label: '
                                                font-weight: 600;
                                                color: var(--text-primary);
                                                font-size: 0.875rem;
                                                text-transform: uppercase;
                                                letter-spacing: 0.05em;
                                            ">#</th>
                                            <th style="
                                                padding: 1.25rem 1rem;
                                ,
                    data: [<?php echo $ingresoProyecto ?>, <?php echo $CTotal ?>, <?php echo $UFinal ?>],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.2)',
                        'rgba(239, 68, 68, 0.2)',
                        'rgba(59, 130, 246, 0.2)'
                    ],
                    borderColor: [
                        'rgba(16, 185, 129, 1)',
                        'rgba(239, 68, 68, 1)',
                        'rgba(59, 130, 246, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        },
                        scaleLabel: {
                            display: true,
                            labelString: '
                                                font-weight: 600;
                                                color: var(--text-primary);
                                                font-size: 0.875rem;
                                                text-transform: uppercase;
                                                letter-spacing: 0.05em;
                                            ">#</th>
                                            <th style="
                                                padding: 1.25rem 1rem;
                                
                        }
                    }]
                },
                title: {
                    display: true,
                    text: 'Utilidad/Pérdida'
                }
            }
        });
    </script>

    <style>
        /* Estilos específicos para tiempo de empleados */
        .time-badge {
            background: linear-gradient(135deg, #8B5CF6, #A78BFA);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'Courier New', monospace;
        }

        .employee-avatar {
            background: linear-gradient(135deg, #8B5CF6, #A78BFA);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .employee-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cost-badge {
            background: linear-gradient(135deg, #EF4444, #F87171);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .income-badge {
            background: linear-gradient(135deg, #10B981, #34D399);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .utility-badge {
            background: linear-gradient(135deg, #3B82F6, #60A5FA);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .utility-badge.negative {
            background: linear-gradient(135deg, #EF4444, #F87171);
        }

        .hour-badge {
            background: linear-gradient(135deg, #F59E0B, #FBBF24);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .rate-badge {
            background: linear-gradient(135deg, #3B82F6, #60A5FA);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Estilos para el total de tiempo */
        .total-time-badge {
            background: linear-gradient(135deg, #10B981, #34D399);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 600;
            font-family: 'Courier New', monospace;
        }

        /* Estilos para la barra de progreso del proyecto */
        .project-progress {
            background: var(--bg-card);
            border-radius: var(--radius);
            height: 20px;
            overflow: hidden;
            position: relative;
            margin-bottom: 1rem;
        }

        .project-progress-fill {
            background: linear-gradient(90deg, #8B5CF6, #A78BFA, #C4B5FD);
            height: 100%;
            border-radius: var(--radius);
            transition: width 1.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        .project-progress-shimmer {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }

        .project-status-badge {
            display: inline-block;
            background: linear-gradient(135deg, #8B5CF6, #A78BFA);
            color: white;
            padding: 1rem 2rem;
            border-radius: var(--radius-lg);
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: var(--shadow-md);
        }

        .progress-indicators {
            display: flex;
            justify-content: space-between;
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        /* Mejoras para modales */
        .modal-content {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            background: var(--bg-hover);
            border-bottom: 1px solid var(--border-color);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
        }

        .modal-footer {
            background: var(--bg-hover);
            border-top: 1px solid var(--border-color);
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
        }

        .modal-title {
            color: var(--text-primary);
            font-weight: 700;
        }

        .modal .close {
            color: var(--text-primary);
            opacity: 0.7;
            transition: var(--transition);
        }

        .modal .close:hover {
            opacity: 1;
        }

        /* Botones personalizados */
        .custom-btn {
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius);
            font-weight: 600;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .custom-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .custom-btn-purple {
            background: linear-gradient(135deg, #8B5CF6, #A78BFA);
            color: white;
        }

        .custom-btn-cyan {
            background: linear-gradient(135deg, #06B6D4, #67E8F9);
            color: white;
        }

        /* Efectos de hover mejorados para badges */
        .time-badge:hover,
        .cost-badge:hover,
        .income-badge:hover,
        .utility-badge:hover,
        .hour-badge:hover,
        .rate-badge:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        /* Mejoras de accesibilidad */
        .table th:focus,
        .table td:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: -2px;
        }

        /* Animaciones específicas para esta página */
        @keyframes timeSlideIn {
            from {
                opacity: 0;
                transform: translateX(-20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        /* Indicadores de estado */
        .status-positive {
            color: #10B981;
        }

        .status-negative {
            color: #EF4444;
        }

        .status-neutral {
            color: #6B7280;
        }

        /* Mejoras para números y estadísticas */
        .number-circle {
            background: linear-gradient(135deg, #8B5CF6, #A78BFA);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .number-circle.red {
            background: linear-gradient(135deg, #EF4444, #F87171);
        }

        .number-circle.cyan {
            background: linear-gradient(135deg, #06B6D4, #67E8F9);
        }

        .number-circle.green {
            background: linear-gradient(135deg, #10B981, #34D399);
        }

        /* Sección de estatus del proyecto */
        .status-section {
            background: var(--bg-hover);
            border-radius: var(--radius-lg);
            padding: 2rem;
            margin-top: 2rem;
            border: 1px solid var(--border-color);
        }

        /* Mejoras para tipografía de tiempo */
        .time-display {
            font-family: 'Courier New', monospace;
            background: var(--bg-hover);
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Efectos de loading para las gráficas */
        .chart-container {
            position: relative;
        }

        .chart-loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: var(--text-secondary);
        }
    </style>

</body>

</html>tilos adicionales para mejorar la integración */
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.02), rgba(167, 139, 250, 0.02));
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
            background: linear-gradient(90deg, #8B5CF6, #A78BFA, #C4B5FD);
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

        @keyframes progressFill {
            from {
                width: 0%;
            }
            to {
                width: var(--final-width, 0%);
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

        /* Animaciones hover para las filas de la tabla */
        #example tbody tr,
        #exampleDos tbody tr,
        #exampleUtilidadPerdida tbody tr {
            cursor: pointer;
        }

        /* Mejoras visuales para la tabla */
        .table th {
            background: var(--bg-hover) !important;
            border-bottom: 2px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            font-weight: 600 !important;
        }

        .table td {
            border-bottom: 1px solid var(--border-color) !important;
            vertical-align: middle !important;
        }

        /* Es
                                                