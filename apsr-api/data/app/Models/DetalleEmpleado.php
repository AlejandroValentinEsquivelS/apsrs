<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DetalleEmpleado extends Model
{
    //Declaracion de variables
    public $timestamps = false;
    protected $table = 'detalle_empleado';
    protected $primaryKey = 'id_detalle_empleado';
    protected $fillable = [
        'costo', 'id_proyecto', 'id_empleado'
    ];

    //Funcion para consultar la tabla de detalle
    public function scopeConsultarDetalle($query, $id_empleado)
    {
        $resultado = $query
            ->select('id_detalle_empleado', 'detalle_empleado.costo', 'detalle_empleado.id_proyecto', 'detalle_empleado.id_empleado',
            'proyecto.nombre as nombreProyecto')
            ->join('proyecto', 'detalle_empleado.id_proyecto', '=', 'proyecto.id_proyecto')
            ->join('empleado', 'detalle_empleado.id_empleado', '=', 'empleado.id_empleado')
            ->where('detalle_empleado.id_empleado', '=', $id_empleado);

        return $resultado;
    }

}
