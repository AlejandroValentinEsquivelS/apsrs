<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\HTTP\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;

class LoginController extends BaseController
{

    function login() {

        if (Auth::id() != 0) {
            return redirect()->back();
        }

        return view('login.login');

    }

    function sendLogin(Request $request){

        $baseAPSRAPI = config('constants.baseAPRSAPI');

        $post = Http::post($baseAPSRAPI.'login', [
            'usuario' => $request->input("usuario"),
            'password' => $request->input("password"),
        ]);
        
        $usuario = json_decode($post->body(), true);
        $usuario = json_decode($post->body(), true);
dd($usuario);




        if (!empty($post->json())) {

            foreach ($usuario as $login) {
                $tipo = $login['tipo_usuario'];
                $nombre = $login['usuario'];
                $id_usuario = $login['id_usuario'];
             }

            Auth::loginUsingId($id_usuario);
            if ($tipo == "Admin") {
                return redirect('homeAdmin');
            } else {
                return redirect('homeEmpleado');
            }
        
        } else {
            return redirect()->route('login')
                 ->with(['mensaje'=> "El usuario o la contraseña es incorrecta"]);
        }

    }

    function sendLoginOut()
    {
        Auth::logout();
        return redirect('login');
    }

    function recuperarContrasena(){

        if (Auth::id() != 0) {
            return redirect()->back();
        }
        
        return view('login.recuperarContrasena');
    }

    function recuperarPassword(Request $request) {
        $baseAPSRAPI = config('constants.baseAPRSAPI');
        $post = Http::post($baseAPSRAPI.'recuperarContrasena', [
            'correo' => $request->input("correo"),
        ]);

        return redirect('recuperarPassword')
        ->with(['mensaje'=> $post->json()]);
    }
    
}
