<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    //Declaración de variables
    public $timestamps = false;
    protected $table =  'area';
    protected $primaryKey = 'id_area';
    protected $fillable = [
        'area'
    ];

    //Función para consultar las areas disponibles
    public function scopeAreas($query){
        $resultado = $query
            -> select ('id_area', 'area');
           
        return $resultado;
    }
}
