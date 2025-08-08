<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DetalleProyecto extends Model
{
    //Declaración de variables
    public $timestamps = false;
    protected $table = 'detalle_proyecto';
    protected $primaryKey = 'id_detalle_proyecto';
    protected $fillable = [
        'rol_empleado', 'id_proyecto', 'id_empleado'
    ];

    //Función para consultar los estados
    public function scopeDetalleProyecto($query, $id_proyecto){
        $resultado = $query
        ->select ('id_detalle_proyecto','rol_empleado', 'id_proyecto', 'detalle_proyecto.id_empleado', 'empleado.activo','empleado.nombre', 'empleado.ap_paterno', 'empleado.ap_materno', 'empleado.activo')
        -> join('empleado', 'empleado.id_empleado', '=', 'detalle_proyecto.id_empleado')
        -> where('id_proyecto', '=', $id_proyecto);
        return $resultado;

    }

    //Función para consultar los estados
    public function scopeProyectoEmpleado($query, $id_empleado){
        $resultado = $query
        ->select ('id_detalle_proyecto','rol_empleado', 'id_proyecto', 'id_empleado')
        -> where('id_empleado', '=', $id_empleado);
        return $resultado;

    }

    //Función para consultar un proyecto en especifico
    public function scopeConsultarDetalleProyecto($query, $id_proyecto, $rol_empleado){
        $resultado = $query
        -> select('id_detalle_proyecto','rol_empleado', 'detalle_proyecto.id_empleado', 'empleado.nombre', 'empleado.ap_paterno', 'empleado.ap_materno', 'empleado.activo')
        -> join('empleado', 'empleado.id_empleado', '=', 'detalle_proyecto.id_empleado')
        -> where('id_proyecto', '=', $id_proyecto)
        -> where('rol_empleado', '=', $rol_empleado);

        return $resultado;
    }

    //Función para consultar el número de proyectos en el que esta un lider de proyecto
    public function scopeConsultarNumeroProyecto($query, $id_usuario) {
        $resultado = $query
        -> select ('*')
        -> join('empleado', 'empleado.id_empleado', '=', 'detalle_proyecto.id_empleado')
        -> where('detalle_proyecto.rol_empleado', '=', 'Lider')
        -> where('empleado.id_usuario', '=', $id_usuario)
        -> count();
        return $resultado;
    }

    //Función para consultar el número de proyectos en el que esta un lider de proyecto
    public function scopeEmpleadosProyecto($query, $id_proyecto) {
        $resultado = $query
        -> select ('empleado.nombre', 'empleado.id_empleado')
        -> join('empleado', 'empleado.id_empleado', '=', 'detalle_proyecto.id_empleado')
        -> where('id_proyecto', '=', $id_proyecto);
        return $resultado;
    }
}
