<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\HTTP\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;

class HomeEmpleadoController extends BaseController
{
    function getEmpleado() 
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $idUsuario = auth()->id();
        
        // Obtener información del empleado
        $empleadoInfo = json_decode(file_get_contents($baseAPSRAPI . 'consultarEmeplado/' . $idUsuario));
        $idEmpleado = $empleadoInfo[0]->id_empleado ?? null;
        $nombreEmpleado = $empleadoInfo[0]->nombre ?? 'Empleado';
        $apellidoEmpleado = $empleadoInfo[0]->apellido ?? '';
        $nombreCompleto = trim($nombreEmpleado . ' ' . $apellidoEmpleado);
        
        // Obtener tareas del empleado (usando filtro 1 como en el cronómetro)
        $tareasEmpleado = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareas/' . $idUsuario . '/1'));
        
        // Contar tareas por estado
        $tareasCompletadas = 0;
        $tareasPendientes = 0;
        $tareasEnProceso = 0;
        $proyectosActivos = [];
        
        if ($tareasEmpleado) {
            foreach ($tareasEmpleado as $tarea) {
                // Contar por estado (ajusta estos números según tu sistema de estados)
                if ($tarea->id_estatus == 3 || $tarea->id_estatus == 6) { // Completadas
                    $tareasCompletadas++;
                } elseif ($tarea->id_estatus == 1) { // Pendientes
                    $tareasPendientes++;
                } elseif ($tarea->id_estatus == 2) { // En proceso
                    $tareasEnProceso++;
                }
                
                // Recopilar proyectos únicos
                if (!in_array($tarea->id_proyecto, $proyectosActivos)) {
                    $proyectosActivos[] = $tarea->id_proyecto;
                }
            }
        }
        
        // Calcular horas trabajadas del empleado
        $horasTrabajadas = 0;
        if ($idEmpleado) {
            try {
                $detallesTiempo = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareasReporte/' . $idEmpleado));
                
                if ($detallesTiempo) {
                    $sumah = 0;
                    $sumam = 0;
                    $sumas = 0;
                    
                    foreach ($detallesTiempo as $detalle) {
                        if (isset($detalle->tiempo)) {
                            $tiempo = $detalle->tiempo;
                            $cadena = explode("-", $tiempo);
                            
                            if (isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])) {
                                $horas = (int)$cadena[0];
                                $min = (int)$cadena[2];
                                $seg = (int)$cadena[4];
                                
                                $sumah += $horas;
                                $sumam += $min;
                                $sumas += $seg;
                            }
                        }
                    }
                    
                    // Convertir a horas totales
                    if ($sumas >= 60) {
                        $sumam += floor($sumas / 60);
                        $sumas = $sumas % 60;
                    }
                    if ($sumam >= 60) {
                        $sumah += floor($sumam / 60);
                        $sumam = $sumam % 60;
                    }
                    
                    $horasTrabajadas = $sumah;
                }
            } catch (Exception $e) {
                $horasTrabajadas = 0;
            }
        }
        
        // Obtener actividad reciente (últimas 5 tareas del empleado)
        $actividadReciente = [];
        if ($tareasEmpleado) {
            $actividadReciente = array_slice($tareasEmpleado, 0, 5);
        }
        
        $data = [
            'nombreCompleto' => $nombreCompleto,
            'tareasCompletadas' => $tareasCompletadas,
            'tareasPendientes' => $tareasPendientes,
            'tareasEnProceso' => $tareasEnProceso,
            'proyectosActivos' => count($proyectosActivos),
            'horasTrabajadas' => $horasTrabajadas,
            'actividadReciente' => $actividadReciente,
            'idUsuario' => $idUsuario
        ];
        
        return view('homeEmpleado', compact('data'));
    }
}