<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Contactos;
use Illuminate\Support\Facades\Response;

class ContactosController extends Controller
{
    //Función para consultar los contactos
    public function consultarContactos($id_cliente){

        $contactos = Contactos::Contactos($id_cliente)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($contactos, 200, $header, JSON_UNESCAPED_UNICODE);
    }

    //Función para consultar los contactos
    public function consultarTodosContactos(){

        $contactos = Contactos::TodosContactos()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($contactos, 200, $header, JSON_UNESCAPED_UNICODE);
    }

    //Función para consultar los contactos
    public function conContacto($id_contacto){

        $contactos = Contactos::ConContacto($id_contacto)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($contactos, 200, $header, JSON_UNESCAPED_UNICODE);
    }

    //Funcion para registrar un contacto
    public function registrarContacto($id_cliente, $nombre, $puesto, $correo, $telefono, $tel_oficina){

        if(!empty($id_cliente) || !empty($nombre) || !empty($puesto) || !empty($correo) || !empty($telefono) || !empty($tel_oficina)){

            $nombreSin_ = str_replace("_", " ", $nombre);
            $puestoSin_ = str_replace("_", " ", $puesto);
            $tel_oficinaSin_ = str_replace("_", " ", $tel_oficina);

            $contacto = Contactos::create([
                'id_cliente' => $id_cliente,
                'nombre' => $nombreSin_,
                'puesto' => $puestoSin_,
                'correo' => $correo,
                'telefono' => $telefono,
                'tel_oficina' => $tel_oficinaSin_,
                'activo' => 1
            ]);


            $mensaje = "Registro del contacto exitoso.";
            return($mensaje);
        }else{
            return $mensaje = "Algo salio mal.";
        }

    }

    //Funcion para registrar un contacto
    public function modificarContacto($id_contacto, $id_cliente, $nombre, $puesto, $correo, $telefono, $tel_oficina){

        if(!empty($id_contacto) ||!empty($id_cliente) || !empty($nombre) || !empty($puesto) || !empty($correo) || !empty($telefono) || !empty($tel_oficina)){

            $nombreSin_ = str_replace("_", " ", $nombre);
            $puestoSin_ = str_replace("_", " ", $puesto);
            $tel_oficinaSin_ = str_replace("_", " ", $tel_oficina);

            $post = Contactos::findOrFail($id_contacto);
            $post->nombre =  $nombreSin_;
            $post->id_cliente =  $id_cliente;
            $post->correo =  $correo;
            $post->telefono =  $telefono;
            $post->puesto = $puestoSin_;
            $post->tel_oficina = $tel_oficinaSin_;
            $post->save();  

            $mensaje = "Actualización del contacto exitoso.";
            return($mensaje);
        }else{
            return $mensaje = "Algo salio mal.";
        }

    }

    //Funcion para registrar un contacto
    public function deshabilitarContacto($id_contacto){

        if(!empty($id_contacto)){

            $post = Contactos::findOrFail($id_contacto);
            $post->activo = 0;
            $post->save();  

            $mensaje = "El contacto se deshabilito exitosamente.";
            return($mensaje);
        }else{
            return $mensaje = "Algo salio mal.";
        }

    }

    //Funcion para registrar un contacto
    public function habilitarContacto($id_contacto){

        if(!empty($id_contacto)){

            $post = Contactos::findOrFail($id_contacto);
            $post->activo = 1;
            $post->save();  

            $mensaje = "El contacto se habilito exitosamente";
            return($mensaje);
        }else{
            return $mensaje = "Algo salio mal.";
        }

    }
}
