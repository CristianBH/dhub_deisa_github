<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyecto';

    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';


    function comuna(){
        return $this->hasOne('App\Comuna','id','id_comuna');
    }
    function tipo_proyecto(){
        return $this->hasOne('App\TipoProyecto','id','id_tipo_proyecto');
    }
    function estado_entrega(){
        return $this->hasOne('App\EstadoEntrega','id','id_estado_entrega');
    }
    function galeria(){
        return $this->hasMany('App\Galeria','id_proyecto','id');
    }

}
