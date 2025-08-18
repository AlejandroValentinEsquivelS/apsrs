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
    $data = $request->validate([
        'nombre' => 'required',
        'apPaterno' => 'required',
        'apMaterno' => 'required',
        'correo' => 'required|email',
        'telefono' => 'required',
        'costoHr' => 'required|numeric',
        'puesto' => 'required',
        'area' => 'required',
        'usuario' => 'required',
        'password' => 'required|confirmed'
    ]);

    // Verificar si el correo ya existe
    $empleados = json_decode(file_get_contents($baseAPSRAPI.'empleados'));
    foreach ($empleados as $empleado) {
        if ($empleado->correo == $data['correo']) {
            return back()->with('error', 'El correo ya está registrado')->withInput();
        }
    }

    // Construir parámetros
    $params = [
        'nombre' => str_replace(' ', '_', $data['nombre']),
        'apPaterno' => str_replace(' ', '_', $data['apPaterno']),
        'apMaterno' => str_replace(' ', '_', $data['apMaterno']),
        'correo' => urlencode($data['correo']),
        'telefono' => $data['telefono'],
        'costoHr' => $data['costoHr'],
        'id_puesto' => $data['puesto'],
        'id_area' => $data['area'],
        'usuario' => urlencode($data['usuario']),
        'password' => urlencode(base64_encode($data['password']))
    ];

    try {
        $url = $baseAPSRAPI.'registrarEmpleado/'.implode('/', $params);
        $response = file_get_contents($url);
        
        return redirect()->route('empleado.inicio')->with('success', 'Empleado registrado correctamente');
    } catch (\Exception $e) {
        \Log::error("Error al registrar empleado: ".$e->getMessage());
        return back()->with('error', 'Error al conectar con el servidor')->withInput();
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
