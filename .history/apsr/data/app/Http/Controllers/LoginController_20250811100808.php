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
    public function login(Request $request) {
        $usuario = Usuario::Login($request->input('usuario'), base64_encode($request->input('password')))->get();

        if ($usuario->isNotEmpty()) {
            $id_usuario = $usuario[0]->id_usuario;

            // Autentica el usuario en Laravel
            Auth::loginUsingId($id_usuario);

            $header = [
                'Content-Type' => 'application/json; charset=UTF-8',
                'charset' => 'utf-8'
            ];

            // Devuelve el usuario como JSON
            return Response::json($usuario, 200, $header, JSON_UNESCAPED_UNICODE);
        } else {
            // Usuario no encontrado o contraseña incorrecta
            return Response::json([], 401);
        }
    }

    function sendLogin(Request $request){
        $baseAPSRAPI = config('constants.baseAPRSAPI');

        $post = Http::post($baseAPSRAPI.'login', [
            'usuario' => $request->input("usuario"),
            'password' => $request->input("password"),
        ]);
        
        $usuario = json_decode($post->body(), true);

        // Verifica que la respuesta tenga datos y el campo id_usuario
        if (!empty($usuario) && isset($usuario[0]['id_usuario'])) {
            $id_usuario = $usuario[0]['id_usuario'];
            $tipo = $usuario[0]['tipo_usuario'];
            $nombre = $usuario[0]['usuario'];

            Auth::loginUsingId($id_usuario);

            if ($tipo === "Admin") {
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
