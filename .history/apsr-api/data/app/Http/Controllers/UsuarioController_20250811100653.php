<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Response;
use App\Mail\RecuperarContraseña;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Authenticatable;

class UsuarioController extends Controller
{
    
    public function login(Request $request) {
        // Busca el usuario que coincide con usuario y password codificada en base64
        $usuario = Usuario::Login($request->input('usuario'), base64_encode($request->input('password')))->get();

        if ($usuario->isNotEmpty()) {
            $id_usuario = $usuario[0]->id_usuario;

            // Autentica el usuario en Laravel
            Auth::loginUsingId($id_usuario);

if (!Auth::check()) {
    return redirect()->route('login')->with('mensaje', 'No se pudo autenticar el usuario');
}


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


    public function recuperarContrasena(Request $request) {

        $usuario = Usuario::ConsultarCorreo($request->input('correo'))->first();

        if (!empty($usuario)) {
            $obj = new \stdClass();
            $obj->nombre = $usuario->nombre." ".$usuario->ap_paterno." ".$usuario->ap_materno;
            $obj->usuario = $usuario->usuario;
            $obj->contrasena = base64_decode($usuario->password);
            Mail::to($usuario->correo)->send(new RecuperarContraseña($obj));
            $mensaje = "Correo enviado";
        } else {
            $mensaje = "Correo no existe";
        }

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($mensaje, 200, $header, JSON_UNESCAPED_UNICODE);

    }

    public function consultarUsuario($id_usuario) {

        $usuario = Usuario::ConsultarUsuario($id_usuario)->first();

        if (empty($usuario)) {
            $usuario = Usuario::ConsultarUsuarioAdministrador($id_usuario)->first();
        }

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($usuario, 200, $header, JSON_UNESCAPED_UNICODE);

    }

}
