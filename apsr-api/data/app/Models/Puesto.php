<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puesto extends Model
{
    //Declaración de variables
    public $timestamps = false;
    protected $table =  'puesto';
    protected $primaryKey = 'id_puesto';
    protected $fillable = [
        'puesto'
    ];

    //Función para consultar los puestos disponibles
    public function scopePuestos($query){
        $resultado = $query
            -> select ('id_puesto', 'puesto');
           
        return $resultado;
    }
}
