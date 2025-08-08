<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\HTTP\Requests;

class TareasController extends Controller
{
    //Función que devuelve la vista de inicio tareas
    public function inicioTarea($id_proyecto)
    {
        return view('tareas.inicioTarea', compact('id_proyecto'));
    }

    //Función que devuelve la vista de agregar tarea
    public function agregarTarea($id_proyecto)
    {
        return view('tareas.agregarTarea', compact('id_proyecto'));
    }
    //Función que devuelve la vista de agregar tarea
    public function modificarTarea($id_tarea)
    {
        return view('tareas.modificarTarea', compact('id_tarea'));
    }

    //Función para registrar una tarea
    public function registrarTarea(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();
        $validacion = 0;

        $nombre = $data['nombre'];
        $descripcion = $data['descripcion'];
        $id_proyecto = $data['id_proyecto'];
        $id_empleado = $data['id_empleado'];

        $nombre = trim($nombre);
        $descripcion = trim($descripcion);

        if (!empty($nombre) && !empty($descripcion)) {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $descripcionSinEspacio = str_replace(" ", "_", $descripcion);

            $tareas = (json_decode(file_get_contents($baseAPSRAPI . "consultarTarea/" . $id_proyecto)));

            foreach ($tareas as $key) {

                if ($key->nombre == $nombre) {
                    $validacion += 1;
                }
            }

            if ($validacion >= 1) {
                $mensaje = "Registro fallido, el nombre de la tarea ya existe";
                return view('/tareas/agregarTarea', compact('id_proyecto', 'mensaje', 'data'));
            } else {
                $mensaje = file_get_contents($baseAPSRAPI . "registrarTarea/" . $nombreSinEspacio . "/" . $descripcionSinEspacio . "/" . $id_proyecto . "/" . $id_empleado . "");

                return view('/tareas/inicioTarea', compact('id_proyecto', 'mensaje'));
            }
        } else {

            $mensaje = "Los campos no deben de estar vacios";
            return view('/tareas/agregarTarea', compact('id_proyecto', 'mensaje', 'data'));
        }
    }

    public function actualizarTarea(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();

        $id_tarea = $data['id_tarea'];
        $nombre = $data['nombre'];
        $descripcion = $data['descripcion'];
        $id_proyecto = $data['id_proyecto'];
        $id_empleado = $data['id_empleado'];
        $id_estatus = $data['id_estatus'];
        $id_estatusRevision = $data['id_estatusRevision'];

        $nombre = trim($nombre);
        $descripcion = trim($descripcion);

        if (!empty($nombre) && !empty($descripcion)) {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $descripcionSinEspacio = str_replace(" ", "_", $descripcion);

            $mensaje = file_get_contents($baseAPSRAPI . "actualizarTarea/" . $id_tarea . "/" . $nombreSinEspacio . "/" . $descripcionSinEspacio . "/" . $id_proyecto . "/" . $id_empleado . "/" . $id_estatus . "/" . $id_estatusRevision . "");

            return view('/tareas/inicioTarea', compact('id_proyecto', 'mensaje'));

        } else {

            $mensaje = "Los campos no deben estar vacios";
            return view('/tareas/modificarTarea', compact('id_tarea', 'mensaje'));

        }
    }

    //Función para cosultar tareas de los empleados lider de proyectos
    public function consultarTareaLider($id_proyecto)
    {
        return view('tareas.consultarTareas', compact('id_proyecto'));
    }

    //Función que devuelve la vista de agregar tarea
    public function agregarTareaLider($id_proyecto)
    {
        return view('tareas.agregarTareaLider', compact('id_proyecto'));
    }
    //Función que devuelve la vista de agregar tarea
    public function modificarTareaLider($id_tarea)
    {
        return view('tareas.modificarTareaLider', compact('id_tarea'));
    }

    //Función para registrar una tarea
    public function registrarTareaLider(Request $request)
    {

        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();
        $validacion = 0;

        $nombre = $data['nombre'];
        $descripcion = $data['descripcion'];
        $id_proyecto = $data['id_proyecto'];
        $id_empleado = $data['id_empleado'];

        $nombre = trim($nombre);
        $descripcion = trim($descripcion);

        if (!empty($nombre) && !empty($descripcion)) {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $descripcionSinEspacio = str_replace(" ", "_", $descripcion);

            $tareas = (json_decode(file_get_contents($baseAPSRAPI . "consultarTarea/" . $id_proyecto)));

            foreach ($tareas as $key) {

                if ($key->nombre == $nombre) {
                    $validacion += 1;
                }
            }

            if ($validacion >= 1) {
                $mensaje = "Registro fallido, el nombre de la tarea ya existe";
                return view('/tareas/agregarTareaLider', compact('id_proyecto', 'mensaje', 'data'));
            } else {
                $mensaje = file_get_contents($baseAPSRAPI . "registrarTarea/" . $nombreSinEspacio . "/" . $descripcionSinEspacio . "/" . $id_proyecto . "/" . $id_empleado . "");

                return view('/tareas/consultarTareas', compact('id_proyecto', 'mensaje'));
            }
        } else {

            $mensaje = "Los campos no deben de estar vacios";
            return view('/tareas/agregarTareaLider', compact('id_proyecto', 'mensaje', 'data'));
        }

    }

    //Funcion para actualizar la tarea del lider
    public function actualizarTareaLider(Request $request) {

        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();

        $id_tarea = $data['id_tarea'];
        $nombre = $data['nombre'];
        $descripcion = $data['descripcion'];
        $id_proyecto = $data['id_proyecto'];
        $id_empleado = $data['id_empleado'];
        $id_estatus = $data['id_estatus'];
        $id_estatusRevision = $data['id_estatusRevision'];

        $nombre = trim($nombre);
        $descripcion = trim($descripcion);

        if (!empty($nombre) && !empty($descripcion)) {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $descripcionSinEspacio = str_replace(" ", "_", $descripcion);

            $mensaje = file_get_contents($baseAPSRAPI . "actualizarTarea/" . $id_tarea . "/" . $nombreSinEspacio . "/" . $descripcionSinEspacio . "/" . $id_proyecto . "/" . $id_empleado . "/" . $id_estatus . "/" . $id_estatusRevision . "");

            return view('/tareas/consultarTareas', compact('id_proyecto', 'mensaje'));

        } else {

            $mensaje = "Los campos no deben estar vacios";
            return view('/tareas/modificarTareaLider', compact('id_tarea', 'mensaje'));

        }
    }
}
