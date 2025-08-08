<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Cliente;
use Illuminate\Support\Facades\Response;

class ClientesController extends BaseController
{
    

    public function getClientes()
    {
    	

        $clientes = Cliente::Clientes()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($clientes, 200, $header, JSON_UNESCAPED_UNICODE);

        //echo("hola");


    
    }

    public function consultarClienteEspecifico($id_cliente)
    {
    	

        $clientes = Cliente::ConsultarClienteEspecifico($id_cliente)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($clientes, 200, $header, JSON_UNESCAPED_UNICODE);

        //echo("hola");


    
    }


        public function insertarClientes($nombre,$razonSocial, $pertenece){

            if (!empty($nombre) || !empty($razonSocial)){

            $nombreSin_=str_replace("_"," ",$nombre);
            $razonSocialSin_=str_replace("_"," ",$razonSocial);



            $clinete = Cliente::create([

                'nombre' => $nombreSin_,
                'razon_social' => $razonSocialSin_,
                'activo' => 1,
                'pertenece' => $pertenece
               
            ]);

            $mensaje="Registro de cliente exitoso.";

        return ($mensaje);
        }else{
            return $mensaje="Algo salio mal.";
        }


        }



        public function modificarClientes($idCliente){


        $clientesModificar = Cliente::ModificarClientes($idCliente)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($clientesModificar, 200, $header, JSON_UNESCAPED_UNICODE);


        }

        public function actualizacionClientes($nombre,$razonSocial,$idCliente,$pertenece){

        if (!empty($nombre) || !empty($razonSocial) ){

            $nombreSin_=str_replace("_"," ",$nombre);
            $razonSocialSin_=str_replace("_"," ",$razonSocial);

            $post = Cliente::findOrFail($idCliente);
            $post->nombre =  $nombreSin_;
            $post->razon_social = $razonSocialSin_;
            $post->pertenece = $pertenece;

            $post->save();   

            $mensaje="Actualización de cliente exitoso.";

        return ($mensaje);
        }else{
            return $mensaje="Algo salio mal.";
        }


        }

        public function eliminacionClientes($idCliente){

        if (!empty($idCliente)){

           
            $post = Cliente::findOrFail($idCliente);
            $post->activo =  0;
            $post->save();   

            $mensaje="El cliente se ha desabilitado correctamente.";

        return ($mensaje);
        }else{
            return $mensaje="Algo salio mal.";
        }


        }

    public function habilitarCliente($idCliente)
    {

        if (!empty($idCliente)) {


            $post = Cliente::findOrFail($idCliente);
            $post->activo =  1;
            $post->save();

            $mensaje = "El cliente se ha habilitado correctamente.";

            return ($mensaje);
        } else {
            return $mensaje = "Algo salio mal.";
        }
    }

        
}