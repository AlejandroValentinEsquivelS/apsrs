<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\HTTP\Requests;

class EmpleadosController extends Controller
{
    //Función para mostrar la vista de inicio de empleado
    public function inicioEmpleados()
    {
        return view('empleados.inicioEmpleado');
    }

    //Función para mostrar la vista de agregar empleado
    public function agregarEmpleado()
    {
        return view('empleados.agregarEmpleado');
    }

    //Función para mostrar la vista de eliminar empleado
    public function eliminarEmpleado($id_empleado)
    {
        return view('empleados.eliminarEmpleado', compact('id_empleado'));
    }

    //Función para mostrar la vista de modificar empleado
    public function modificarEmpleado($id_empleado)
    {
        return view('empleados.modificarEmpleado', compact('id_empleado'));
    }

    //Funcion para el envio de datos a la API registrarEmpleado

public function registrarEmpleado(Request $request)
{
    $baseAPSRAPI = config('constants.baseAPRSAPI');
    $data = $request->all();
    $validacion = 0;

    // Obtenemos los datos con valores por defecto
    $nombre = $data['nombre'] ?? '';
    $apPaterno = $data['apPaterno'] ?? '';
    $apMaterno = $data['apMaterno'] ?? '';
    $correo = $data['correo'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $costoHr = $data['costoHr'] ?? '';
    $id_puesto = $data['puesto'] ?? '';
    $id_area = $data['area'] ?? '';
    $usuario = $data['usuario'] ?? '';
    $password = $data['password'] ?? '';

    // Limpiamos los campos
    $nombre = trim($nombre);
    $apPaterno = trim($apPaterno);
    $apMaterno = trim($apMaterno);

    if(!empty($nombre) && !empty($apPaterno) && !empty($apMaterno) && !empty($usuario) && !empty($password)) {

        // Codificamos los parámetros para URL
        $nombreSinEspacios = urlencode(str_replace(" ", "_", $nombre));
        $apPaternoSinEspacios = urlencode(str_replace(" ", "_", $apPaterno));
        $apMaternoSinEspacio = urlencode(str_replace(" ", "_", $apMaterno));
        $correoEncoded = urlencode($correo);
        $usuarioEncoded = urlencode($usuario);
        $passwordEncoded = urlencode(base64_encode($password));

        // Verificamos si el correo ya existe
        $empleados = json_decode(file_get_contents($baseAPSRAPI.'empleados'));
        foreach ($empleados as $key) {
            if ($key->correo == $correo) {
                $validacion += 1;
            }
        }

        if ($validacion >= 1) {
            $mensaje = "Registro fallido, el correo electronico ya se encuentra registrado";
            $data['usuario'] = $usuario;
            return view('/empleados/agregarEmpleado', compact('data', 'mensaje'));
        } else {
            // Construimos la URL correctamente codificada
            $url = $baseAPSRAPI."registrarEmpleado/" . 
                  $nombreSinEspacios . "/" . 
                  $apPaternoSinEspacios . "/" . 
                  $apMaternoSinEspacio . "/" . 
                  $correoEncoded . "/" . 
                  $telefono . "/". 
                  $costoHr . "/".
                  $id_puesto."/".
                  $id_area."/".
                  $usuarioEncoded."/".
                  $passwordEncoded;

            // Verificamos la URL antes de usarla (para depuración)
            // dd($url); // Puedes usar esto para ver cómo queda la URL

            $mensaje = file_get_contents($url);
            return view('/empleados/inicioEmpleado', compact('mensaje'));
        }
    } else {
        $mensaje = "Todos los campos obligatorios deben estar completos";
        $data['usuario'] = $usuario;
        return view('/empleados/agregarEmpleado', compact('data', 'mensaje'));
    }
}

    //Función para la actualización de un empleado
    public function actualizarEmpleado(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();

        $id_empleado = $data['idEmpleado'];
        $nombre = $data['nombre'];
        $apPaterno = $data['apPaterno'];
        $apMaterno = $data['apMaterno'];
        $correo = $data['correo'];
        $telefono = $data['telefono'];
        $costoHr = $data['costoHr'];
        $id_puesto = $data['puesto'];
        $id_area = $data['area'];

        $nombre = trim($nombre);
        $apPaterno = trim($apPaterno);
        $apMaterno = trim($apMaterno);

        if( !empty($nombre) && !empty($apPaterno) && !empty($apMaterno)) {

        $nombreSinEspacios = str_replace(" ", "_", $nombre);
        $apPaternoSinEspacios = str_replace(" ", "_", $apPaterno);
        $apMaternoSinEspacio = str_replace(" ", "_", $apMaterno);

        $mensaje = file_get_contents($baseAPSRAPI."actualizarEmpleado/" . $id_empleado . "/" . $nombreSinEspacios . "/" . $apPaternoSinEspacios . "/" . $apMaternoSinEspacio . "/" . $correo . "/" . $telefono . "/" . $costoHr . "/".$id_puesto."/".$id_area."");

        return view('/empleados/inicioEmpleado', compact('mensaje'));

        } else {

            $mensaje = "Los campos no deben de estar vacios";
            return view('/empleados/modificarEmpleado', compact('id_empleado', 'mensaje'));
        }



    }

    //Función para deshabilitar un empleado
    public function deshabilitarEmpleado($id_empleado)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $mensaje = file_get_contents($baseAPSRAPI."deshabilitarEmpleado/" . $id_empleado . "");

        return view('/empleados/inicioEmpleado', compact('mensaje'));
    }

    //Función para habilitar un empleado
    public function habilitarEmpleado($id_empleado)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $mensaje = file_get_contents($baseAPSRAPI."habilitarEmpleado/" . $id_empleado . "");

        return view('/empleados/inicioEmpleado', compact('mensaje'));
    }
}
