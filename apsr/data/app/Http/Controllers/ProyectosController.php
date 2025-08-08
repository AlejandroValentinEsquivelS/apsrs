<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\HTTP\Requests;

class ProyectosController extends Controller
{
    //Funcion que devuelve la vista de inicio de proyecto
    public function inicioProyecto()
    {
        return view('proyectos.inicioProyecto');
    }
    //Función que devuelve la vista de agregar proyecto
    public function agregarProyecto()
    {
        return view('proyectos.agregarProyecto');
    }

    //Función que devuelve la vista de modificar proyecto
    public function modificarProyecto($id_proyecto)
    {
        return view('proyectos.modificarProyecto', compact('id_proyecto'));
    }

    public function detalleProyecto($id_proyecto)
    {
        return view('proyectos.detalleProyecto', compact('id_proyecto'));
    }

    //Funcion que permite el envio de variables al api detalleProyectos
    public function eliminarDetalle($id_detalle_proyecto, $id_proyecto)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');

        $mensaje = file_get_contents($baseAPSRAPI . "eliminarDetalleProyecto/" . $id_detalle_proyecto);

        return view('proyectos.detalleProyecto', compact('mensaje', 'id_proyecto'));
    }

    //Función que permite registrar un proyecto
    public function registrarProyecto(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();

        $nombre = $data['nombre'];
        $descripcion = $data['descripcion'];
        $costo = $data['costo'];
        $id_cliente = $data['id_cliente'];
        $id_estatus = 5;
        $periodicidad = $data['periodicidad'];
        $estadoPago = $data['estadoPago'];

        $nombre = trim($nombre);
        $descripcion = trim($descripcion);

        if (!empty($nombre) && !empty($descripcion) && $costo != ".") {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $descripcionSinEspacio = str_replace(" ", "_", $descripcion);
            $estadoPagoSinEspacio = str_replace(" ", "_", $estadoPago);

            $proyectos = json_decode(file_get_contents($baseAPSRAPI . 'proyectos'));

            $mensaje = file_get_contents($baseAPSRAPI . "registrarProyecto/" . $nombreSinEspacio . "/" . $descripcionSinEspacio . "/" . $costo . "/" . $id_cliente . "/" . $id_estatus . "/" . $periodicidad . "/" . $estadoPagoSinEspacio . "");

            return view('/proyectos/inicioProyecto', compact('mensaje'));
        } else {

            $mensaje = "Los campos no deben estar vacios";
            return view('/proyectos/agregarProyecto', compact('mensaje'));
        }
    }

    //Función para actualizar un proyecto
    public function actualizarProyecto(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();

        $id_proyecto = $data['id_proyecto'];
        $nombre = $data['nombre'];
        $descripcion = $data['descripcion'];
        $costo = $data['costo'];
        $id_cliente = $data['id_cliente'];
        $id_estatus = $data['id_estatus'];
        $periodicidad = $data['periodicidad'];
        $estadoPago = $data['estadoPago'];

        $nombre = trim($nombre);
        $descripcion = trim($descripcion);

        if (!empty($nombre) && !empty($descripcion) && $costo != ".") {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $descripcionSinEspacio = str_replace(" ", "_", $descripcion);
            $estadoPagoSinEspacio = str_replace(" ", "_", $estadoPago);

            $mensaje = file_get_contents($baseAPSRAPI . "actualizarProyecto/" . $id_proyecto . "/" . $nombreSinEspacio . "/" . $descripcionSinEspacio . "/" . $costo .  "/"  . $id_cliente . "/" . $id_estatus . "/" . $periodicidad . "/" . $estadoPagoSinEspacio . "");

            return view('/proyectos/inicioProyecto', compact('mensaje'));

        } else {

            $mensaje = "Los campos no deben estar vacios";
            return view('/proyectos/modificarProyecto', compact('id_proyecto', 'mensaje'));

        }
    }

    //Función para el registro de detalle de proyecto
    public function registrarDetalleProyecto(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();

        $id_proyecto = $data['id_proyecto'];
        $id_empleado = $data['id_empleado'];
        $rol_empleado = $data['rol_empleado'];

        $mensaje = file_get_contents($baseAPSRAPI . "registrarDetalleProyecto/" . $rol_empleado . "/" . $id_proyecto . "/" . $id_empleado . "");

        return view('/proyectos/detalleProyecto', compact('id_proyecto', 'mensaje'));
    }

    // Función para la vista de proyectos del lider de proyectos
    public function consultarProyectoLider()
    {
        return view('proyectos.consultarProyectosLider');
    }
}
