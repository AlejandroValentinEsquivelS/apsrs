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
        // Si ya está autenticado, redirige al home según tu lógica
        if (Auth::check()) {
            // Aquí puedes decidir a dónde mandar, si no sabes, manda a homeAdmin
            return redirect()->intended('homeAdmin');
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

        if (!empty($usuario) && isset($usuario[0]['id_usuario'])) {
            $id_usuario = $usuario[0]['id_usuario'];
            $tipo = $usuario[0]['tipo_usuario'];
            $nombre = $usuario[0]['usuario'];
            dd(\DB::table('usuario')->where('id_usuario', 3)->first());


dd([
    'database' => \DB::connection()->getDatabaseName(),
    'tables'   => \DB::select("SHOW TABLES"),
    'usuario_table' => \DB::select("SHOW TABLES LIKE 'usuario'"),
    'row_id_3' => \DB::table('usuario')->where('id_usuario', 3)->first()
]);


            $user = \App\Usuario::find($id_usuario);
            dd($user);

            

            Auth::loginUsingId($id_usuario);
            

            if (!Auth::check()) {
                return redirect()->route('login')->with(['mensaje' => 'No se pudo autenticar el usuario']);
                
            }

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
        if (Auth::check()) {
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
