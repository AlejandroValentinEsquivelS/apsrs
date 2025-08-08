<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;
    
    public $timestamps = false;
    protected $table =  'usuario';
    protected $primaryKey = 'id_usuario';
    protected $fillable = [
        'usuario', 'password', 'tipo_usuario', 'activo', 'url_imagen'
    ];

    public function scopeLogin($query, $usuario, $password) {
        $resultado = $query
        -> select ('id_usuario', 'usuario', 'tipo_usuario')
        -> where ( 'usuario', '=', $usuario)
        -> where ( 'password', '=', $password)
        -> where ( 'activo', '=', 1);
       
        return $resultado;
    }

    public function scopeConsultarCorreo($query, $correo){
        $resultado = $query
        ->join('empleado', 'usuario.id_usuario', '=', 'empleado.id_usuario')
        -> select ('empleado.*', 'usuario.*')
        -> where ( 'usuario.activo', '=', 1)
        -> where ( 'empleado.correo', '=',  $correo);
        return $resultado;
    }

    public function scopeConsultarUsuario($query, $id_usuario){
        $resultado = $query
        -> select ('*')
        -> join('empleado', 'usuario.id_usuario', '=', 'empleado.id_usuario')
        -> where ('usuario.id_usuario', '=', $id_usuario);
        return $resultado;
    }

    public function scopeConsultarUsuarioAdministrador($query, $id_usuario){
        $resultado = $query
        -> select ('*')
        -> where ('usuario.id_usuario', '=', $id_usuario);
        return $resultado;
    }

    public function scopeConsultarUsuarioIdEmpleado($query, $id_empleado) {
        $resultado = $query
        -> select ('usuario.*')
        -> join('empleado', 'usuario.id_usuario', '=', 'empleado.id_usuario')
        -> where ('empleado.id_empleado', '=', $id_empleado);
        return $resultado;
    }
}
