<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Usuario;


class ImagenController extends Controller
{

    public function subirArchivo(Request $request)
 {
        
        $post = Usuario::findOrFail($request->input('id_usuario'));
        $post->url_imagen = $request->input('nombre_archivo');
        $post->save();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json(200, $header, JSON_UNESCAPED_UNICODE);
 }
 
}