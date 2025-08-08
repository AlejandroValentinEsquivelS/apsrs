<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Tarea extends Model
{
    //Definición de variables
    public $timestamps = false;
    protected $table = 'tarea';
    protected $primaryKey = 'id_tarea';
    protected $fillable = [
        'nombre', 'descripcion', 'id_proyecto', 'id_empleado', 'id_estatus','id_estatusRevision'
    ];

    //Función que permite consultar las tareas de acuerdo al proyecto
    public function scopeConsultarTareas($query, $id_proyecto)
    {
        $resultado = $query
            ->select('id_tarea', 'tarea.nombre', 'tarea.descripcion', 'tarea.id_proyecto', 'tarea.id_empleado', 'tarea.id_estatus',
            'proyecto.nombre as nombreProyecto', 'empleado.nombre as nombreEmpleado', 'empleado.ap_paterno',
            'empleado.ap_materno', 'estatus.nombre as nombreEstatus', 'tarea.id_estatusRevision', 'estatusrevision.nombre as estatusRevision', 'empleado.activo')
            ->join('proyecto', 'tarea.id_proyecto', '=', 'proyecto.id_proyecto')
            ->join('estatusrevision', 'tarea.id_estatusRevision', '=', 'estatusrevision.id_estatusRevision')
            ->join('empleado', 'tarea.id_empleado', '=', 'empleado.id_empleado')
            ->join('estatus', 'tarea.id_estatus', '=', 'estatus.id_estatus')
            ->where('tarea.id_proyecto', '=', $id_proyecto);

        return $resultado;
    }



    //Función que permite consultar las tareas de acuerdo al proyecto
    public function scopeConsultarTareaEspecifico($query, $id_tarea)
    {
        $resultado = $query
            ->select('id_tarea', 'nombre', 'descripcion', 'id_proyecto', 'id_empleado', 'id_estatus', 'id_estatusRevision')
            ->where('id_tarea', '=', $id_tarea);

        return $resultado;
    }
    /*tareas por empleado*/
    public function scopeTareas($query, $idUsurio){
        $resultado = $query
            -> select ('tarea.id_tarea','tarea.nombre as tareaNombre','proyecto.nombre as proyecto', 'tarea.descripcion', 'empleado.nombre as nombreEmpleado','estatus.nombre as estatus', 'tarea.id_proyecto','tarea.id_empleado','tarea.id_estatus','usuario.id_usuario','tarea.id_estatusRevision','estatusrevision.nombre as estatusRevision')
            ->join('proyecto','tarea.id_proyecto','=','proyecto.id_proyecto')
            ->join('estatus','estatus.id_estatus','=','tarea.id_estatus')
            ->join('empleado','empleado.id_empleado','=','tarea.id_empleado')
            ->join('usuario',  'empleado.id_usuario', '=', 'usuario.id_usuario' )
            ->join ('estatusrevision', 'tarea.id_estatusRevision', '=','estatusrevision.id_estatusRevision')
            ->where ('usuario.id_usuario', '=', $idUsurio);
           
        return $resultado;
    }

    public function scopeTareasReporte($query, $id_empleado){
        $resultado = $query
            -> select ('tarea.id_tarea','tarea.nombre as tareaNombre','proyecto.nombre as proyecto', 'tarea.descripcion', 'empleado.nombre as nombreEmpleado','estatus.nombre as estatus', 'tarea.id_proyecto','tarea.id_empleado','tarea.id_estatus','usuario.id_usuario','tarea.id_estatusRevision','estatusrevision.nombre as estatusRevision')
            ->join('proyecto','tarea.id_proyecto','=','proyecto.id_proyecto')
            ->join('estatus','estatus.id_estatus','=','tarea.id_estatus')
            ->join('empleado','empleado.id_empleado','=','tarea.id_empleado')
            ->join('usuario',  'empleado.id_usuario', '=', 'usuario.id_usuario' )
            ->join ('estatusrevision', 'tarea.id_estatusRevision', '=','estatusrevision.id_estatusRevision')
            ->where ('empleado.id_empleado', '=', $id_empleado);
           
        return $resultado;
    }

public function scopeConsultarEmpleado($query, $idUsuario){
        $resultado = $query
            -> select ('id_empleado','nombre','correo')
            ->from('empleado')
            ->where('id_usuario','=',$idUsuario);
           
        return $resultado;
    }
    public function scopeTareasTerminadas($query, $id_empleadoLider){
        $resultado = $query
                 -> select ('tarea.id_tarea','tarea.nombre as tareaNombre','proyecto.nombre as proyecto', 'tarea.descripcion', 'empleado.nombre as nombreEmpleado','estatus.nombre as estatus', 'tarea.id_proyecto','tarea.id_empleado','tarea.id_estatus','usuario.id_usuario','detalle_proyecto.id_empleado as id_empleadoLider', 'tarea.id_estatusRevision','estatusrevision.nombre as estatusRevision')
            ->join('proyecto','tarea.id_proyecto','=','proyecto.id_proyecto')
            ->join('estatus','estatus.id_estatus','=','tarea.id_estatus')
            ->join('empleado','empleado.id_empleado','=','tarea.id_empleado')
            ->join('usuario',  'empleado.id_usuario', '=', 'usuario.id_usuario' )
            ->join ('detalle_proyecto', 'proyecto.id_proyecto', '=','detalle_proyecto.id_proyecto')
            ->join ('estatusrevision', 'tarea.id_estatusRevision', '=','estatusrevision.id_estatusRevision')
            ->where ('detalle_proyecto.rol_empleado', '=' , "lider")
            ->where ('detalle_proyecto.id_empleado','=',$id_empleadoLider)
            ->whereIn('estatusrevision.id_estatusRevision', [1, 2, 3, 5])
            ->where ('estatus.id_estatus','=', 3);
           
        return $resultado;
    }
    
    public function scopeProyectoTarea($query, $id_tarea){
        $resultado = $query
                 -> select ('tarea.id_proyecto')
            ->where ('tarea.id_tarea','=', $id_tarea);
           
        return $resultado;
    }

    public function scopeAvanceProyecto($query, $id_proyecto){
        $resultado = $query
                 -> select ('tarea.id_estatusRevision','tarea.id_proyecto','tarea.id_tarea')
            ->where ('tarea.id_proyecto','=', $id_proyecto);
           
        return $resultado;
    }

    public function scopeFiltroTareas($query, $id_empleadoLider, $status_revision){
        $resultado = $query
                 -> select ('tarea.id_tarea','tarea.nombre as tareaNombre','proyecto.nombre as proyecto', 'tarea.descripcion', 'empleado.nombre as nombreEmpleado','estatus.nombre as estatus', 'tarea.id_proyecto','tarea.id_empleado','tarea.id_estatus','usuario.id_usuario','detalle_proyecto.id_empleado as id_empleadoLider', 'tarea.id_estatusRevision','estatusrevision.nombre as estatusRevision')
            ->join('proyecto','tarea.id_proyecto','=','proyecto.id_proyecto')
            ->join('estatus','estatus.id_estatus','=','tarea.id_estatus')
            ->join('empleado','empleado.id_empleado','=','tarea.id_empleado')
            ->join('usuario',  'empleado.id_usuario', '=', 'usuario.id_usuario' )
            ->join ('detalle_proyecto', 'proyecto.id_proyecto', '=','detalle_proyecto.id_proyecto')
            ->join ('estatusrevision', 'tarea.id_estatusRevision', '=','estatusrevision.id_estatusRevision')
            ->where ('detalle_proyecto.rol_empleado', '=' , "lider")
            ->where ('detalle_proyecto.id_empleado','=',$id_empleadoLider)
            ->where ('estatus.id_estatus','=', 3)
            -> where ('estatusrevision.id_estatusRevision', '=', $status_revision);
           
        return $resultado;
    }

    /*tareas por empleado por filtro de status*/
    public function scopeTareasFiltro($query, $idUsurio, $estatus){
        $resultado = $query
            -> select ('tarea.id_tarea','tarea.nombre as tareaNombre','proyecto.nombre as proyecto', 'tarea.descripcion', 'empleado.nombre as nombreEmpleado','estatus.nombre as estatus', 'tarea.id_proyecto','tarea.id_empleado','tarea.id_estatus','usuario.id_usuario','tarea.id_estatusRevision','estatusrevision.nombre as estatusRevision')
            ->join('proyecto','tarea.id_proyecto','=','proyecto.id_proyecto')
            ->join('estatus','estatus.id_estatus','=','tarea.id_estatus')
            ->join('empleado','empleado.id_empleado','=','tarea.id_empleado')
            ->join('usuario',  'empleado.id_usuario', '=', 'usuario.id_usuario' )
            ->join ('estatusrevision', 'tarea.id_estatusRevision', '=','estatusrevision.id_estatusRevision')
            ->where ('usuario.id_usuario', '=', $idUsurio)
            ->where ('estatus.id_estatus', '=', $estatus);
           
        return $resultado;
    }
}
