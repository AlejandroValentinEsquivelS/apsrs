<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Tarea;
use Illuminate\Support\Facades\Response;

class TareasController extends Controller
{
    //Función para consultar un proyecto en especifico
    public function consultarTarea($id_proyecto){

        $consultaTarea = Tarea::ConsultarTareas($id_proyecto)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultaTarea, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    //Función para consultar un proyecto en especifico
    public function tareaEspecifico($id_tarea){

        $consultaTarea = Tarea::ConsultarTareaEspecifico($id_tarea)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultaTarea, 200, $header, JSON_UNESCAPED_UNICODE);

    }



    //Función para registrar una tarea
    public function registrarTarea($nombre, $descripcion, $id_proyecto, $id_empleado){

        if(!empty($nombre) || !empty($descripcion) || !empty($id_proyecto) || !empty($id_empleado)){

            $nombreSin_ = str_replace("_", " ", $nombre);
            $descripcionSin_ = str_replace("_", " ", $descripcion);

            $proyecto = Tarea::create([
                'nombre' => $nombreSin_,
                'descripcion' => $descripcionSin_,
                'id_proyecto' => $id_proyecto,
                'id_empleado' => $id_empleado,
                'id_estatus' => 1|,
                'id_estatusRevision' =>1
            ]);

            $mensaje = "La tarea se registró con exito";

            return($mensaje);

        } else {

            return $mensaje = "Hubo un error en el registro";

        }
    }

    //Función para actualizar una tarea
    public function actualizarTarea($id_tarea, $nombre, $descripcion, $id_proyecto, $id_empleado, $id_estatus, $id_estatusRevision){

        if(!empty($id_tarea) || !empty($nombre) || !empty($descripcion) || !empty($id_proyecto) || !empty($id_empleado)){

            $nombreSin_ = str_replace("_", " ", $nombre);
            $descripcionSin_ = str_replace("_", " ", $descripcion);

            $post = Tarea::findOrFail($id_tarea);
            $post->nombre = $nombreSin_;
            $post->descripcion = $descripcionSin_;
            $post->id_proyecto = $id_proyecto;
            $post->id_empleado = $id_empleado;
            $post->id_estatus = $id_estatus;
            $post->id_estatusRevision = $id_estatusRevision;
            $post->save();

            $mensaje = "La tarea se actualizó con exito";

            return($mensaje);

        } else {

            return $mensaje = "Hubo un error en el registro";

        }
    }
}
