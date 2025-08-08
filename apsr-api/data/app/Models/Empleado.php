<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Empleado extends Model
{
    //Definición de variables
    public $timestamps = false;
    protected $table =  'empleado';
    protected $primaryKey = 'id_empleado';
    protected $fillable = [
        'nombre', 'ap_paterno', 'ap_materno', 'correo', 'telefono', 'id_usuario', 'activo', 'costoHr', 'id_puesto', 'id_area'
    ];

    //Función para consultar todos los empleados
    public function scopeEmpleados($query){
        $resultado = $query
            -> select ('id_empleado', 'nombre', 'ap_paterno', 'ap_materno', 'correo', 'telefono', 'id_usuario', 'activo', 'costoHr', 'empleado.id_puesto','puesto', 'empleado.id_area', 'area')
            -> join('puesto','puesto.id_puesto','=','empleado.id_puesto')
            -> join('area','area.id_area','=','empleado.id_area');
           
        return $resultado;
    }

    //Función para consultar a un empleado en especifico

    public function scopeConsultarEmpleado($query, $id_empleado) {

        $resultado = $query
        -> select ('id_empleado', 'nombre', 'ap_paterno', 'ap_materno', 'correo', 'telefono', 'id_usuario', 'activo', 'costoHr', 'empleado.id_puesto','puesto', 'empleado.id_area', 'area')
        -> join('puesto','puesto.id_puesto','=','empleado.id_puesto')
        -> join('area','area.id_area','=','empleado.id_area')
        ->where ('id_empleado', '=', $id_empleado);

        return $resultado;
    }
}
