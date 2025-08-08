<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\DetalleProyecto;
use App\Models\Detalle_Tarea;
use Illuminate\Support\Facades\Response;

class DetalleProyectoController extends Controller
{
    //Función para consultar los detalles de un proyecto en especifico
    public function consultarDetalleProyecto($id_proyecto, $rol_detalle){

        $consultarDetalle = DetalleProyecto::ConsultarDetalleProyecto($id_proyecto, $rol_detalle)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarDetalle, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    public function detalleProyecto($id_proyecto){

        $consultarDetalle = DetalleProyecto::DetalleProyecto($id_proyecto)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarDetalle, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    //Función para consultar los proyectos en los que a participado un empleado
    public function detalleEmpleadoProyecto($id_empleado){

        $consultarDetalle = DetalleProyecto::ProyectoEmpleado($id_empleado)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarDetalle, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    //Función para el registro del detalle de un proyecto
    public function registrarDetalleProyecto($rol_empleado, $id_proyecto, $id_empleado)
    {

        if (!empty($rol_empleado) || !empty($id_proyecto) || !empty($id_empleado)) {
            $detalle = DetalleProyecto::create([
                'rol_empleado' => $rol_empleado,
                'id_proyecto' => $id_proyecto,
                'id_empleado' => $id_empleado
            ]);

            $mensaje = "El empleado se agregó correctamente";

            return ($mensaje);
        } else {
            return $mensaje = "Algo salio mal.";
        }
    }

    //Función para consultar el número de proyectos en el que esta un empleado como lider de proyecto
    public function consultarProyectosEmpleadoLider($id_usuario) {

        $proyectos = DetalleProyecto::ConsultarNumeroProyecto($id_usuario);

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($proyectos, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    // Función para obtener a los empleados del proyecto con el costo total

    public function empleadosCostoTotalProyecto ($idProyecto) {

        $empleados = DetalleProyecto::EmpleadosProyecto($idProyecto)->get();
        $arreglo= [] ;

        foreach ($empleados as $empleado) {
            $detalleTarea = Detalle_Tarea::DetalleUtilidadEmpleado($idProyecto, $empleado->id_empleado)->get();

            $sumahe=0;
            $sumame=0;
            $sumase=0;
            $horastotales=0;
            $horastotalesm=0;
            $horastotales=0;
            $costoTotal=0;
            foreach ($detalleTarea as $key) {

                    $tiempo = $key->tiempo;
                    $tiempoSin_=str_replace("-"," ",$tiempo);
    
                         $cadena = explode("-", $tiempo);
                         if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                         $horas = $cadena[0] ;
                         $min = $cadena[2] ;
                         $seg = $cadena[4] ;
    
                         $sumahe = $sumahe +$horas;
                         $sumame = $sumame +$min;
                         $sumase = $sumase +$seg;
    
                         //$sumahe = 100;
                         //$sumame = 210;   
                         //$sumase = 20;
    
                           if($sumase >= 60 ){
                            $division = $sumase / 60;
                            $divEntera = floor($division);
                            $residuo = $sumase % 60;
    
                            $sumase = $residuo;
                            $sumame = $sumame+$divEntera; 
                         }if($sumame >= 60){
                            $divisionm = $sumame / 60;
                            $divEnteram = floor($divisionm);
                            $residuom = $sumame % 60;
    
                            $sumame = $residuom;
                            $sumahe = $sumahe+$divEnteram;
                            }
    
    
                            $horastotaless = ($sumase / 3600);
                            $horastotalesm = ($sumame / 60);
    
                            $horastotales = $sumahe + $horastotaless +$horastotalesm; 
    
                            $horastotalestruncar = bcdiv($horastotales, 1, 4);
    
    
                            $costoPorhora = $key->costoHr;
    
                            $costoTotal = $costoPorhora * $horastotalestruncar;

                            

                        }
            }
            
            $array = [
                "empleado" => $empleado->nombre,
                "costoTotal" => number_format($costoTotal)
            ];

            array_push ( $arreglo , $array );
        };

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($arreglo, 200, $header, JSON_UNESCAPED_UNICODE);

    }

        //Funcion para eliminar un empleado del proyecto
        public function eliminarDetalleProyecto($id_detalle_proyecto){
            $detalleProyecto = DetalleProyecto::find($id_detalle_proyecto);
            $detalleProyecto->delete();

            $mensaje = "El empleado se a eliminado correctamente";
    
            return ($mensaje);
        }
}
