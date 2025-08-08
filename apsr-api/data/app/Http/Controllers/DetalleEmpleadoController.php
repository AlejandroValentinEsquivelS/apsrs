<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\DetalleEmpleado;
use Illuminate\Support\Facades\Response;

class DetalleEmpleadoController extends Controller
{
    //Función para consultar los detalles del empleado
    public function consultarDetalleEmpleado($id_empleado){
        $consultarDetalle = DetalleEmpleado::ConsultarDetalle($id_empleado)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarDetalle, 200, $header, JSON_UNESCAPED_UNICODE);


    }
}
