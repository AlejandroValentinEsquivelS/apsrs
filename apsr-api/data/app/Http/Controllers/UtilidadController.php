<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Utilidad;
use Illuminate\Support\Facades\Response;

class UtilidadController extends Controller
{

    // Función para consultar los 10 primeros proyectos con mayor Utilidad
    public function getProyectosMayorUtilidad () {
        $consultarProyectos = Utilidad::ProyectosDiezProyectos()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarProyectos, 200, $header, JSON_UNESCAPED_UNICODE);
    }
}