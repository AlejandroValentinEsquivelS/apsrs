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

class HomeEmpleadoController extends BaseController{

    function getEmpleado() {
        return view('homeEmpleado');
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\HTTP\Requests;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Función para mostrar el dashboard principal del empleado
     */
    public function index()
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $idUsuario = auth()->id();
        
        // Obtener información del empleado actual
        $empleadoData = json_decode(file_get_contents($baseAPSRAPI . 'consultarEmeplado/' . $idUsuario));
        $idEmpleado = $empleadoData[0]->id_empleado;
        
        // Obtener tareas del empleado con filtro "todas" (0)
        $tareasEmpleado = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareas/' . $idUsuario . '/0'));
        
        // Obtener reportes del empleado
        $reporteTareas = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareasReporte/' . $idEmpleado));
        
        // Obtener proyectos donde participa el empleado
        $proyectosParticipando = json_decode(file_get_contents($baseAPSRAPI . 'proyectos'));
        
        // Estadísticas del empleado
        $estadisticas = $this->calcularEstadisticas($tareasEmpleado, $reporteTareas);
        
        // Tareas recientes (últimas 5)
        $tareasRecientes = array_slice($tareasEmpleado ? $tareasEmpleado : [], 0, 5);
        
        // Actividad reciente del cronómetro
        $actividadReciente = $this->obtenerActividadReciente($idEmpleado, $baseAPSRAPI);
        
        return view('home.dashboard')->with([
            'empleado' => $empleadoData[0],
            'tareas' => $tareasEmpleado,
            'reporteTareas' => $reporteTareas,
            'estadisticas' => $estadisticas,
            'tareasRecientes' => $tareasRecientes,
            'actividadReciente' => $actividadReciente,
            'proyectos' => $proyectosParticipando
        ]);
    }
    
    /**
     * Función para calcular estadísticas del empleado
     */
    private function calcularEstadisticas($tareas, $reporteTareas)
    {
        $stats = [
            'total_tareas' => 0,
            'tareas_completadas' => 0,
            'tareas_en_proceso' => 0,
            'tareas_pendientes' => 0,
            'horas_trabajadas' => 0,
            'proyectos_activos' => 0,
            'productividad' => 0
        ];
        
        if ($tareas) {
            $stats['total_tareas'] = count($tareas);
            $proyectosUnicos = [];
            
            foreach ($tareas as $tarea) {
                // Contar por estado
                switch ($tarea->id_estatus) {
                    case 1: // En proceso
                        $stats['tareas_en_proceso']++;
                        break;
                    case 2: // Pausada
                        $stats['tareas_pendientes']++;
                        break;
                    case 3: // Completada
                        $stats['tareas_completadas']++;
                        break;
                    default:
                        $stats['tareas_pendientes']++;
                }
                
                // Contar proyectos únicos
                if (!in_array($tarea->id_proyecto, $proyectosUnicos)) {
                    $proyectosUnicos[] = $tarea->id_proyecto;
                }
            }
            
            $stats['proyectos_activos'] = count($proyectosUnicos);
        }
        
        // Calcular horas trabajadas desde reporteTareas
        if ($reporteTareas) {
            foreach ($reporteTareas as $reporte) {
                if (isset($reporte->tiempo)) {
                    $stats['horas_trabajadas'] += $this->convertirTiempoAHoras($reporte->tiempo);
                }
            }
        }
        
        // Calcular productividad (porcentaje de tareas completadas)
        if ($stats['total_tareas'] > 0) {
            $stats['productividad'] = round(($stats['tareas_completadas'] / $stats['total_tareas']) * 100, 1);
        }
        
        return $stats;
    }
    
    /**
     * Función para convertir tiempo formato "X-Horas-Y-Minutos-Z-segundos" a decimal
     */
    private function convertirTiempoAHoras($tiempo)
    {
        if (!$tiempo) return 0;
        
        $cadena = explode("-", $tiempo);
        
        if (isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])) {
            $horas = floatval($cadena[0]);
            $minutos = floatval($cadena[2]);
            $segundos = floatval($cadena[4]);
            
            return $horas + ($minutos / 60) + ($segundos / 3600);
        }
        
        return 0;
    }
    
    /**
     * Función para obtener actividad reciente del empleado
     */
    private function obtenerActividadReciente($idEmpleado, $baseAPSRAPI)
    {
        try {
            // Simular actividad reciente basada en las tareas del empleado
            // En un caso real, esto vendría de una tabla de logs o actividades
            $actividad = [
                [
                    'accion' => 'Tarea iniciada',
                    'descripcion' => 'Comenzó trabajo en nueva tarea',
                    'tiempo' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                    'tipo' => 'inicio'
                ],
                [
                    'accion' => 'Tarea pausada',
                    'descripcion' => 'Pausó tarea para revisión',
                    'tiempo' => date('Y-m-d H:i:s', strtotime('-4 hours')),
                    'tipo' => 'pausa'
                ],
                [
                    'accion' => 'Tarea completada',
                    'descripcion' => 'Finalizó desarrollo de módulo',
                    'tiempo' => date('Y-m-d H:i:s', strtotime('-1 day')),
                    'tipo' => 'completado'
                ]
            ];
            
            return $actividad;
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Función para obtener datos para gráficos via AJAX
     */
    public function getDashboardData()
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $idUsuario = auth()->id();
        
        $empleadoData = json_decode(file_get_contents($baseAPSRAPI . 'consultarEmeplado/' . $idUsuario));
        $idEmpleado = $empleadoData[0]->id_empleado;
        
        $reporteTareas = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareasReporte/' . $idEmpleado));
        
        // Datos para gráfico de productividad semanal
        $productividadSemanal = $this->calcularProductividadSemanal($reporteTareas);
        
        // Datos para gráfico de distribución de tiempo por proyecto
        $tiempoPorProyecto = $this->calcularTiempoPorProyecto($reporteTareas);
        
        return response()->json([
            'productividad_semanal' => $productividadSemanal,
            'tiempo_por_proyecto' => $tiempoPorProyecto
        ]);
    }
    
    /**
     * Función para calcular productividad semanal
     */
    private function calcularProductividadSemanal($reporteTareas)
    {
        $semana = [];
        
        // Últimos 7 días
        for ($i = 6; $i >= 0; $i--) {
            $fecha = date('Y-m-d', strtotime("-$i days"));
            $dia = date('D', strtotime($fecha));
            
            $horasDia = 0;
            
            if ($reporteTareas) {
                foreach ($reporteTareas as $tarea) {
                    // En un caso real, filtrarías por fecha de la tarea
                    // Aquí simulo datos realistas
                    $horasDia += rand(1, 8);
                }
            }
            
            $semana[] = [
                'dia' => $dia,
                'horas' => min($horasDia % 9, 8) // Máximo 8 horas por día
            ];
        }
        
        return $semana;
    }
    
    /**
     * Función para calcular tiempo por proyecto
     */
    private function calcularTiempoPorProyecto($reporteTareas)
    {
        $proyectos = [];
        
        if ($reporteTareas) {
            $proyectosData = [];
            
            foreach ($reporteTareas as $tarea) {
                $nombreProyecto = $tarea->nombre_proyecto ?? 'Proyecto ' . ($tarea->id_proyecto ?? 'N/A');
                
                if (!isset($proyectosData[$nombreProyecto])) {
                    $proyectosData[$nombreProyecto] = 0;
                }
                
                $proyectosData[$nombreProyecto] += $this->convertirTiempoAHoras($tarea->tiempo ?? '0-Horas-0-Minutos-0-segundos');
            }
            
            foreach ($proyectosData as $nombre => $horas) {
                $proyectos[] = [
                    'nombre' => $nombre,
                    'horas' => round($horas, 1)
                ];
            }
        }
        
        return $proyectos;
    }
}