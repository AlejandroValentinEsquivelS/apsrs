<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Tarea;
use App\Models\Detalle_Tarea;
use App\Models\Utilidad;
use Illuminate\Support\Facades\Response;

class EmpleadosHorasController extends BaseController
{
    

        public function mostrarDetalle($idUsuario){

        $tareas = Tarea::Tareas($idUsuario)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($tareas, 200, $header, JSON_UNESCAPED_UNICODE);
            }

        public function detalleTareasReporte($id_empleado){

        $tareas = Tarea::TareasReporte($id_empleado)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($tareas, 200, $header, JSON_UNESCAPED_UNICODE);
            }

        public function guardarHoraInicio($horaInicio,$id_tarea,$id_empleado){



        $detalle_tarea = Detalle_Tarea::create([

                'fecha_ini' => $horaInicio,
                'id_tarea' => $id_tarea,
                'id_empleado' => $id_empleado,
                
               
            ]);
         
         echo("Se ha iniciado la tarea correctamente ");



    }

        public function ultimoRegistroTarea($id_tarea){



        $detalle_tarea = Detalle_Tarea::ultimoRegistro($id_tarea)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($detalle_tarea, 200, $header, JSON_UNESCAPED_UNICODE);


    }



    public function actualizacionHoraFin($horaFin,$idDetalleTarea,$diferencia){



            $post = Detalle_Tarea::findOrFail($idDetalleTarea);
            $post->fecha_fin = $horaFin ;
            $post->tiempo = $diferencia ;

            $post->save();   

            $mensaje="La Tarea se ha detenido correctamente.";

            return ($mensaje);



    }

    public function modificarEstatusTarea($id_tarea,$id_estatus){


            $post = Tarea::findOrFail($id_tarea);
            $post->id_estatus = $id_estatus ;
            
            $post->save();





    }


    public function modificarEstatusTareaRevision($id_tarea,$id_estatus){


            $post = Tarea::findOrFail($id_tarea);
            $post->id_estatusRevision = $id_estatus ;
            
            $post->save();


    }

    public function detalleTarea($idTarea){

        $detalleTarea = Detalle_Tarea::Detalle($idTarea)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($detalleTarea, 200, $header, JSON_UNESCAPED_UNICODE);
        
        }


       public function consultarEmpleado($idUsuario){

        $idEmpleadoLider = Tarea::ConsultarEmpleado($idUsuario)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($idEmpleadoLider, 200, $header, JSON_UNESCAPED_UNICODE);
        
        }
        public function detalleTareasTerminadas($idEmpleado){

        $detalleTareasTerminadas = Tarea::TareasTerminadas($idEmpleado)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($detalleTareasTerminadas, 200, $header, JSON_UNESCAPED_UNICODE);
        
        }

        public function detalleUtilidad($idProyecto){

        $detalleTarea = Detalle_Tarea::DetalleUtilidad($idProyecto)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($detalleTarea, 200, $header, JSON_UNESCAPED_UNICODE);
        
        }

       public function detalleUtilidadEmpleado($idProyecto, $id_empleado){

        $detalleTarea = Detalle_Tarea::DetalleUtilidadEmpleado($idProyecto, $id_empleado)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($detalleTarea, 200, $header, JSON_UNESCAPED_UNICODE);
        
        }
        

        
    public function consultarUtilidad($idProyecto){


        $detalleUtilidad = Utilidad::DetalleUtilidad($idProyecto)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($detalleUtilidad, 200, $header, JSON_UNESCAPED_UNICODE);        
                
        
        }

        public function insertarUtilidad($idProyecto, $costo, $utilidad){

                $utilidad = Utilidad::create([

                'costo_total' => $costo,
                'utilidad' => $utilidad,
                'id_proyecto' => $idProyecto,
                
               
            ]);
         
        
        }


        public function actualizarUtilidad($idProyecto, $costo, $utilidad){

            $post = Utilidad::findOrFail($idProyecto);
            $post->costo_total = $costo ;
            $post->utilidad = $utilidad ;
            
            $post->save();

        
        }

        public function mostrarUtilidadProyectos(){

        $detalleUtilidadProyetco = Utilidad::DetalleUtilidadProyecto()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($detalleUtilidadProyetco, 200, $header, JSON_UNESCAPED_UNICODE);        
                
   
        }
       
       public function mostrarProyectoPorTarea($idTarea){

        $proyecto = Tarea::ProyectoTarea($idTarea)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($proyecto, 200, $header, JSON_UNESCAPED_UNICODE);        
                
   
        }

        public function consultarAvanceProyecto($idProyecto){

        $avance = Tarea::AvanceProyecto($idProyecto)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($avance, 200, $header, JSON_UNESCAPED_UNICODE);

                
   
        }

        // Función para consultar por filtro las tareas 
        public function filtroTareas($idEmpleado, $statusRevision){

            $tareasRevisar = Tarea::FiltroTareas($idEmpleado, $statusRevision)->get();
    
            $header = array(
                'Content-Type' => 'application/json; charset=UTF-8',
                'charset' => 'utf-8'
            );
    
            return Response::json($tareasRevisar, 200, $header, JSON_UNESCAPED_UNICODE);
            
            }

        // Función para consultar por filtro las tareas del empleado
        public function mostrarDetalleFiltro($idUsuario, $estatus){

            $tareas = Tarea::TareasFiltro($idUsuario, $estatus)->get();
        
            $header = array(
                'Content-Type' => 'application/json; charset=UTF-8',
                'charset' => 'utf-8'
            );
    
            return Response::json($tareas, 200, $header, JSON_UNESCAPED_UNICODE);
        }
}