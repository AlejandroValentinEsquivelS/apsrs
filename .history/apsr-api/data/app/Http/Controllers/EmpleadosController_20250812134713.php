<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Empleado;
use App\Models\Usuario;
use Illuminate\Support\Facades\Response;
use App\Mail\UsuarioRegistrado;
use Illuminate\Support\Facades\Mail;
use App\Publico\Publico;

class EmpleadosController extends Controller
{

    use Publico;

    //Función para la consulta de empleados
    public function getEmpleados(){
        $empleados = Empleado::Empleados()->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($empleados, 200, $header, JSON_UNESCAPED_UNICODE);
    }

    //Función para la consulta de un empleado en especifico
    public function consultarEmpleado($idEmpleado){

        $consultarEmpleado = Empleado::ConsultarEmpleado($idEmpleado)->get();

        $header = array(
            'Content-Type' => 'application/json; charset=UTF-8',
            'charset' => 'utf-8'
        );

        return Response::json($consultarEmpleado, 200, $header, JSON_UNESCAPED_UNICODE);
    }

    //Función para el registro de un nuevo empleado

    public function registrarEmpleado($nombre, $apPaterno, $apMaterno, $correo, $telefono, $costoHr, $id_puesto, $id_area){
        if(!empty($nombre) && !empty($apPaterno) && !empty($apMaterno) && !empty($correo) && !empty($telefono) && !empty($costoHr) && !empty($id_puesto) && !empty($id_area)){
            $nombreSin_=str_replace("_", " ", $nombre);
            $apPaternoSin_=str_replace("_", " ", $apPaterno);
            $apMaternoSin_=str_replace("_", " ", $apMaterno);
            $nombreSinEspacio = str_replace("_", "", $nombre);
            $apPaternoSinEspacio=str_replace("_", "", $apPaterno);
            
            // Generar contraseña con nombre completo + iniciales de apellidos
            $password = $this->generarContrasena($nombreSinEspacio, $apPaternoSinEspacio, $apMaterno);
            
            // Generar usuario con nombre + números aleatorios
            $usuario_generado = $this->generarUsuario($nombreSinEspacio);
            
            $usuario = Usuario::create([
                'usuario' => $usuario_generado,
                'password' => base64_encode($password),
                'tipo_usuario' => 'Empleado',
                'activo' => 1
            ]);
            $empleado = Empleado::create([
                'nombre' => $nombreSin_,
                'ap_paterno' => $apPaternoSin_,
                'ap_materno' => $apMaternoSin_,
                'correo' => $correo,
                'telefono' => $telefono,
                'id_usuario' => $usuario->id_usuario,
                'activo' => 1,
                'costoHr' => $costoHr,
                'id_puesto' => $id_puesto,
                'id_area' => $id_area
            ]);
            $obj = new \stdClass();
            $obj->nombre = $empleado->nombre." ".$empleado->ap_paterno." ".$empleado->ap_materno;
            $obj->usuario = $usuario->usuario;
            $obj->contrasena = $password;
            Mail::to($empleado->correo)->send(new UsuarioRegistrado($obj));
            // Mostrar credenciales generadas
        $mensaje = "Registro de empleado exitoso. Estas son las credenciales generadas:\n";
        $mensaje .= "Usuario: " . $usuario_generado . "\n";
        $mensaje .= "Contraseña: " . $password . "\n";
        $mensaje .= "Las credenciales han sido enviadas al correo: " . $correo;
        
        return($mensaje);
            return($mensaje);
        } else {
            return $mensaje = "Hubo un error en el registro";
        }
    }

    // Nueva función para generar contraseña: nombre completo + iniciales apellidos
    private function generarContrasena($nombre, $apPaterno, $apMaterno){
        // Limpiar nombre (quitar espacios y caracteres especiales)
        $nombreLimpio = strtolower(preg_replace('/[^a-zA-Z]/', '', $nombre));
        
        // Obtener primera inicial del apellido paterno
        $inicialPaterno = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $apPaterno), 0, 1));
        
        // Obtener primera inicial del apellido materno
        $inicialMaterno = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $apMaterno), 0, 1));
        
        
        
        return $nombreLimpio . $inicialPaterno . $inicialMaterno;
    }

    // Nueva función para generar usuario: nombre + números aleatorios
    private function generarUsuario($nombre){
        // Limpiar nombre (quitar espacios y caracteres especiales)
        $nombreLimpio = strtolower(preg_replace('/[^a-zA-Z]/', '', $nombre));
        
        // Generar números aleatorios (entre 10 y 999 para que no sean muchos)
        $numerosAleatorios = rand(10, 999);
        
        return $nombreLimpio . $numerosAleatorios;
    }

    //Función para la actualización de un empleado
    public function actualizarEmpleado($idEmpleado, $nombre, $apPaterno, $apMaterno, $correo, $telefono, $costoHr, $id_puesto, $id_area){
        if(!empty($nombre) || !empty($apPaterno) || !empty($apMaterno) || !empty($correo) || !empty($telefono) || !empty($costoHr) || !empty($id_puesto) || !empty($id_area)){

            $nombreSin_=str_replace("_", " ", $nombre);
            $apPaternoSin_=str_replace("_", " ", $apPaterno);
            $apMaternoSin_=str_replace("_", " ", $apMaterno);

            $post = Empleado::findOrFail($idEmpleado);
            $post->nombre = $nombreSin_;
            $post->ap_paterno = $apPaternoSin_;
            $post->ap_materno = $apMaternoSin_;
            $post->correo = $correo;
            $post->telefono = $telefono;
            $post->costoHr = $costoHr;
            $post->id_puesto = $id_puesto;
            $post->id_area = $id_area;
            $post->save();

            $mensaje = "Actualización de empleado exitosa";
            return ($mensaje);

        } else {
            return $mensaje = "Algo salio mal";
        }

    }

    //Función para deshabilitar el empleado seleccionado
    public function deshabilitarEmpleado($idEmpleado){

        if (!empty($idEmpleado)) {

            $post = Empleado::findOrFail($idEmpleado);
            $post->activo =  0;
            $post->save();

            
            $usuario = Usuario::ConsultarUsuarioIdEmpleado($idEmpleado)->first();
            $usuario->activo = 0;
            $usuario->save();

            $mensaje = "El empleado se desahibilito correctamente";

            return ($mensaje);
        } else {
            return $mensaje = "Algo salio mal";
        }

    }

    //Función para habilitar el empleado seleccionado
    public function habilitarEmpleado($idEmpleado){

        if (!empty($idEmpleado)) {

            $post = Empleado::findOrFail($idEmpleado);
            $post->activo =  1;
            $post->save();

            
            $usuario = Usuario::ConsultarUsuarioIdEmpleado($idEmpleado)->first();
            $usuario->activo = 1;
            $usuario->save();

            $mensaje = "El empleado se habilito correctamente";

            return ($mensaje);
        } else {
            return $mensaje = "Algo salio mal";
        }

    }



}
