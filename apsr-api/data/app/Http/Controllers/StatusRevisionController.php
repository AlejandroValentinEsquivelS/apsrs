<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\StatusRevision;
use Illuminate\Support\Facades\Response;

class StatusRevisionController extends Controller
{
    //Función para consultar las estados de revision de las tareas
    public function consultar(){
        $statusRevision = StatusRevision::Consultar()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($statusRevision, 200, $header, JSON_UNESCAPED_UNICODE);
    }
}
