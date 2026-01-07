<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProyectoPromocion extends Model
{
    protected $table = 'proyecto_promocion';
    protected $primaryKey = 'id';

    const CREATED_AT = 'fecha_ingreso';
    const UPDATED_AT = 'fecha_modificacion';

    public function proyecto(){
        return $this->hasOne('App\Proyecto','id','id_proyecto');
    }

    public function promocion(){
        return $this->hasOne('App\Promocion','id','id_promocion');
    }
}
