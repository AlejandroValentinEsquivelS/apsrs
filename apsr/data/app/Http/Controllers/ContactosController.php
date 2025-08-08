<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\HTTP\Requests;



class ContactosController extends Controller
{

    public function contactosInicio($id_cliente)
    {
        return view('contactos.inicioContactos', compact('id_cliente'));
    }

    public function agregarContactos($id_cliente)
    {
        return view('contactos.agregarContactos', compact('id_cliente'));
    }

    public function modificcarContactos($id_contacto)
    {
        return view('contactos.modificarContactos', compact('id_contacto'));
    }


    //Función para registrar un contacto
    public function registrarContacto(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();
        $validacion = 0;

        $id_cliente = $data['id_cliente'];
        $nombre = $data['nombre'];
        $puesto = $data['puesto'];
        $correo = $data['correo'];
        $telefono = $data['telefono'];
        $tel_oficina = $data['tel_oficina'];

        $nombre = trim($nombre);
        $puesto = trim($puesto);
        $correo = trim($correo);
        $tel_oficina = trim($tel_oficina);

        if (!empty($nombre) && !empty($puesto) && !empty($correo) && !empty($tel_oficina)) {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $puestoSinEspacio = str_replace(" ", "_", $puesto);
            $tel_oficinaSinEspacio = str_replace(" ", "_", $tel_oficina);

            $consulta = json_decode(file_get_contents($baseAPSRAPI . 'consultarTodosContactos'));

            foreach ($consulta as $key) {

                if ($key->correo == $correo) {
                    $validacion += 1;
                }
            }

            if ($validacion >= 1) {
                $mensaje = "Registro fallido, el correo electronico ya se encuentra registrado";
                return view('/contactos/agregarContactos', compact('id_cliente', 'mensaje', 'data'));
            } else {
                $mensaje = file_get_contents($baseAPSRAPI . "registrarContacto/" . $id_cliente . "/" . $nombreSinEspacio . "/" . $puestoSinEspacio . "/" . $correo . "/" . $telefono . "/" . $tel_oficinaSinEspacio . "");

                return view('contactos.inicioContactos', compact('id_cliente', 'mensaje'));
            }
        } else {

            $mensaje = "Los campos no deben de estar vacios";
            return view('/contactos/agregarContactos', compact('id_cliente', 'mensaje', 'data'));
        }
    }

    //Función para modificar un contacto
    public function modificarContacto(Request $request)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $data = $request->all();

        $id_contacto = $data['id_contacto'];
        $id_cliente = $data['id_cliente'];
        $nombre = $data['nombre'];
        $puesto = $data['puesto'];
        $correo = $data['correo'];
        $telefono = $data['telefono'];
        $tel_oficina = $data['tel_oficina'];

        $nombre = trim($nombre);
        $puesto = trim($puesto);
        $correo = trim($correo);
        $tel_oficina = trim($tel_oficina);

        if (!empty($nombre) && !empty($puesto) && !empty($correo) && !empty($tel_oficina)) {

            $nombreSinEspacio = str_replace(" ", "_", $nombre);
            $puestoSinEspacio = str_replace(" ", "_", $puesto);
            $tel_oficinaSinEspacio = str_replace(" ", "_", $tel_oficina);


            $mensaje = file_get_contents($baseAPSRAPI . "modificarContacto/" . $id_contacto . "/" . $id_cliente . "/" . $nombreSinEspacio . "/" . $puestoSinEspacio . "/" . $correo . "/" . $telefono . "/" . $tel_oficinaSinEspacio . "");

            return view('contactos.inicioContactos', compact('id_cliente', 'mensaje'));
        } else {
            $mensaje = "Los campos no deben de estar";
            return view('contactos.modificarContactos', compact('id_contacto', 'mensaje'));
        }
    }

    //Función para deshabilitar un contacto
    public function deshabilitarContacto($id_contacto, $id_cliente)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $mensaje = file_get_contents($baseAPSRAPI . "deshabilitarContacto/" . $id_contacto . "");

        return view('contactos.inicioContactos', compact('id_cliente', 'mensaje'));
    }

    //Función para habilitar un contacto
    public function habilitarContacto($id_contacto, $id_cliente)
    {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $mensaje = file_get_contents($baseAPSRAPI . "habilitarContacto/" . $id_contacto . "");

        return view('contactos.inicioContactos', compact('id_cliente', 'mensaje'));
    }
}
