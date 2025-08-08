<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Puesto;
use Illuminate\Support\Facades\Response;

class PuestoController extends Controller
{
    //Función para consultar los puestos
    public function consultarPuestos(){
        $puestos = Puesto::Puestos()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($puestos, 200, $header, JSON_UNESCAPED_UNICODE);
    }
}
