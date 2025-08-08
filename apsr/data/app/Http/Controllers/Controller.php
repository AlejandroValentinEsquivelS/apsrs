<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function subirArchivo(Request $request)
 {
    $baseAPSRAPI = config('constants.baseAPRSAPI');
    // si existe imagen se va a eliminar la imagen guardada
    if ($request -> input('nombreImagen') != "avatar.png") {
        Storage::delete('public/'.$request -> input('nombreImagen'));

    }
        
        //Recibimos el archivo y lo guardamos en la carpeta storage/app/public
        $file = $request->file('archivo')->store('public');
        // $nombreArchivo = asset('/data/storage/app/public').'/'.pathinfo($file, PATHINFO_FILENAME).'.'.pathinfo($file, PATHINFO_EXTENSION);
        $nombreArchivo = pathinfo($file, PATHINFO_FILENAME).'.'.pathinfo($file, PATHINFO_EXTENSION);

        $post = Http::post($baseAPSRAPI.'subir/imagen', [
            'id_usuario' => Auth::id(),
            'nombre_archivo' => $nombreArchivo,
        ]);

        return redirect()->back();
 }
 
}
