<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Response;

class ProyectosController extends Controller
{
    //Función para consultar todos los proyectos
    public function getProyectos(){
        $proyecto = Proyecto::Proyectos()->get();
        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($proyecto, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    //Función para consultar un proyecto en especifico
    public function consultarProyecto($id_proyecto){

        $consultarProyecto = Proyecto::ConsultarProyecto($id_proyecto)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarProyecto, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    //Función para registrar un proyecto
    public function registrarProyecto($nombre, $descripcion, $costo, $id_cliente, $id_estatus, $periodicidad, $estadoPago){
        

        if(!empty($nombre) || !empty($descripcion) || !empty($costo) || !empty($id_cliente) || !empty($id_estatus) || !empty($periodicidad) || !empty($estadoPago)){

            $nombreSin_ = str_replace("_", " ", $nombre);
            $descripcionSin_ = str_replace("_", " ", $descripcion);
            $estadoPagoSin_ = str_replace("_", " ", $estadoPago);

            $proyecto = Proyecto::create([
                'nombre' => $nombreSin_,
                'descripcion' => $descripcionSin_,
                'costo' => $costo,
                'utilidad' => 0,
                'progreso' => 0,
                'id_cliente' => $id_cliente,
                'id_estatus' => $id_estatus,
                'periodicidad' => $periodicidad,
                'estadoPago' => $estadoPagoSin_
            ]);

            $mensaje = "Registro del proyecto exitoso";

            return($mensaje);

        } else {

            return $mensaje = "Hubo un error en el registro";

        }

    }

    //Función que permite la actualización de un proyecto
    public function actualizarProyecto($id_proyecto, $nombre, $descripcion, $costo, $id_cliente, $id_estatus, $periodicidad, $estadoPago){
        
        if(!empty($nombre) || !empty($descripcion) || !empty($costo) || !empty($utilidad) || !empty($id_cliente) || !empty($id_estatus) || !empty($periodicidad) || !empty($estadoPago)){

            $nombreSin_ = str_replace("_", " ", $nombre);
            $descripcionSin_ = str_replace("_", " ", $descripcion);
            $estadoPagoSin_ = str_replace("_", " ", $estadoPago);

            $post = Proyecto::findOrFail($id_proyecto);
            $post->nombre = $nombreSin_;
            $post->descripcion = $descripcionSin_;
            $post->costo = $costo;
            $post->id_cliente = $id_cliente;
            $post->id_estatus = $id_estatus;
            $post->periodicidad = $periodicidad;
            $post->estadoPago = $estadoPagoSin_;
            $post->save();

            $mensaje = "Actualización del proyecto exitoso";

            return($mensaje);

        } else {

            return $mensaje = "Hubo un error en el registro";

        }
    }

    // Función para consultar los proyectos de un empleado lider del proyecto
    public function getProyectosPorEmpleado($id_usuario) {

        $consultarProyectos = Proyecto::ProyectosEmpleado($id_usuario)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarProyectos, 200, $header, JSON_UNESCAPED_UNICODE);
    }
}