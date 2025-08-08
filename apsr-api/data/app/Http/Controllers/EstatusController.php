<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Estatus;
use Illuminate\Support\Facades\Response;


class EstatusController extends Controller
{
    //Función para la consulta de estatus
    public function getEstatus(){
        $estatus = Estatus::Estatus()->get();
        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($estatus, 200, $header, JSON_UNESCAPED_UNICODE);
    }

    public function getEstatusRevision(){
        $estatusRevision = Estatus::EstatusRevision()->get();
        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($estatusRevision, 200, $header, JSON_UNESCAPED_UNICODE);
    }

    public function consultarStatus(){
        $status = Estatus::Consultar()->get();
        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($status, 200, $header, JSON_UNESCAPED_UNICODE);
    }
}
