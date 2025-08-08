<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Area;
use Illuminate\Support\Facades\Response;

class AreaController extends Controller
{
    //Función para consultar las areas
    public function consultarAreas(){
        $areas = Area::Areas()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($areas, 200, $header, JSON_UNESCAPED_UNICODE);
    }
}
