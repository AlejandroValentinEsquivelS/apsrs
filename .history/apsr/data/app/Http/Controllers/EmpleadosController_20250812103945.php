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
use Illuminate\Support\Facades\Http;

public function registrarEmpleado(Request $request)
{
    $baseAPSRAPI = config('constants.baseAPRSAPI');
    $data = $request->all();
    $validacion = 0;

    $nombre = isset($data['nombre']) ? trim($data['nombre']) : '';
    $apPaterno = isset($data['apPaterno']) ? trim($data['apPaterno']) : '';
    $apMaterno = isset($data['apMaterno']) ? trim($data['apMaterno']) : '';
    $correo = isset($data['correo']) ? $data['correo'] : '';
    $n_usuario = isset($data['n_usuario']) ? $data['n_usuario'] : '';
    $password = isset($data['password']) ? $data['password'] : '';
    $telefono = isset($data['telefono']) ? $data['telefono'] : '';
    $costoHr = isset($data['costoHr']) ? $data['costoHr'] : '';
    $id_puesto = isset($data['puesto']) ? $data['puesto'] : '';
    $id_area = isset($data['area']) ? $data['area'] : '';

    // Validar campos obligatorios
    if (!empty($nombre) && !empty($apPaterno) && !empty($apMaterno) && !empty($correo) && !empty($n_usuario) && !empty($password)) {

        // Validar que no exista correo repetido llamando a la API empleados
        $empleadosResponse = Http::get($baseAPSRAPI . 'empleados');

        if ($empleadosResponse->successful()) {
            $empleados = $empleadosResponse->json();

            foreach ($empleados as $empleado) {
                if (isset($empleado['correo']) && $empleado['correo'] == $correo) {
                    $validacion++;
                }
            }
        } else {
            $mensaje = "Error al consultar empleados desde la API";
            return view('empleados.agregarEmpleado', compact('data', 'mensaje'));
        }

        if ($validacion >= 1) {
            $mensaje = "Registro fallido, el correo electrónico ya se encuentra registrado";
            return view('empleados.agregarEmpleado', compact('data', 'mensaje'));
        } else {
            // Preparar payload para enviar por POST
            $payload = [
                'nombre'    => $nombre,
                'apPaterno' => $apPaterno,
                'apMaterno' => $apMaterno,
                'correo'    => $correo,
                'telefono'  => $telefono,
                'costoHr'   => $costoHr,
                'id_puesto' => $id_puesto,
                'id_area'   => $id_area,
                'n_usuario' => $n_usuario,
                'password'  => $password,
            ];

            // Enviar POST a la API registrarEmpleado
            $response = Http::post($baseAPSRAPI . 'registrarEmpleado', $payload);

            if ($response->successful()) {
                $mensaje = $response->body();
                return view('empleados.inicioEmpleado', compact('mensaje'));
            } else {
                $mensaje = "Error al registrar empleado: Código " . $response->status();
                return view('empleados.agregarEmpleado', compact('data', 'mensaje'));
            }
        }

    } else {
        $mensaje = "Los campos obligatorios no deben estar vacíos";
        return view('empleados.agregarEmpleado', compact('data', 'mensaje'));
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
