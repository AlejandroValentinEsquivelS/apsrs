<?php
/**
 * Created by PhpStorm.
 * User: ferna
 * Date: 19/12/2017
 * Time: 16:15
 */

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Detalle_Tarea extends Model
{
    public $timestamps = false;
    protected $table =  'detalle_tarea';
    protected $primaryKey = 'id_detalle_proyecto';
    protected $fillable = [
        'fecha_ini', 'fecha_fin','tiempo','costo','id_tarea','id_empleado'
    ];


public function scopeultimoRegistro($query, $id_tarea){
$resultado = $query
            -> select ('id_detalle_proyecto', 'tiempo', 'costo', 'id_tarea','fecha_ini', 'fecha_fin')
            -> where ( 'id_tarea', '=', $id_tarea)
            ->orderBy ('id_detalle_proyecto', 'desc')
            ->limit(1);
           
        return $resultado;
        

}

public function scopeDetalle($query, $id_tarea){
$resultado = $query
            -> select ('id_detalle_proyecto', 'tiempo', 'costo', 'id_tarea','fecha_ini', 'fecha_fin','detalle_tarea.id_empleado','empleado.nombre as nombre', 'empleado.ap_paterno as apellido')
            ->join ('empleado','empleado.id_empleado', '=', 'detalle_tarea.id_empleado')
            -> where ( 'id_tarea', '=', $id_tarea);
            
        return $resultado;

}
public function scopeDetalleUtilidad($query, $idProyecto){


$resultado = $query
            -> select ('proyecto.nombre', 'proyecto.descripcion', 'proyecto.costo','detalle_tarea.tiempo', 'detalle_tarea.id_empleado','empleado.nombre as empleado','empleado.ap_paterno as apellido')
            ->join('tarea','detalle_tarea.id_tarea','=','tarea.id_tarea')
            ->join ('proyecto','proyecto.id_proyecto', '=', 'tarea.id_proyecto')
            ->join ('empleado','empleado.id_empleado', '=', 'detalle_tarea.id_empleado')
            ->where ('proyecto.id_proyecto', '=', $idProyecto);
            
            
        return $resultado;

}

public function scopeDetalleUtilidadEmpleado($query, $idProyecto, $id_empleado){


$resultado = $query
            -> select ('proyecto.nombre', 'proyecto.descripcion', 'proyecto.costo','detalle_tarea.tiempo', 'detalle_tarea.id_empleado','empleado.nombre as empleado','empleado.ap_paterno as apellido','empleado.costoHr')
            ->join('tarea','detalle_tarea.id_tarea','=','tarea.id_tarea')
            ->join ('proyecto','proyecto.id_proyecto', '=', 'tarea.id_proyecto')
            ->join ('empleado','empleado.id_empleado', '=', 'detalle_tarea.id_empleado')
            ->where ('proyecto.id_proyecto', '=', $idProyecto)
            ->where ('empleado.id_empleado', '=', $id_empleado);
            
            
        return $resultado;

}
}