<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\HTTP\Requests;


class ClientesController extends BaseController
{
  public function inicioClientes()
  {

    return view('index');
  }
  public function agregarClientes()
  {

    return view('clientes.agregar');
  }

  public function modificarClientes($id_cliente)
  {


    return view('clientes.clientesModificar', compact('id_cliente'));
  }



  public function insertarClientes(Request $request)
  {
    $baseAPSRAPI = config('constants.baseAPRSAPI');
    $data = $request->all();
    $validacion = 0;
    
    $nombre=$data['nombre'];
    $razonSocial=$data['razonSocial'];
    $pertenece=$data['pertenece'];

    $nombre = trim($nombre);
    $razonSocial = trim($razonSocial);

    if (!empty($nombre) && !empty($razonSocial)) {

      $nombreSinEspacios = str_replace(" ", "_", $nombre);
      $razonSocialSinEspacios = str_replace(" ", "_", $razonSocial);

      $clientes = json_decode(file_get_contents($baseAPSRAPI . 'clientes'));

      foreach ($clientes as $key) {
        if ($key->razon_social == $razonSocial) {
          $validacion += 1;
        }
      }

      if ($validacion >= 1) {

        $mensaje = "Fallo el registro, la razón social ya existe";
        return view('/clientes/agregar', compact('mensaje', 'data'));
      } else {
        $mensaje=file_get_contents($baseAPSRAPI."insertarClientes/".$nombreSinEspacios."/".$razonSocialSinEspacios."/".$pertenece);	

        return view('index', compact('mensaje'));
      }
    } else {

        $mensaje = "Los campos deben de contener información";
        return view('/clientes/agregar', compact('mensaje'));

    }
  }

  public function actualizarClientes(Request $request)
  {

    $baseAPSRAPI = config('constants.baseAPRSAPI');
    $data = $request->all();

    $id_cliente=$data['id_cliente'];
    $nombre=$data['nombre'];
    $razonSocial=$data['razonSocial'];
    $pertenece=$data['pertenece'];

    $nombre = trim($nombre);
    $razonSocial = trim($razonSocial);

    if(!empty($nombre) && !empty($razonSocial)) {

      $nombreSinEspacios = str_replace(" ", "_", $nombre);
      $razonSocialSinEspacios = str_replace(" ", "_", $razonSocial);


      $mensaje=file_get_contents($baseAPSRAPI."actualizacionClientes/".$nombreSinEspacios."/".$razonSocialSinEspacios."/".$id_cliente."/".$pertenece);    
  
      return view('index', compact('mensaje'));
      
    } else {
      
      $mensaje = "Los campos deben de contener información";
      return view('/clientes/agregar', compact('mensaje', 'id_cliente'));
    }
    
  }


  public function eliminarClientes($id_cliente)
  {

    $baseAPSRAPI = config('constants.baseAPRSAPI');

    $mensaje = file_get_contents($baseAPSRAPI . "eliminacionClientes/" . $id_cliente . "");

    return view('index', compact('mensaje'));
  }

  //Funcion para habilitar el cliente
  public function habilitarCliente($id_cliente)
  {
    $baseAPSRAPI = config('constants.baseAPRSAPI');
    $mensaje = file_get_contents($baseAPSRAPI . "habilitarCliente/" . $id_cliente . "");

    return view('index', compact('mensaje'));
  }
}
