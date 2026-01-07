<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProyectoAreaCercana extends Model
{
    protected $table = 'proyecto_area_cercana';
    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function proyecto(){
        return $this->hasOne('App\Proyecto','id','id_proyecto');
    }

    public function area_cercana(){
        return $this->hasOne('App\AreaCercana','id','id_area_cercana');
    }
}
