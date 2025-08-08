<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Proyecto extends Model
{
    //Definición de variables
    public $timestamps = false;
    protected $table = 'proyecto';
    protected $primaryKey = 'id_proyecto';
    protected $fillable = [
        'nombre', 'descripcion', 'costo', 'utilidad', 'progreso', 'id_cliente', 'id_estatus', 'periodicidad', 'estadoPago'
    ];

    // Función para consultar todos los proyectos
    public function scopeProyectos($query)
    {
        $resultado = $query
        -> select('id_proyecto', 
        'proyecto.nombre', 
        'proyecto.descripcion', 
        'costo', 
        'utilidad', 
        'progreso', 
        'proyecto.id_cliente', 
        'cliente.nombre as nombre_cliente', 
        'proyecto.id_estatus', 
        'estatus.nombre as nombre_estatus',
        'cliente.activo',
        'periodicidad',
        'estadoPago')
        -> join('cliente', 'cliente.id_cliente', '=', 'proyecto.id_cliente')
        -> join('estatus', 'estatus.id_estatus', '=', 'proyecto.id_estatus');
        
        return $resultado;
    }

    //Función para consultar un proyecto en especifico
    public function scopeConsultarProyecto($query, $id_proyecto){
        $resultado = $query
        ->select('id_proyecto', 'proyecto.nombre', 'descripcion', 'costo', 'utilidad', 'progreso', 'proyecto.id_cliente', 'id_estatus','cliente.activo', 'periodicidad', 'estadoPago')
        ->join('cliente', 'cliente.id_cliente', '=', 'proyecto.id_cliente')
        ->where('id_proyecto', '=', $id_proyecto);

        return $resultado;
    }

    //funcion para consultar el proyecto por empleado como lider de proyectos
    public function scopeProyectosEmpleado($query, $id_usuario) {

        $resultado = $query
        -> select('proyecto.id_proyecto as id_proyecto',
         'proyecto.nombre as nombre', 
         'proyecto.descripcion as descripcion', 
         'cliente.razon_social as razon_social', 
         'estatus.nombre as nombre_estado')
        ->join('detalle_proyecto', 'detalle_proyecto.id_proyecto', '=', 'proyecto.id_proyecto')
        ->join('empleado', 'empleado.id_empleado', '=', 'detalle_proyecto.id_empleado')
        ->join('cliente', 'cliente.id_cliente', '=', 'proyecto.id_cliente')
        ->join('estatus', 'estatus.id_estatus', '=', 'proyecto.id_estatus')
        ->where('empleado.id_usuario', '=', $id_usuario)
        ->where('detalle_proyecto.rol_empleado', '=', "Lider");

        return $resultado;
    }

}
